<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-11
 */

namespace Diepxuan\Catalog\Queries\Gl\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLDelDMTK;
use Diepxuan\Simba\StoredProcedures\AsGLGetDMTK;
use Diepxuan\Simba\StoredProcedures\AsGLInsDMTK;
use Diepxuan\Simba\StoredProcedures\AsGLUpdDMTK;
use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * Đọc/ghi danh mục tài khoản kế toán `GlDmTk`.
 *
 * TẦNG DÙNG CHUNG — web `Gl\Dict\Gldmtk` và API `Api\V1\Gl\Dict\GldmtkController`
 * đều gọi class này.
 *
 * Nguồn dữ liệu: SP gốc SimbaERP (ưu tiên theo AGENTS.md §2):
 *   asGLGetDMTK, asGLInsDMTK, asGLUpdDMTK, asGLDelDMTK
 *
 * LƯU Ý LỊCH SỬ: web `Gl\Dict\Gldmtk` hiện dùng Eloquent `GlDmTk::all()` thay vì
 * SP. Query này đi theo SP gốc vì:
 * 1. AGENTS.md §2 yêu cầu ưu tiên SP khi simba-docs có.
 * 2. `asGLGetDMTK` trả đúng shape SimbaERP (kể cả `pStruct` để lấy cây tài khoản).
 * 3. Web vẫn hoạt động, chỉ API dùng SP — không phá vỡ gì.
 *
 * `tk` là khoá chính cùng `ma_cty`, độ dài NVARCHAR(20), **giữ nguyên chuỗi**
 * (tài khoản kế toán như `111`, `1111`, `131`).
 */
final class GldmtkQuery
{
    use ResolvesCompany;

    /**
     * Danh sách tài khoản.
     *
     * @param null|string $search Prefix theo số tài khoản (SP làm prefix, không exact)
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        // KHONG truyen pStruct: da thu '1' -> SP tra RONG (0 dong).
        // simba-docs khong ghi gia tri hop le nao khac ngoai mac dinh,
        // nen bo han tham so nay thay vi doan.
        return AsGLGetDMTK::call([
            'pMa_cty' => $companyCode,
            'pTk'     => $search,
        ]);
    }

    /**
     * Một tài khoản theo số hiệu — khớp **CHÍNH XÁC**.
     *
     * `asGLGetDMTK` dùng `pTk` là prefix search → phải lọc lại, nếu không tìm
     * `111` sẽ trả cả `1111`, `1112`... (PROJECT_CONVENTIONS §2.8).
     *
     * @return null|object
     */
    public function findByCode(string $tk, ?string $maCty = null): ?object
    {
        $target = trim($tk);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($tk, $maCty) as $row) {
            if (trim((string) $this->value($row, 'tk')) === $target) {
                return $row;
            }
        }

        return null;
    }

    /**
     * Tạo tài khoản.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool, tk:string, ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        $tk = trim((string) ($data['tk'] ?? ''));

        if ('' === $tk) {
            throw new InvalidArgumentException('Thiếu `tk` khi tạo tài khoản.');
        }

        return $this->persist(AsGLInsDMTK::class, $tk, $data, $maCty, $user);
    }

    /**
     * Cập nhật tài khoản.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool, tk:string, ret:int}
     */
    public function update(string $tk, array $data, ?string $maCty = null, string $user = ''): array
    {
        $tk = trim($tk);

        if ('' === $tk) {
            throw new InvalidArgumentException('Thiếu `tk` khi cập nhật tài khoản.');
        }

        return $this->persist(AsGLUpdDMTK::class, $tk, $data, $maCty, $user);
    }

    /**
     * Xoá tài khoản.
     *
     * @throws InvalidArgumentException Khi không tìm thấy
     */
    public function delete(string $tk, ?string $maCty = null): bool
    {
        if (null === $this->findByCode($tk, $maCty)) {
            throw new InvalidArgumentException("Không tìm thấy tài khoản '{$tk}'.");
        }

        $companyCode = $this->resolveCompanyCode($maCty);

        AsGLDelDMTK::call([
            'pMa_cty' => $companyCode,
            'pTk'     => trim($tk),
        ]);

        return true;
    }

    /**
     * Gọi SP insert/update.
     *
     * `GlDmTk` có 16 cột NOT NULL — gửi đủ để tránh NULL ngoài ý muốn
     * (simba-docs/tables/GlDmTk.md).
     *
     * @param class-string         $procedureClass
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool, tk:string, ret:int}
     */
    private function persist(
        string $procedureClass,
        string $tk,
        array $data,
        ?string $maCty,
        string $user,
    ): array {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $payload = [
            'pMa_cty' => $companyCode,
            'pTk'     => $tk,
            'pLUser'  => $user,
        ];

        // ten_tk NOT NULL, KHÔNG có default -> phải luôn gửi (dù rỗng).
        $payload['pTen_tk'] = trim((string) ($data['ten_tk'] ?? ''));
        $payload['pMa_nt']  = trim((string) ($data['ma_nt'] ?? ''));

        // BIT NOT NULL, có default — truyền int 0/1.
        $payload['pChi_tiet'] = $this->bit($data, 'chi_tiet', true);
        $payload['pTk_sc']    = $this->bit($data, 'tk_sc', true);
        $payload['pTk_cn']    = $this->bit($data, 'tk_cn', false);
        $payload['pKsd']      = $this->bit($data, 'ksd', false);

        // INT NOT NULL, default 1.
        $bacTk = (int) ($data['bac_tk'] ?? 1);
        $payload['pBac_tk'] = $bacTk > 0 ? $bacTk : 1;

        $payload['pTk_me'] = trim((string) ($data['tk_me'] ?? ''));

        // NVARCHAR(1) NOT NULL, default ''.
        $payload['pPp_tinh_tggs_no'] = $this->char1($data, 'pp_tinh_tggs_no');
        $payload['pPp_tinh_tggs_co'] = $this->char1($data, 'pp_tinh_tggs_co');
        $payload['pKieu_sd']         = $this->char1($data, 'kieu_sd');

        $payload['pSo_tk']   = trim((string) ($data['so_tk'] ?? ''));
        $payload['pMa_ngh']  = trim((string) ($data['ma_ngh'] ?? ''));
        $payload['pTen_ngh'] = trim((string) ($data['ten_ngh'] ?? ''));
        $payload['pTinh_tp'] = trim((string) ($data['tinh_tp'] ?? ''));

        /** @var Collection $result */
        $result = $procedureClass::call($payload);

        $row = $result->first();
        $ret = is_array($row) ? ($row['pRet'] ?? 0) : ($row->pRet ?? 0);
        $ret = (int) $ret;

        return ['ok' => 0 === $ret, 'tk' => $tk, 'ret' => $ret];
    }

    /**
     * Đọc cờ BIT — trả 0/1 cho SP.
     */
    private function bit(array $data, string $key, bool $default): int
    {
        if (!\array_key_exists($key, $data) || null === $data[$key]) {
            return $default ? 1 : 0;
        }

        return $data[$key] ? 1 : 0;
    }

    /**
     * Đọc cột NVARCHAR(1) — cắt đúng 1 ký tự.
     */
    private function char1(array $data, string $key): string
    {
        $value = trim((string) ($data[$key] ?? ''));

        return '' === $value ? '' : mb_substr($value, 0, 1, 'UTF-8');
    }

    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }
}
