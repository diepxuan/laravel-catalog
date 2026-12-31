<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Si\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMCT;
use Diepxuan\Simba\StoredProcedures\AsSIUpdDMCT;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục KHAI BÁO MÀN HÌNH NHẬP CHỨNG TỪ `SiDmCt` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Si\Vch\Sidmct` và API
 * `Api\V1\Si\Vch\SidmctController` đều gọi class này.
 *
 * ## Vì sao chỉ đọc
 *
 * Web component chỉ hiển thị bảng + 2 ô lọc (`pPhan_he`, `pMa_ct` —
 * `wire:model`), không có nút thêm/sửa/xoá. API đối xứng 1-1 nên chỉ đọc.
 *
 * ## Dữ liệu thật
 *
 * | cty | Số dòng |
 * |---|---:|
 * | 001 | **31** |
 * | 002 | **31** |
 *
 * Bảng `SiDmCt` có 51 dòng; khoá chính `ma_cty` + `ma_ct`.
 *
 * Nguồn dữ liệu: `asSIGetDMCT` (pMa_cty, pMa_ct, pPhan_he, pLanguage, pStruct).
 */
class SidmctQuery
{
    use ResolvesCompany;

    /** Ngôn ngữ mặc định — đồng bộ web `$this->pLanguage = 'vi-VN'`. */
    private const LANGUAGE = 'vi-VN';

    /**
     * Danh sách khai báo màn hình chứng từ.
     *
     * @param null|string $search Prefix theo `ma_ct`
     * @param null|string $phanHe Prefix theo `phan_he`
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $phanHe = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsSIGetDMCT::call([
            'pMa_cty'   => $companyCode,
            'pMa_ct'    => trim((string) ($search ?? '')),
            'pPhan_he'  => trim((string) ($phanHe ?? '')),
            'pLanguage' => self::LANGUAGE,
            'pStruct'   => '0',
        ]);
    }

    /**
     * Một khai báo theo mã chứng từ — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findByCode(string $maCt, ?string $phanHe = null, ?string $maCty = null): ?object
    {
        $target = trim($maCt);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($maCt, $phanHe, $maCty) as $row) {
            if (trim((string) $this->value($row, 'ma_ct')) === $target) {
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
     * Cập nhật khai báo chứng từ (asSIUpdDMCT) — task 557 (edit-only, web chỉ Sửa).
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,ma_ct:string,ret:int}
     */
    public function update(string $maCt, array $data, ?string $maCty = null): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $ma = strtoupper(trim($maCt));
        if ('' === $ma) {
            throw new \InvalidArgumentException('Thiếu `ma_ct`.');
        }

        $res = AsSIUpdDMCT::call([
            'pMa_cty'            => $companyCode,
            'pMa_ct'             => $ma,
            'pPhan_he'           => trim((string) ($data['phan_he'] ?? '')),
            'pMa_ct_me'          => trim((string) ($data['ma_ct_me'] ?? '')),
            'pTen_ct'            => trim((string) ($data['ten_ct'] ?? '')),
            'pTk_no'             => trim((string) ($data['tk_no'] ?? '')),
            'pTk_co'             => trim((string) ($data['tk_co'] ?? '')),
            'pMa_nt'             => trim((string) ($data['ma_nt'] ?? '')),
            'pSo_lien'           => (int) ($data['so_lien'] ?? 0),
            'pStt_nkc'           => (int) ($data['stt_nkc'] ?? 0),
            'pStt_ntxt'          => (int) ($data['stt_ntxt'] ?? 0),
            'pCt_dc'             => (bool) ($data['ct_dc'] ?? false),
            'pLoc_nsd'           => (bool) ($data['loc_nsd'] ?? false),
            'pVv'                => (bool) ($data['vv'] ?? false),
            'pSpct'              => (bool) ($data['spct'] ?? false),
            'pPhi'               => (bool) ($data['phi'] ?? false),
            'pBp'                => (bool) ($data['bp'] ?? false),
            'pLo'                => (bool) ($data['lo'] ?? false),
            'pSp_post'           => trim((string) ($data['sp_post'] ?? '')),
            'pSp_process'        => trim((string) ($data['sp_process'] ?? '')),
            'pPh'                => trim((string) ($data['ph'] ?? '')),
            'pSd'                => (bool) ($data['sd'] ?? false),
            'pNxt'               => trim((string) ($data['nxt'] ?? '')),
            'pMenuid'            => trim((string) ($data['menuid'] ?? '')),
            'pVn_prefix'         => trim((string) ($data['vn_prefix'] ?? '')),
            'pVn_sequence'       => (int) ($data['vn_sequence'] ?? 0),
            'pVn_postfix'        => trim((string) ($data['vn_postfix'] ?? '')),
            'pVn_pattern'        => trim((string) ($data['vn_pattern'] ?? '')),
            'pVn_width'          => (int) ($data['vn_width'] ?? 0),
            'pKieu_trung_so_ct'  => (int) ($data['kieu_trung_so_ct'] ?? 0),
            'pLanguage'          => trim((string) ($data['language'] ?? 'vi-VN')) ?: 'vi-VN',
        ]);
        $first = \is_object($res) && method_exists($res, 'first') ? $res->first() : $res;
        $ret = \is_array($first) ? (int) ($first['pRet'] ?? 0) : (int) (is_object($first) ? ($first->pRet ?? 0) : 0);
        if (0 !== $ret) {
            throw new \InvalidArgumentException("Không thể cập nhật khai báo chứng từ '{$ma}' (pRet={$ret}).");
        }

        return ['ok' => true, 'ma_ct' => $ma, 'ret' => 0];
    }
}
