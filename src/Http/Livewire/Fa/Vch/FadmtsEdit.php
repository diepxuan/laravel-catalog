<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Vch;

use Diepxuan\Simba\StoredProcedures\AsFaDelDMTS;
use Diepxuan\Simba\StoredProcedures\AsFaGetDMTS;
use Diepxuan\Simba\StoredProcedures\AsFaInsDMTS;
use Diepxuan\Simba\StoredProcedures\AsFaUpdDMTS;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 591 — FA: **Sổ tài sản cố định** `FaDmTs` — Màn hình Mới / Sửa / Xoá
 * (menu 20.10.02).
 *
 * 🔑 DLL `FADMTS.dll/AsiaErp.UserInterface/frmFADMTS.cs`:
 * `frmFADMTS : frmDMView` — **ẩn** `cmdChgCode` (KHÔNG Đổi mã), `cmdPrint`
 * (KHÔNG In) → **Mới · Sửa · Xoá**. `frmFADMTSEdit` bind `ma_ts, ten_ts, Dvt,
 * nha_cc, nuoc_sx, cong_suat, nam_sx, so_luong, ngay_dvsd, ngay_tang, ma_tg_ts,
 * ngay_bdkh, ngay_gt_cl, ngay_dc, ld_dc, So_ct, Ngay_ct, ma_nhts1/2/3, ma_phi,
 * ma_spct, Ma_bpsd, st_kh` … (gbLine.Visible=false; cột Ma_cty/ma_ts ẩn).
 *
 * 🔑 SP (`sysDAOInfo` table `FaDmTs`):
 *  - đọc **`asFaGetDMTS`** (3 `@pMa_cty, @pMa_ts, @pStruct`) → **cty 001 = 0 dòng,
 *    cty 002 = 1 dòng** (TS001 — mặt bằng showroom, 60 cột)
 *  - `asFaInsDMTS` (**56**), `asFaUpdDMTS` (**56**), `asFaDelDMTS` (3: `pMa_cty,
 *    pMa_ts, pRet`) — SP xoá cả `FaDmTs1`, `FaDmLk`, `FaDtSd` (is_dmts=1)
 *  - `pCUser` (Ins) / `pLUser` (Upd)
 *  - `pSo_ct`/`pNgay_ct`/`pNgay_tang`/`pMa_tg_ts` ...; `pTinh_kh, pSt_kh, pTl_kh,
 *    pNg_gia_n1..n4, pGt_kh_n1..n4, pGt_cl_n1..n4, pKh_th_n1..n4, pSua_kh`
 *
 * 🐛 3 wrapper bug đã fix (pRet OUTPUT): `AsFaInsDMTS`, `AsFaUpdDMTS`, `AsFaDelDMTS`.
 */
class FadmtsEdit extends Component
{
    public ?string $pMa_ts = null;

    public string $pMode = 'create';

    public string $pTen_ts = '';

    public string $pDvt = '';

    public float $pSo_luong = 1;

    public string $pNha_cc = '';

    public string $pNuoc_sx = '';

    public string $pNam_sx = '';

    public string $pNgay_dvsd = '';

    public string $pCong_suat = '';

    public string $pMa_bpsd = '';

    public string $pma_spct = '';

    public string $pma_phi = '';

    public string $pTk_ts = '';

    public string $pTk_kh = '';

    public string $pTk_cp = '';

    public string $pma_nhts1 = '';

    public string $pma_nhts2 = '';

    public string $pma_nhts3 = '';

    public string $pMa_tg_ts = '';

    public string $pSo_ct = '';

    public string $pNgay_ct = '';

    public string $pNgay_tang = '';

    public string $pNgay_bdkh = '';

    public string $pNgay_gt_cl = '';

    public string $pNgay_dc = '';

    public string $pLd_dc = '';

    public bool $pTinh_kh = false;

    public string $pSt_kh = '0';

    public float $pTl_kh = 0;

    public float $pNg_gia_n1 = 0;

    public float $pT_ng_gia = 0;

    public float $pGt_cl_n1 = 0;

    public float $pT_gt_cl = 0;

    public float $pKh_th_n1 = 0;

    public float $pT_kh_th = 0;

    public bool $pSua_kh = false;

    public ?string $errorMessage = null;

    public ?string $successMessage = null;

    public function mount(?string $id = null): void
    {
        $this->pNgay_ct = now()->format('Y-m-d');
        $this->pNgay_tang = now()->format('Y-m-d');
        $this->pNgay_dvsd = now()->format('Y-m-d');

        if (null !== $id && '' !== $id) {
            $this->pMode = 'edit';
            $this->loadRecord($id);
        }
    }

    public function loadRecord(string $maTs): void
    {
        try {
            $rows = AsFaGetDMTS::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pMa_ts' => $maTs,
                'pStruct' => '0',
            ]);
        } catch (\Throwable $e) {
            report($e);
            $this->errorMessage = 'Không tải được tài sản: '.$e->getMessage();

            return;
        }

        $first = $rows->first();
        if (null === $first) {
            $this->errorMessage = 'Không tìm thấy tài sản '.$maTs.'.';

            return;
        }

        $h = is_array($first) ? $first : (array) $first;
        $this->pMa_ts = (string) ($h['ma_ts'] ?? $maTs);
        $this->pTen_ts = (string) ($h['ten_ts'] ?? '');
        $this->pDvt = (string) ($h['dvt'] ?? '');
        $this->pSo_luong = (float) ($h['so_luong'] ?? 1);
        $this->pNha_cc = (string) ($h['nha_cc'] ?? '');
        $this->pNuoc_sx = (string) ($h['nuoc_sx'] ?? '');
        $this->pNam_sx = (string) ($h['nam_sx'] ?? '');
        $this->pNgay_dvsd = $this->dateOnly($h['ngay_dvsd'] ?? '');
        $this->pCong_suat = (string) ($h['cong_suat'] ?? '');
        $this->pMa_bpsd = (string) ($h['ma_bpsd'] ?? '');
        $this->pma_spct = (string) ($h['ma_spct'] ?? '');
        $this->pma_phi = (string) ($h['ma_phi'] ?? '');
        $this->pTk_ts = (string) ($h['tk_ts'] ?? '');
        $this->pTk_kh = (string) ($h['tk_kh'] ?? '');
        $this->pTk_cp = (string) ($h['tk_cp'] ?? '');
        $this->pma_nhts1 = (string) ($h['ma_nhts1'] ?? '');
        $this->pma_nhts2 = (string) ($h['ma_nhts2'] ?? '');
        $this->pma_nhts3 = (string) ($h['ma_nhts3'] ?? '');
        $this->pMa_tg_ts = (string) ($h['ma_tg_ts'] ?? '');
        $this->pSo_ct = (string) ($h['so_ct'] ?? '');
        $this->pNgay_ct = $this->dateOnly($h['ngay_ct'] ?? '');
        $this->pNgay_tang = $this->dateOnly($h['ngay_tang'] ?? '');
        $this->pNgay_bdkh = $this->dateOnly($h['ngay_bdkh'] ?? '');
        $this->pNgay_gt_cl = $this->dateOnly($h['ngay_gt_cl'] ?? '');
        $this->pNgay_dc = $this->dateOnly($h['ngay_dc'] ?? '');
        $this->pLd_dc = (string) ($h['ld_dc'] ?? '');
        $this->pTinh_kh = (bool) ($h['tinh_kh'] ?? false);
        $this->pSt_kh = (string) ($h['st_kh'] ?? '0');
        $this->pTl_kh = (float) ($h['tl_kh'] ?? 0);
        $this->pNg_gia_n1 = (float) ($h['ng_gia_n1'] ?? 0);
        $this->pT_ng_gia = (float) ($h['t_ng_gia'] ?? 0);
        $this->pGt_cl_n1 = (float) ($h['gt_cl_n1'] ?? 0);
        $this->pT_gt_cl = (float) ($h['t_gt_cl'] ?? 0);
        $this->pKh_th_n1 = (float) ($h['kh_th_n1'] ?? 0);
        $this->pT_kh_th = (float) ($h['t_kh_th'] ?? 0);
        $this->pSua_kh = (bool) ($h['sua_kh'] ?? false);
    }

    public function submit(): void
    {
        $this->errorMessage = null;
        $this->successMessage = null;

        $this->validate([
            'pTen_ts' => ['required', 'string', 'max:100'],
            'pNgay_ct' => ['required', 'date'],
        ], [
            'pTen_ts.required' => 'Tên tài sản không được rỗng.',
            'pNgay_ct.required' => 'Ngày chứng từ không được rỗng.',
        ]);

        $maCty = (string) \CatalogService::company()->id;
        $maTs = trim((string) $this->pMa_ts);

        try {
            $payload = [
                'pMa_cty' => $maCty,
                'pMa_ts' => $maTs,
                'pTen_ts' => trim($this->pTen_ts),
                'pDvt' => trim($this->pDvt),
                'pSo_luong' => $this->pSo_luong,
                'pNha_cc' => trim($this->pNha_cc),
                'pNuoc_sx' => trim($this->pNuoc_sx),
                'pNam_sx' => '' !== trim($this->pNam_sx) ? (int) $this->pNam_sx : 0,
                'pNgay_dvsd' => '' !== $this->pNgay_dvsd ? $this->pNgay_dvsd : null,
                'pCong_suat' => trim($this->pCong_suat),
                'pMa_bpsd' => trim($this->pMa_bpsd),
                'pma_spct' => trim($this->pma_spct),
                'pma_phi' => trim($this->pma_phi),
                'pTk_ts' => trim($this->pTk_ts),
                'pTk_kh' => trim($this->pTk_kh),
                'pTk_cp' => trim($this->pTk_cp),
                'pma_nhts1' => trim($this->pma_nhts1),
                'pma_nhts2' => trim($this->pma_nhts2),
                'pma_nhts3' => trim($this->pma_nhts3),
                'pMa_tg_ts' => trim($this->pMa_tg_ts),
                'pSo_ct' => trim($this->pSo_ct),
                'pNgay_ct' => $this->pNgay_ct,
                'pNgay_tang' => '' !== $this->pNgay_tang ? $this->pNgay_tang : null,
                'pMa_giam_ts' => '',
                'pNgay_giam' => null,
                'pNgay_gt_cl' => '' !== $this->pNgay_gt_cl ? $this->pNgay_gt_cl : null,
                'pNgay_bdkh' => '' !== $this->pNgay_bdkh ? $this->pNgay_bdkh : null,
                'pNgay_tkh' => null,
                'pNgay_Dc' => '' !== $this->pNgay_dc ? $this->pNgay_dc : null,
                'pLd_Dc' => trim($this->pLd_dc),
                'pTinh_kh' => $this->pTinh_kh,
                'pSt_kh' => (int) $this->pSt_kh,
                'pTl_kh' => $this->pTl_kh,
                'pNg_gia_n1' => $this->pNg_gia_n1,
                'pNg_gia_n2' => 0,
                'pNg_gia_n3' => 0,
                'pNg_gia_n4' => 0,
                'pT_ng_gia' => $this->pT_ng_gia,
                'pGt_kh_n1' => 0,
                'pGt_kh_n2' => 0,
                'pGt_kh_n3' => 0,
                'pGt_kh_n4' => 0,
                'pT_gt_kh' => 0,
                'pGt_cl_n1' => $this->pGt_cl_n1,
                'pGt_cl_n2' => 0,
                'pGt_cl_n3' => 0,
                'pGt_cl_n4' => 0,
                'pT_gt_cl' => $this->pT_gt_cl,
                'pKh_th_n1' => $this->pKh_th_n1,
                'pKh_th_n2' => 0,
                'pKh_th_n3' => 0,
                'pKh_th_n4' => 0,
                'pT_kh_th' => $this->pT_kh_th,
                'pSua_kh' => $this->pSua_kh,
            ];

            if ('edit' === $this->pMode) {
                $payload['pLUser'] = $this->lUser();
                $ret = $this->retOf(AsFaUpdDMTS::call($payload));
            } else {
                $payload['pCUser'] = $this->lUser();
                $ret = $this->retOf(AsFaInsDMTS::call($payload));
            }

            if (0 !== $ret) {
                throw new \RuntimeException('Lỗi lưu tài sản (pRet='.$ret.').');
            }

            $this->successMessage = 'Đã lưu tài sản '.$maTs.'.';
            $this->pMode = 'edit';
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function deleteRecord(): void
    {
        $this->errorMessage = null;
        $this->successMessage = null;

        if (null === $this->pMa_ts || '' === trim($this->pMa_ts)) {
            $this->errorMessage = 'Chưa có tài sản để xóa.';

            return;
        }

        try {
            $ret = $this->retOf(AsFaDelDMTS::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pMa_ts' => $this->pMa_ts,
            ]));
            if (0 !== $ret) {
                throw new \RuntimeException('Không thể xóa tài sản (pRet='.$ret.').');
            }

            $this->successMessage = 'Đã xóa tài sản '.$this->pMa_ts.'.';
            $this->redirect(simbaroute('fa.vch.fadmts'));
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        return view('catalog::fa.vch.fadmts-edit', [
            'mode' => $this->pMode,
        ])->layout('catalog::layouts.app');
    }

    private function retOf(mixed $res): int
    {
        $first = $res->first() ?? null;
        if (null === $first) {
            return 0;
        }
        $a = is_array($first) ? $first : (array) $first;

        return (int) ($a['pRet'] ?? 0);
    }

    private function dateOnly(mixed $value): string
    {
        if (null === $value || '' === (string) $value) {
            return '';
        }

        try {
            return \Illuminate\Support\Carbon::parse((string) $value)->format('Y-m-d');
        } catch (\Throwable) {
            return substr((string) $value, 0, 10);
        }
    }

    private function lUser(): string
    {
        try {
            return (string) (\CatalogService::simbaUser()->username ?? auth()->user()->name ?? 'SYSTEM');
        } catch (\Throwable) {
            return 'SYSTEM';
        }
    }
}
