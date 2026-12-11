<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-10
 */

namespace Diepxuan\Catalog\Queries\So\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsARDelDMKH;
use Diepxuan\Simba\StoredProcedures\AsARGetDMKH;
use Diepxuan\Simba\StoredProcedures\AsARInsDMKH;
use Diepxuan\Simba\StoredProcedures\AsARUpdDMKH;
use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * Đọc/ghi danh mục đối tượng `ArDmKh` — dùng chung cho khách hàng (AR), nhà
 * cung cấp (AP), nhân viên (CA).
 *
 * TẦNG DÙNG CHUNG — web (`So/Po/Ca\Dict\Ardmkh`, `ArdmkhForm`) và API
 * (`Api\V1\{So,Po,Ca}\Dict\ArdmkhController`) đều gọi class này nên nghiệp vụ
 * "lưu/xoá đối tượng" chỉ tồn tại MỘT chỗ.
 *
 * Ba module khác nhau chỉ ở `pModuleId`:
 * - `AR` = khách hàng (`iskh = 1`)
 * - `AP` = nhà cung cấp (`isncc = 1`)
 * - `CA` = nhân viên (`isnv = 1`)
 *
 * Cờ `iskh`/`isncc`/`isnv` **độc lập** — một đối tượng có thể đồng thời là
 * khách hàng + nhà cung cấp + nhân viên. Xem PROJECT_CONVENTIONS §9.
 *
 * Nguồn dữ liệu: `asARGetDMKH`, `asARInsDMKH`, `asARUpdDMKH`, `asARDelDMKH`
 * (simba-docs/asia/ar/stored-procedures/). Không query Eloquent trực tiếp —
 * trừ `hasTransactions()` vì cần kiểm tra bảng chứng từ (không có SP riêng).
 */
final class ArdmkhQuery
{
    use ResolvesCompany;

    /** Cột NOT NULL của ArDmKh — phải gửi đủ khi insert/update. */
    private const REQUIRED_TEXT_FIELDS = [
        'ten_kh'     => 'pTen_kh',
        'ma_so_thue' => 'pMa_so_thue',
        'dia_chi'    => 'pDia_chi',
        'tel'        => 'pTel',
        'fax'        => 'pFax',
        'email'      => 'pEmail',
        'home_page'  => 'pHome_page',
        'nguoi_gd'   => 'pNguoi_gd',
        'ma_ngh'     => 'pMa_ngh',
        'ten_nh'     => 'pTen_nh',
        'cn_nh'      => 'pCn_nh',
        'so_tk_nh'   => 'pSo_tk_nh',
        'tinh_tp_nh' => 'pTinh_tp_nh',
        'ma_tt'      => 'pMa_tt',
        'ma_httt'    => 'pMa_httt',
        'ma_httt_po' => 'pMa_httt_po',
        'tk'         => 'pTk',
        'ma_plkh1'   => 'pMa_plkh1',
        'ma_plkh2'   => 'pMa_plkh2',
        'ma_plkh3'   => 'pMa_plkh3',
        'ma_nhkh'    => 'pMa_nhkh',
        'ghi_chu'    => 'pGhi_chu',
    ];

    private const REQUIRED_NUMBER_FIELDS = [
        'gh_no'   => 'pGh_no',
        'han_ck'  => 'pHan_ck',
        'tl_ck'   => 'pTl_ck',
        'han_tt'  => 'pHan_tt',
        'ls_qh'   => 'pLs_qh',
    ];

    /**
     * Danh sách đối tượng theo module.
     *
     * @param string      $module `AR` | `AP` | `CA`
     * @param null|string $search Prefix search theo mã (SP làm prefix, KHÔNG exact)
     * @param null|string $maCty  null = lấy từ RequestContext (header/session)
     *
     * @return Collection<int, object>
     */
    public function list(string $module, ?string $search = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsARGetDMKH::call([
            'pMa_cty'   => $companyCode,
            'pMa_kh'    => $search,
            'pStruct'   => '0',
            'pModuleId' => $this->normalizeModule($module),
        ]);
    }

    /**
     * Một đối tượng theo mã — khớp **CHÍNH XÁC**.
     *
     * `asARGetDMKH` dùng `pMa_kh` là **prefix search**, nên phải lọc lại để
     * tránh trả nhầm (vd tìm `KH01` không được trả `KH012`). Xem
     * PROJECT_CONVENTIONS §2.8.
     *
     * @return null|object
     */
    public function findByCode(string $module, string $maKh, ?string $maCty = null): ?object
    {
        $target = strtoupper(trim($maKh));

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($module, $maKh, $maCty) as $row) {
            $code = strtoupper(trim((string) $this->value($row, 'ma_kh')));

            if ($code === $target) {
                return $row;
            }
        }

        return null;
    }

    /**
     * Tạo đối tượng mới.
     *
     * @param array<string, mixed> $data
     *
     * @throws InvalidArgumentException Khi thiếu mã hoặc payload sai
     *
     * @return array{ok:bool, ma_kh:string, ret:int}
     */
    public function create(string $module, array $data, ?string $maCty = null, string $user = ''): array
    {
        $maKh = strtoupper(trim((string) ($data['ma_kh'] ?? '')));

        if ('' === $maKh) {
            throw new InvalidArgumentException('Thiếu `ma_kh` khi tạo đối tượng.');
        }

        return $this->persist(AsARInsDMKH::class, $module, $maKh, $data, $maCty, $user, true);
    }

    /**
     * Cập nhật đối tượng.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool, ma_kh:string, ret:int}
     */
    public function update(string $module, string $maKh, array $data, ?string $maCty = null, string $user = ''): array
    {
        $maKh = strtoupper(trim($maKh));

        if ('' === $maKh) {
            throw new InvalidArgumentException('Thiếu `ma_kh` khi cập nhật đối tượng.');
        }

        return $this->persist(AsARUpdDMKH::class, $module, $maKh, $data, $maCty, $user, false);
    }

    /**
     * Xoá đối tượng.
     *
     * Chặn khi đối tượng đã có giao dịch (giống web) — xem `hasTransactions()`.
     *
     * @throws InvalidArgumentException Khi không tìm thấy hoặc đã có giao dịch
     */
    public function delete(string $module, string $maKh, ?string $maCty = null): bool
    {
        $row = $this->findByCode($module, $maKh, $maCty);

        if (null === $row) {
            throw new InvalidArgumentException("Không tìm thấy đối tượng '{$maKh}'.");
        }

        if ($this->hasTransactions($maKh, $maCty)) {
            throw new InvalidArgumentException(
                "Không thể xoá '{$maKh}' vì đã phát sinh giao dịch."
            );
        }

        $companyCode = $this->resolveCompanyCode($maCty);

        AsARDelDMKH::call([
            'pMa_cty' => $companyCode,
            'pMa_kh'  => strtoupper(trim($maKh)),
        ]);

        return true;
    }

    /**
     * Đối tượng đã phát sinh giao dịch chưa.
     *
     * Dùng Eloquent vì SimbaERP không có SP riêng cho việc kiểm tra này —
     * ghi rõ nguồn theo AGENTS.md §2 (Eloquent là fallback có ghi chú).
     *
     * ## BUG ĐÃ FIX — phải lọc `ma_cty`
     *
     * `ArDmKh::withoutGlobalScopes()` bỏ **toàn bộ** global scope, trong đó có
     * `onlyFirstCompany` của `SModel` (scope lọc `ma_cty`). Kết quả: hàm này
     * kiểm tra giao dịch của **mọi công ty** có cùng `ma_kh`.
     *
     * Bằng chứng thật: `ma_kh = '0812112156'` ("Ocean Hotel") tồn tại ở CẢ
     * công ty `001` và `002`. Nếu 001 có giao dịch thì 002 **không xoá được**
     * dù 002 chưa phát sinh gì.
     *
     * Fix: chỉ bỏ scope `orderByMaKh` (không ảnh hưởng logic), GIỮ scope lọc
     * `ma_cty`, và luôn thêm điều kiện `ma_cty` tường minh.
     */
    public function hasTransactions(string $maKh, ?string $maCty = null): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);

        // KHONG dung `$model->hasTransactions()`: relation `glCts()` chi join
        // theo `ma_kh`, KHONG loc `ma_cty` -> dem giao dich cua MOI cong ty.
        // Phai query thang GlCt voi du 2 dieu kien.
        return \Diepxuan\Catalog\Models\Simba\GlCt::query()
            ->where('ma_cty', $companyCode)
            ->where('ma_kh', strtoupper(trim($maKh)))
            ->exists()
        ;
    }

    /**
     * Gọi SP insert/update với đầy đủ tham số NOT NULL.
     *
     * `home_page` và `tinh_dt_nb` là cột NOT NULL — thiếu sẽ khiến UPDATE lỗi
     * "Cannot insert the value NULL". Xem PROJECT_CONVENTIONS §3.
     *
     * @param class-string         $procedureClass
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool, ma_kh:string, ret:int}
     */
    private function persist(
        string $procedureClass,
        string $module,
        string $maKh,
        array $data,
        ?string $maCty,
        string $user,
        bool $isInsert,
    ): array {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $module = $this->normalizeModule($module);
        $payload = [
            'pMa_cty'   => $companyCode,
            'pMa_kh'    => $maKh,
            'pLoai'     => 1,
            'pLUser'    => $user,
        ];

        // Đủ 22 cột text NOT NULL — thiếu 1 cột là SP nhận NULL và UPDATE fail.
        foreach (self::REQUIRED_TEXT_FIELDS as $field => $param) {
            $payload[$param] = $this->stringValue($data[$field] ?? '');
        }

        foreach (self::REQUIRED_NUMBER_FIELDS as $field => $param) {
            $payload[$param] = $this->numberValue($data[$field] ?? 0);
        }

        // `tinh_dt_nb` là bit NOT NULL.
        $payload['pTinh_dt_nb'] = (bool) ($data['tinh_dt_nb'] ?? false) ? 1 : 0;

        // Cờ loại đối tượng: lấy từ client, KHÔNG hardcode.
        // Khi tạo mới mà client không gửi, mặc định bật cờ theo module.
        $defaultFlag = match ($module) {
            'AR'    => ['iskh' => 1, 'isncc' => 0, 'isnv' => 0],
            'AP'    => ['iskh' => 0, 'isncc' => 1, 'isnv' => 0],
            'CA'    => ['iskh' => 0, 'isncc' => 0, 'isnv' => 1],
            default => ['iskh' => 0, 'isncc' => 0, 'isnv' => 0],
        };

        $payload['pIskh']  = (int) ($data['iskh']  ?? $defaultFlag['iskh']);
        $payload['pIsncc'] = (int) ($data['isncc'] ?? $defaultFlag['isncc']);
        $payload['pIsnv']  = (int) ($data['isnv']  ?? $defaultFlag['isnv']);
        $payload['pKsd']   = (int) ($data['ksd']   ?? 0);

        /** @var Collection $result */
        $result = $procedureClass::call($payload);

        $row = $result->first();
        $ret = is_array($row) ? ($row['pRet'] ?? 0) : ($row->pRet ?? 0);
        $ret = (int) $ret;

        return [
            'ok'    => 0 === $ret,
            'ma_kh' => $maKh,
            'ret'   => $ret,
        ];
    }

    /**
     * Chuẩn hoá tên module — chỉ chấp nhận AR/AP/CA.
     */
    private function normalizeModule(string $module): string
    {
        $module = strtoupper(trim($module));

        if (!\in_array($module, ['AR', 'AP', 'CA'], true)) {
            throw new InvalidArgumentException(
                "Module không hợp lệ: '{$module}'. Chỉ nhận AR (khách hàng), AP (nhà cung cấp), CA (nhân viên)."
            );
        }

        return $module;
    }

    /**
     * SP trả tên cột có thể khác hoa/thường — đọc được cả 2 kiểu.
     */
    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? $row->{ucfirst($key)} ?? null;
    }

    private function stringValue(mixed $value): string
    {
        return trim((string) ($value ?? ''));
    }

    private function numberValue(mixed $value): float
    {
        if (null === $value || '' === $value) {
            return 0.0;
        }

        return (float) str_replace(',', '.', (string) $value);
    }
}
