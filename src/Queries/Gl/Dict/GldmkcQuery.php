<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Gl\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLDelDMKC;
use Diepxuan\Simba\StoredProcedures\AsGLGetDMKC;
use Diepxuan\Simba\StoredProcedures\AsGLInsDMKC;
use Diepxuan\Simba\StoredProcedures\AsGLUpdDMKC;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục BÚT TOÁN KẾT CHUYỂN TỰ ĐỘNG `GlDmKc` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Gl\Dict\Gldmkc` (và alias `Co\Dict\Gldmkc`) với API
 * `Api\V1\{Gl,Co}\Dict\GldmkcController` đều gọi class này.
 *
 * ## Vì sao chỉ đọc
 *
 * Web component CHỈ hiển thị bảng (không có nút thêm/sửa/xoá — kiểm chứng:
 * view `gl/dict/gldmkc.blade.php` không có "Thêm"/"Sửa"/"Xoá"). API đối xứng
 * 1-1 với web nên cũng chỉ đọc.
 *
 * SP `asGLInsDMKC`/`asGLUpdDMKC`/`asGLDelDMKC` **có** tồn tại — nhưng bảng có
 * **khoá chính 6 cột** (`ma_cty`, `moduleid`, `tk`, `tk_du`, `id`, `stt`), rất
 * khó định danh qua URL và chưa có nghiệp vụ ghi trên Portal. Nếu sau này cần
 * ghi, làm task riêng (cần thiết kế URL + đồng bộ web trước).
 *
 * ## `pModuleid` quyết định dữ liệu
 *
 * | pModuleid | cty 001 | cty 002 |
 * |---|---:|---:|
 * | `GL` (mặc định) | 13 | 15 |
 * | `CO` | 0 | 1 |
 *
 * Nguồn dữ liệu: `asGLGetDMKC` (pMa_cty, pModuleid, pStruct).
 */
class GldmkcQuery
{
    use ResolvesCompany;

    /** Module mặc định — đồng bộ web `Gl\Dict\Gldmkc::$pModuleid`. */
    public const DEFAULT_MODULE = 'GL';

    /** Module hợp lệ — 2 menu dùng chung bảng: GL và CO. */
    public const MODULES = ['GL', 'CO'];

    /**
     * Danh sách bút toán kết chuyển.
     *
     * @param null|string $moduleid `GL` (mặc định) | `CO`
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $moduleid = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $moduleid = strtoupper(trim((string) ($moduleid ?? '')));
        if (!\in_array($moduleid, self::MODULES, true)) {
            $moduleid = self::DEFAULT_MODULE;
        }

        // `pStruct = '0'` — đồng bộ web (web truyền '0', khác với Gldmtk/Gldmnhvt
        // nơi '1' làm SP trả rỗng; ở đây web truyền '0' và trả đúng dữ liệu).
        return AsGLGetDMKC::call([
            'pMa_cty'   => $companyCode,
            'pModuleid' => $moduleid,
            'pStruct'   => '0',
        ]);
    }

    /**
     * Một dòng theo `moduleid` + `stt` — đủ định danh duy nhất cho UI.
     *
     * Khoá chính thật của bảng là 6 cột, nhưng trong phạm vi một `moduleid` thì
     * `stt` + `tk` + `tk_du` + `id` là duy nhất. Dùng `id` (INT) là gọn nhất.
     *
     * @return null|object
     */
    public function findById(string $id, ?string $moduleid = null, ?string $maCty = null): ?object
    {
        $target = trim($id);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($moduleid, $maCty) as $row) {
            if ((string) $this->value($row, 'id') === $target) {
                return $row;
            }
        }

        return null;
    }

    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }

    /**
     * Tạo bút toán kết chuyển (asGLInsDMKC) — task 551.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,stt:int,ret:int}
     */
    public function create(array $data, ?string $moduleid = null, ?string $maCty = null, string $user = ''): array
    {
        return $this->persist(AsGLInsDMKC::class, $data, $moduleid, $maCty, $user, false);
    }

    /**
     * Cập nhật bút toán kết chuyển (asGLUpdDMKC) — task 551.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,stt:int,ret:int}
     */
    public function update(array $data, ?string $moduleid = null, ?string $maCty = null, string $user = ''): array
    {
        return $this->persist(AsGLUpdDMKC::class, $data, $moduleid, $maCty, $user, true);
    }

    /**
     * Xoá bút toán kết chuyển (asGLDelDMKC) — task 551.
     *
     * Web gửi pMa_ct 'GL3', pModuleID, pTk, pTk_du, pSTT.
     */
    public function delete(string $stt, string $tk, string $tkDu, string $moduleid = 'GL', ?string $maCty = null): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = AsGLDelDMKC::call([
            'pMa_cty'   => $companyCode,
            'pModuleID' => strtoupper(trim($moduleid)) ?: self::DEFAULT_MODULE,
            'pTk'       => trim($tk),
            'pTk_du'    => trim($tkDu),
            'pMa_ct'    => 'GL3',
            'pSTT'      => (int) $stt,
        ]);
        $first = \is_object($res) && method_exists($res, 'first') ? $res->first() : $res;
        $ret = \is_array($first) ? (int) ($first['pRet'] ?? 0) : (int) (is_object($first) ? ($first->pRet ?? 0) : 0);
        if (50004 === $ret) {
            throw new \InvalidArgumentException('Không thể xoá: bút toán đã phát sinh chứng từ GLCT (pRet=50004).');
        }
        if (0 !== $ret && 1 !== $ret) {
            throw new \InvalidArgumentException("Không thể xoá bút toán kết chuyển (pRet={$ret}).");
        }

        return true;
    }

    /**
     * @param class-string $spClass
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,stt:int,ret:int}
     */
    private function persist(string $spClass, array $data, ?string $moduleid, ?string $maCty, string $user, bool $isEdit): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $module = strtoupper(trim((string) ($moduleid ?? $data['moduleid'] ?? ''))) ?: self::DEFAULT_MODULE;
        $stt = (int) ($data['stt'] ?? 0);
        if ($stt < 1) {
            throw new \InvalidArgumentException('Thiếu `stt`.');
        }
        $tenBt = trim((string) ($data['ten_bt'] ?? ''));
        $tk = trim((string) ($data['tk'] ?? ''));
        $loaiKc = trim((string) ($data['loai_kc'] ?? ''));
        if ('' === $tenBt || '' === $tk || '' === $loaiKc) {
            throw new \InvalidArgumentException('Thiếu `ten_bt`, `tk` hoặc `loai_kc`.');
        }

        $payload = [
            'pMa_cty'   => $companyCode,
            'pStt'      => $stt,
            'pModuleID' => $module,
            'pTen_bt'   => $tenBt,
            'pLoai_kc'  => $loaiKc,
            'pKc_ps'    => false,
            'pTk'       => $tk,
            'pTk_du'    => trim((string) ($data['tk_du'] ?? '')),
            'pKc_spct'  => (bool) ($data['kc_spct'] ?? false),
            'pKc_bp'    => (bool) ($data['kc_bp'] ?? false),
            'pKc_hd'    => (bool) ($data['kc_hd'] ?? false),
            'pKc_phi'   => (bool) ($data['kc_phi'] ?? false),
            'pKc_dt_ps' => (bool) ($data['kc_dt_ps'] ?? false),
            'pKc_lo'    => (bool) ($data['kc_lo'] ?? false),
            'pkSd'      => (bool) ($data['ksd'] ?? true),
            'pCUser'    => $user,
        ];
        if ($isEdit) {
            $payload['pso_ct'] = trim((string) ($data['so_ct'] ?? ''));
            $payload['pOld_Tk'] = (string) ($data['old_tk'] ?? '');
            $payload['pOld_Tk_du'] = (string) ($data['old_tk_du'] ?? '');
        } else {
            $payload['pSo_ct'] = trim((string) ($data['so_ct'] ?? ''));
        }

        $res = $spClass::call($payload);
        $first = \is_object($res) && method_exists($res, 'first') ? $res->first() : $res;
        $ret = \is_array($first) ? (int) ($first['pRet'] ?? 0) : (int) (is_object($first) ? ($first->pRet ?? 0) : 0);

        if (50004 === $ret) {
            throw new \InvalidArgumentException('Không lưu được: bút toán đã phát sinh dữ liệu (pRet=50004).');
        }
        if (0 !== $ret && 1 !== $ret && $ret < 0) {
            throw new \InvalidArgumentException("Không lưu được bút toán kết chuyển (pRet={$ret}).");
        }

        return ['ok' => true, 'stt' => $stt, 'ret' => $ret];
    }
}
