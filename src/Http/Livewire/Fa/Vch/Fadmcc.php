<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Vch;

use Diepxuan\Simba\StoredProcedures\AsFaDelDMCC;
use Diepxuan\Simba\StoredProcedures\AsFaGetDMCC;
use Diepxuan\Simba\StoredProcedures\AsFaInsDMCC;
use Diepxuan\Simba\StoredProcedures\AsFaUpdDMCC;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 241 + 567 — FA: Sổ công cụ dụng cụ (FADMCC), menu 20.15.02.
 *
 * Route: `fa.vch.fadmcc` (metadata voucher, dll FADMCC,
 * `sysDictionaryComplexInfo` menuid 20.15.02 code_name **MA_CC** table **FADMCC**).
 *
 * 🔑 DLL `FADMCC.dll/.../frmFADMCC.cs`: `frmFADMCC : frmDMComplexView` —
 * **ẩn** `cmdChgCode`, `cmdPrint` → **Mới · Sửa · Xoá** (KHÔNG Đổi mã, KHÔNG In).
 * `frmFADMCCEdit` bind `ma_cc, so_ct, ngay_ct, ten_cc, dvt, so_luong, don_gia,
 * ng_gia, gt_da_kh, gt_cl, so_ky, kh_ky, ngay_bdkh, ngay_gt_cl, tk_cc, tk_cp,
 * ma_bpsd, ma_spct, ma_phi, sua_kh`.
 *
 * 🔑 SP (`sysDAOInfo` table **`FADMCC`**):
 *  - đọc **`asFaGetDMCC`** (2 `@pMa_cty, @pMa_cc`)
 *  - `asFaInsDMCC` (26), `asFaUpdDMCC` (29 — thêm `pStt_rec0, pModuleid, pID`)
 *  - `asFaDelDMCC` (4: `pMa_cty, pMa_cc, pStt_rec, pRet`) + DLL DAO dùng
 *    `asFaCheckMaCcExists(stt_rec, ma_cc, 1)` trước khi xoá
 *  - **cty 001 = 0 dòng (cả 2 cty 0 dòng)** — task 241 trước BLOCKED vì bảng rỗng
 */
class Fadmcc extends Component
{
    public string $pMa_cc = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = [
        'stt_rec' => '', 'ma_cc' => '', 'so_ct' => '', 'ngay_ct' => '', 'ten_cc' => '',
        'dvt' => '', 'so_luong' => 0, 'don_gia' => 0, 'ng_gia' => 0, 'gt_da_kh' => 0,
        'gt_cl' => 0, 'ky_pb' => 0, 'so_ky' => 0, 'kh_ky' => 0, 'ngay_bdkh' => '',
        'ngay_gt_cl' => '', 'tk_cc' => '', 'tk_cp' => '', 'ma_bpsd' => '', 'ma_spct' => '',
        'ma_phi' => '', 'tinh_kh' => false, 'sua_kh' => false,
    ];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $deleteRow = ['stt_rec' => '', 'ma_cc' => ''];

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = [
            'stt_rec' => '', 'ma_cc' => '', 'so_ct' => '', 'ngay_ct' => date('Y-m-d'), 'ten_cc' => '',
            'dvt' => '', 'so_luong' => 0, 'don_gia' => 0, 'ng_gia' => 0, 'gt_da_kh' => 0,
            'gt_cl' => 0, 'ky_pb' => 0, 'so_ky' => 0, 'kh_ky' => 0, 'ngay_bdkh' => '',
            'ngay_gt_cl' => '', 'tk_cc' => '', 'tk_cp' => '', 'ma_bpsd' => '', 'ma_spct' => '',
            'ma_phi' => '', 'tinh_kh' => false, 'sua_kh' => false,
        ];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maCc, string $sttRec): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maCc, $sttRec);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy sổ CCDC '.$maCc.'.';

            return;
        }

        $this->form = [
            'stt_rec' => (string) ($row['stt_rec'] ?? ''),
            'ma_cc' => (string) ($row['ma_cc'] ?? ''),
            'so_ct' => (string) ($row['so_ct'] ?? ''),
            'ngay_ct' => $this->dateOnly($row['ngay_ct'] ?? null),
            'ten_cc' => (string) ($row['ten_cc'] ?? ''),
            'dvt' => (string) ($row['dvt'] ?? ''),
            'so_luong' => (float) ($row['so_luong'] ?? 0),
            'don_gia' => (float) ($row['don_gia'] ?? 0),
            'ng_gia' => (float) ($row['ng_gia'] ?? 0),
            'gt_da_kh' => (float) ($row['gt_da_kh'] ?? 0),
            'gt_cl' => (float) ($row['gt_cl'] ?? 0),
            'ky_pb' => (float) ($row['ky_pb'] ?? 0),
            'so_ky' => (float) ($row['so_ky'] ?? 0),
            'kh_ky' => (float) ($row['kh_ky'] ?? 0),
            'ngay_bdkh' => $this->dateOnly($row['ngay_bdkh'] ?? null),
            'ngay_gt_cl' => $this->dateOnly($row['ngay_gt_cl'] ?? null),
            'tk_cc' => (string) ($row['tk_cc'] ?? ''),
            'tk_cp' => (string) ($row['tk_cp'] ?? ''),
            'ma_bpsd' => (string) ($row['ma_bpsd'] ?? ''),
            'ma_spct' => (string) ($row['ma_spct'] ?? ''),
            'ma_phi' => (string) ($row['ma_phi'] ?? ''),
            'tinh_kh' => (bool) ($row['tinh_kh'] ?? false),
            'sua_kh' => (bool) ($row['sua_kh'] ?? false),
        ];
        $this->isEditing = true;
        $this->showForm = true;
    }

    public function cancelForm(): void
    {
        $this->showForm = false;
        $this->errorMessage = null;
    }

    public function save(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;

        $this->validate([
            'form.ma_cc' => ['required', 'string', 'max:20'],
            'form.ten_cc' => ['required', 'string', 'max:255'],
            'form.so_ct' => ['required', 'string', 'max:20'],
            'form.ngay_ct' => ['required', 'date'],
        ], [
            'form.ma_cc.required' => 'Mã CCDC không được rỗng.',
            'form.ten_cc.required' => 'Tên CCDC không được rỗng.',
            'form.so_ct.required' => 'Số chứng từ không được rỗng.',
            'form.ngay_ct.required' => 'Ngày chứng từ không được rỗng.',
        ]);

        $payload = [
            'pMa_cty' => $this->companyId(),
            'pStt_rec' => trim((string) $this->form['stt_rec']),
            'pMa_cc' => trim((string) $this->form['ma_cc']),
            'pSo_ct' => trim((string) $this->form['so_ct']),
            'pNgay_ct' => trim((string) $this->form['ngay_ct']),
            'pTen_cc' => trim((string) $this->form['ten_cc']),
            'pDvt' => trim((string) $this->form['dvt']),
            'pSo_luong' => (float) $this->form['so_luong'],
            'pDon_gia' => (float) $this->form['don_gia'],
            'pNg_gia' => (float) $this->form['ng_gia'],
            'pGt_da_kh' => (float) $this->form['gt_da_kh'],
            'pGt_cl' => (float) $this->form['gt_cl'],
            'pKy_pb' => (float) $this->form['ky_pb'],
            'pSo_ky' => (float) $this->form['so_ky'],
            'pKh_ky' => (float) $this->form['kh_ky'],
            'pNgay_bdkh' => trim((string) $this->form['ngay_bdkh']),
            'pNgay_gt_cl' => trim((string) $this->form['ngay_gt_cl']),
            'pTk_cc' => trim((string) $this->form['tk_cc']),
            'pTk_cp' => trim((string) $this->form['tk_cp']),
            'pMa_bpsd' => trim((string) $this->form['ma_bpsd']),
            'pMa_spct' => trim((string) $this->form['ma_spct']),
            'pMa_phi' => trim((string) $this->form['ma_phi']),
            'pTinh_kh' => (bool) $this->form['tinh_kh'],
            'pSua_kh' => (bool) $this->form['sua_kh'],
            'pCUser' => $this->lUser(),
        ];

        try {
            if ($this->isEditing) {
                // asFaUpdDMCC có thêm 3 param: pStt_rec0, pModuleid, pID
                $payload['pStt_rec0'] = trim((string) $this->form['stt_rec']);
                $payload['pModuleid'] = 'FA';
                $payload['pID'] = trim((string) $this->form['stt_rec']);
                $res = AsFaUpdDMCC::call($payload);
            } else {
                $res = AsFaInsDMCC::call($payload);
            }

            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật sổ CCDC {$this->form['ma_cc']}."
                : "Đã thêm sổ CCDC {$this->form['ma_cc']}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maCc, string $sttRec): void
    {
        $this->deleteRow = ['ma_cc' => $maCc, 'stt_rec' => $sttRec];
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if ('' === trim((string) ($this->deleteRow['ma_cc'] ?? ''))) {
            return;
        }

        try {
            $res = AsFaDelDMCC::call([
                'pMa_cty' => $this->companyId(),
                'pMa_cc' => (string) $this->deleteRow['ma_cc'],
                'pStt_rec' => (string) $this->deleteRow['stt_rec'],
            ]);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Không thể xóa (pRet={$ret}).");
            }

            $this->statusMessage = 'Đã xóa sổ CCDC '.$this->deleteRow['ma_cc'].'.';
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsFaGetDMCC::call([
                'pMa_cty' => $this->companyId(),
                'pMa_cc' => $this->pMa_cc,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được sổ công cụ dụng cụ: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'stt_rec' => $item->stt_rec ?? '',
            'ma_cc' => $item->ma_cc ?? '',
            'so_ct' => $item->so_ct ?? '',
            'ngay_ct' => $item->ngay_ct ?? null,
            'ten_cc' => $item->ten_cc ?? '',
            'dvt' => $item->dvt ?? '',
            'so_luong' => (float) ($item->so_luong ?? 0),
            'don_gia' => (float) ($item->don_gia ?? 0),
            'ng_gia' => (float) ($item->ng_gia ?? 0),
            'gt_da_kh' => (float) ($item->gt_da_kh ?? 0),
            'gt_cl' => (float) ($item->gt_cl ?? 0),
            'so_ky' => (float) ($item->so_ky ?? 0),
            'kh_ky' => (float) ($item->kh_ky ?? 0),
            'ngay_bdkh' => $item->ngay_bdkh ?? null,
            'ngay_gt_cl' => $item->ngay_gt_cl ?? null,
            'tk_cc' => $item->tk_cc ?? '',
            'tk_cp' => $item->tk_cp ?? '',
            'ma_bpsd' => $item->ma_bpsd ?? '',
            'ma_spct' => $item->ma_spct ?? '',
            'ma_phi' => $item->ma_phi ?? '',
            'sua_kh' => (bool) ($item->sua_kh ?? false),
        ]);

        return view('catalog::fa.vch.fadmcc', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maCc, string $sttRec): ?array
    {
        $rows = AsFaGetDMCC::call([
            'pMa_cty' => $this->companyId(),
            'pMa_cc' => $maCc,
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_cc'] ?? '') === $maCc
                && (string) ($arr['stt_rec'] ?? '') === $sttRec) {
                return $arr;
            }
        }

        return null;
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

    private function companyId(): string
    {
        return (string) \CatalogService::company()->id;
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
