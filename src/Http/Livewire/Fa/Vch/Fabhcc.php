<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Vch;

use Diepxuan\Simba\StoredProcedures\AsFaDelBHCC;
use Diepxuan\Simba\StoredProcedures\AsFaGetBHCC;
use Diepxuan\Simba\StoredProcedures\AsFaInsBHCC;
use Diepxuan\Simba\StoredProcedures\AsFaUpdBHCC;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 131 + 568 — FA: Báo hỏng công cụ dụng cụ (FABHCC), menu 20.15.05.
 *
 * Route: `fa.vch.fabhcc` (metadata voucher, dll FABHCC, code_name **MA_BHCC**,
 * sysMenu.par1 = **FA3**).
 *
 * 🔑 DLL `FABHCC.dll/.../frmFABHCC.cs`: `frmFABHCC : frmDMView` — **ẩn**
 * `cmdChgCode` + `cmdPrint` → **Mới · Sửa · Xoá** (KHÔNG Đổi mã, KHÔNG In).
 * `frmFABHCCEdit` bind `ma_cc, so_ct, ngay_ct, ten_cc, dvt, so_luong, don_gia,
 * ngay_giam, is_giam?, tk_cp, tk_cc, ma_bpsd, gt_da_kh, stt_rec`.
 *
 * 🔑 SP (DLL DAO + `OBJECT_DEFINITION`; bảng **`FADMCC`** lọc `tg=0`):
 *  - đọc **`asFaGetBHCC`** (1 `@pMa_cty`) → `select ... from Fadmcc where
 *    Ma_cty = @pMa_cty and tg=0` → **cty 001 = 0 dòng** (FADMCC rỗng)
 *  - `asFaGetBHCCInfo` (5: `pMa_cty, pMa_cc, pID, pIsEdit, pStt_rec`) — số lượng
 *    còn lại
 *  - `asFaInsBHCC` (18: `pMa_cty, pMa_cc, pstt_rec, pstt_rec0, pSo_ct, pNgay_ct,
 *    pTen_cc, pDvt, pSo_luong, pDon_gia, pNgay_giam, pmoduleid, pUser, pTk_cp,
 *    pTk_cc, pMa_bpsd, pGt_da_Kh, pRet`)
 *  - `asFaUpdBHCC` (10: `pMa_cty, pMa_cc, pSo_luong, pNgay_giam, pUser, pID,
 *    ptk_cp, pMa_bpsd, pGt_da_Kh, pRet`)
 *  - `asFaDelBHCC` (4: `pMa_cty, pMa_cc, pID, pRet`)
 *  - khoá **`(ma_cty, ma_cc, id)`** (`ID` của dòng FADMCC)
 */
class Fabhcc extends Component
{
    public string $pMa_cc = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = [
        'id' => '', 'ma_cc' => '', 'stt_rec' => '', 'stt_rec0' => '', 'so_ct' => '',
        'ngay_ct' => '', 'ten_cc' => '', 'dvt' => '', 'so_luong' => 0, 'don_gia' => 0,
        'ngay_giam' => '', 'tk_cp' => '', 'tk_cc' => '', 'ma_bpsd' => '', 'gt_da_kh' => 0,
    ];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $deleteRow = ['ma_cc' => '', 'id' => ''];

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = [
            'id' => '', 'ma_cc' => '', 'stt_rec' => '', 'stt_rec0' => '', 'so_ct' => '',
            'ngay_ct' => date('Y-m-d'), 'ten_cc' => '', 'dvt' => '', 'so_luong' => 0, 'don_gia' => 0,
            'ngay_giam' => date('Y-m-d'), 'tk_cp' => '', 'tk_cc' => '', 'ma_bpsd' => '', 'gt_da_kh' => 0,
        ];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maCc, string $id): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maCc, $id);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy báo hỏng CCDC '.$maCc.'.';

            return;
        }

        $this->form = [
            'id' => (string) ($row['id'] ?? ''),
            'ma_cc' => (string) ($row['ma_cc'] ?? ''),
            'stt_rec' => (string) ($row['stt_rec'] ?? ''),
            'stt_rec0' => (string) ($row['stt_rec0'] ?? ''),
            'so_ct' => (string) ($row['so_ct'] ?? ''),
            'ngay_ct' => $this->dateOnly($row['ngay_ct'] ?? null),
            'ten_cc' => (string) ($row['ten_cc'] ?? ''),
            'dvt' => (string) ($row['dvt'] ?? ''),
            'so_luong' => (float) ($row['so_luong'] ?? 0),
            'don_gia' => (float) ($row['don_gia'] ?? 0),
            'ngay_giam' => $this->dateOnly($row['ngay_giam'] ?? null),
            'tk_cp' => (string) ($row['tk_cp'] ?? ''),
            'tk_cc' => (string) ($row['tk_cc'] ?? ''),
            'ma_bpsd' => (string) ($row['ma_bpsd'] ?? ''),
            'gt_da_kh' => (float) ($row['gt_da_kh'] ?? 0),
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
        ], [
            'form.ma_cc.required' => 'Mã CCDC không được rỗng.',
            'form.ten_cc.required' => 'Tên CCDC không được rỗng.',
            'form.so_ct.required' => 'Số chứng từ không được rỗng.',
        ]);

        try {
            if ($this->isEditing) {
                $res = AsFaUpdBHCC::call([
                    'pMa_cty' => $this->companyId(),
                    'pMa_cc' => trim((string) $this->form['ma_cc']),
                    'pSo_luong' => (float) $this->form['so_luong'],
                    'pNgay_giam' => trim((string) $this->form['ngay_giam']),
                    'pUser' => $this->lUser(),
                    'pID' => trim((string) $this->form['id']),
                    'ptk_cp' => trim((string) $this->form['tk_cp']),
                    'pMa_bpsd' => trim((string) $this->form['ma_bpsd']),
                    'pGt_da_Kh' => (float) $this->form['gt_da_kh'],
                ]);
            } else {
                $res = AsFaInsBHCC::call([
                    'pMa_cty' => $this->companyId(),
                    'pMa_cc' => trim((string) $this->form['ma_cc']),
                    'pstt_rec' => trim((string) $this->form['stt_rec']),
                    'pstt_rec0' => trim((string) $this->form['stt_rec0']),
                    'pSo_ct' => trim((string) $this->form['so_ct']),
                    'pNgay_ct' => trim((string) $this->form['ngay_ct']),
                    'pTen_cc' => trim((string) $this->form['ten_cc']),
                    'pDvt' => trim((string) $this->form['dvt']),
                    'pSo_luong' => (float) $this->form['so_luong'],
                    'pDon_gia' => (float) $this->form['don_gia'],
                    'pNgay_giam' => trim((string) $this->form['ngay_giam']),
                    'pmoduleid' => 'FA',
                    'pUser' => $this->lUser(),
                    'pTk_cp' => trim((string) $this->form['tk_cp']),
                    'pTk_cc' => trim((string) $this->form['tk_cc']),
                    'pMa_bpsd' => trim((string) $this->form['ma_bpsd']),
                    'pGt_da_Kh' => (float) $this->form['gt_da_kh'],
                ]);
            }

            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật báo hỏng CCDC {$this->form['ma_cc']}."
                : "Đã thêm báo hỏng CCDC {$this->form['ma_cc']}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maCc, string $id): void
    {
        $this->deleteRow = ['ma_cc' => $maCc, 'id' => $id];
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
            $res = AsFaDelBHCC::call([
                'pMa_cty' => $this->companyId(),
                'pMa_cc' => (string) $this->deleteRow['ma_cc'],
                'pID' => (string) $this->deleteRow['id'],
            ]);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Không thể xóa (pRet={$ret}).");
            }

            $this->statusMessage = 'Đã xóa báo hỏng CCDC '.$this->deleteRow['ma_cc'].'.';
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsFaGetBHCC::call([
                'pMa_cty' => $this->companyId(),
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được báo hỏng công cụ dụng cụ: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'id' => $item->id ?? '',
            'ma_cc' => $item->ma_cc ?? '',
            'stt_rec' => $item->stt_rec ?? '',
            'stt_rec0' => $item->stt_rec0 ?? '',
            'so_ct' => $item->so_ct ?? '',
            'ngay_ct' => $item->ngay_ct ?? null,
            'ten_cc' => $item->ten_cc ?? '',
            'dvt' => $item->dvt ?? '',
            'so_luong' => (float) ($item->so_luong ?? 0),
            'don_gia' => (float) ($item->don_gia ?? 0),
            'ngay_giam' => $item->ngay_giam ?? null,
            'tk_cp' => $item->tk_cp ?? '',
            'tk_cc' => $item->tk_cc ?? '',
            'ma_bpsd' => $item->ma_bpsd ?? '',
            'gt_da_kh' => (float) ($item->gt_da_kh ?? 0),
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        if ('' !== trim($this->pMa_cc)) {
            $s = mb_strtolower($this->pMa_cc);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_cc), $s)
                || str_contains(mb_strtolower((string) $it->ten_cc), $s))->values();
        }

        return view('catalog::fa.vch.fabhcc', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maCc, string $id): ?array
    {
        $rows = AsFaGetBHCC::call(['pMa_cty' => $this->companyId()]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_cc'] ?? '') === $maCc
                && (string) ($arr['id'] ?? '') === $id) {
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
