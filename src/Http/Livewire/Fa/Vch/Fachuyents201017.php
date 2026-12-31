<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Vch;

use Diepxuan\Simba\StoredProcedures\AsFADelDTSD;
use Diepxuan\Simba\StoredProcedures\AsFAGetDTSD;
use Diepxuan\Simba\StoredProcedures\AsFAInsDTSD;
use Diepxuan\Simba\StoredProcedures\AsFAUpdDTSD;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 238 + 565 — FA: Điều chuyển tài sản (FAChuyenTS), menu 20.10.17.
 *
 * Route: `fa.vch.fachuyents201017` (metadata voucher, dll FAChuyenTS; 2 menu
 * cùng DLL nên route_name có suffix menuid).
 *
 * 🔑 DLL `FAChuyenTS.dll/.../frmFAChuyenTS.cs`: `frmFAChuyenTS : frmDMComplexView`
 * — **ẩn** `cmdChgCode`, `txtValue`, `cboFilter`, `cmdSearch`, `lblTen`
 * (KHÔNG ẩn `cmdPrint`!) → **Mới · Sửa · Xoá · In** (KHÔNG Đổi mã, KHÔNG tìm kiếm).
 * `frmFAChuyenTSEdit : frmDMComplexEdit` bind `ma_ts, ngay, loai_dt, ma_bpsd,
 * ma_spct, ma_phi, tk_ts, tk_kh, tk_cp`.
 *
 * 🔑 SP (`sysDAOInfo` table **`FADTSD`** — `sysDictionaryComplexInfo` 20.10.08:
 * code_name **FAChuyenTS**; 20.10.17 dùng chung):
 *  - đọc **`asFAGetDTSD`** (1 `@pMa_cty`) → `SELECT b.ma_cty, b.ma_ts, b.ngay,
 *    b.loai_dt, b.is_dmts, b.ma_bpsd, b.ma_spct, b.ma_phi, b.tk_ts, b.tk_kh,
 *    b.tk_cp, b.cdate, b.cuser, b.ldate, b.luser FROM fadtsd AS b
 *    WHERE b.ma_cty = @pMa_cty AND b.is_dmts = 0` → **cty 001 = 0 dòng**
 *    (cty 002 có 6 dòng nhưng `is_dmts = 1` → SP lọc **0 dòng**)
 *  - `asFAInsDTSD` (15), `asFAUpdDTSD` (13 — **không có `pCdate/pCuser`**),
 *    `asFADelDTSD` (5 `pMa_cty, pMa_ts, pNgay, pLoai_dt, pRet`)
 *  - khoá phức hợp **`(ma_cty, ma_ts, ngay, loai_dt)`**
 *  - `loai_dt` là loại đối tượng được điều chuyển: `MA_BPSD`, `MA_SPCT`, `MA_PHI`
 */
class Fachuyents201017 extends Component
{
    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = [
        'ma_ts' => '', 'ngay' => '', 'loai_dt' => 'MA_BPSD', 'ma_bpsd' => '',
        'ma_spct' => '', 'ma_phi' => '', 'tk_ts' => '', 'tk_kh' => '', 'tk_cp' => '',
    ];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $deleteRow = ['ma_ts' => '', 'ngay' => '', 'loai_dt' => ''];

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = [
            'ma_ts' => '', 'ngay' => date('Y-m-d'), 'loai_dt' => 'MA_BPSD', 'ma_bpsd' => '',
            'ma_spct' => '', 'ma_phi' => '', 'tk_ts' => '', 'tk_kh' => '', 'tk_cp' => '',
        ];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maTs, string $ngay, string $loaiDt): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maTs, $ngay, $loaiDt);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy điều chuyển tài sản '.$maTs.'.';

            return;
        }

        $this->form = [
            'ma_ts' => (string) ($row['ma_ts'] ?? ''),
            'ngay' => $this->dateOnly($row['ngay'] ?? null),
            'loai_dt' => (string) ($row['loai_dt'] ?? ''),
            'ma_bpsd' => (string) ($row['ma_bpsd'] ?? ''),
            'ma_spct' => (string) ($row['ma_spct'] ?? ''),
            'ma_phi' => (string) ($row['ma_phi'] ?? ''),
            'tk_ts' => (string) ($row['tk_ts'] ?? ''),
            'tk_kh' => (string) ($row['tk_kh'] ?? ''),
            'tk_cp' => (string) ($row['tk_cp'] ?? ''),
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
            'form.ma_ts' => ['required', 'string', 'max:20'],
            'form.ngay' => ['required', 'date'],
            'form.loai_dt' => ['required', 'string', 'max:20'],
        ], [
            'form.ma_ts.required' => 'Mã tài sản không được rỗng.',
            'form.ngay.required' => 'Ngày điều chuyển không được rỗng.',
            'form.loai_dt.required' => 'Loại đối tượng không được rỗng.',
        ]);

        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_ts' => trim((string) $this->form['ma_ts']),
            'pNgay' => trim((string) $this->form['ngay']),
            'pLoai_dt' => trim((string) $this->form['loai_dt']),
            'pMa_bpsd' => trim((string) $this->form['ma_bpsd']),
            'pMa_spct' => trim((string) $this->form['ma_spct']),
            'pMa_phi' => trim((string) $this->form['ma_phi']),
            'pTk_ts' => trim((string) $this->form['tk_ts']),
            'pTk_kh' => trim((string) $this->form['tk_kh']),
            'pTk_cp' => trim((string) $this->form['tk_cp']),
        ];

        if ($this->isEditing) {
            $payload['pLdate'] = date('Y-m-d H:i:s');
            $payload['pLuser'] = $this->lUser();
            $class = AsFAUpdDTSD::class;
        } else {
            $payload['pCdate'] = date('Y-m-d H:i:s');
            $payload['pCuser'] = $this->lUser();
            $payload['pLdate'] = date('Y-m-d H:i:s');
            $payload['pLuser'] = $this->lUser();
            $class = AsFAInsDTSD::class;
        }

        try {
            $res = $class::call($payload);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật điều chuyển {$payload['pMa_ts']}."
                : "Đã thêm điều chuyển {$payload['pMa_ts']}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maTs, string $ngay, string $loaiDt): void
    {
        $this->deleteRow = ['ma_ts' => $maTs, 'ngay' => $ngay, 'loai_dt' => $loaiDt];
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
        if ('' === trim((string) ($this->deleteRow['ma_ts'] ?? ''))) {
            return;
        }

        try {
            $res = AsFADelDTSD::call([
                'pMa_cty' => $this->companyId(),
                'pMa_ts' => (string) $this->deleteRow['ma_ts'],
                'pNgay' => (string) $this->deleteRow['ngay'],
                'pLoai_dt' => (string) $this->deleteRow['loai_dt'],
            ]);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Không thể xóa (pRet={$ret}).");
            }

            $this->statusMessage = 'Đã xóa điều chuyển '.$this->deleteRow['ma_ts'].'.';
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsFAGetDTSD::call([
                'pMa_cty' => $this->companyId(),
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được điều chuyển tài sản: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_cty' => $item->ma_cty ?? '',
            'ma_ts' => $item->ma_ts ?? '',
            'ngay' => $item->ngay ?? null,
            'loai_dt' => $item->loai_dt ?? '',
            'is_dmts' => (bool) ($item->is_dmts ?? false),
            'ma_bpsd' => $item->ma_bpsd ?? '',
            'ma_spct' => $item->ma_spct ?? '',
            'ma_phi' => $item->ma_phi ?? '',
            'tk_ts' => $item->tk_ts ?? '',
            'tk_kh' => $item->tk_kh ?? '',
            'tk_cp' => $item->tk_cp ?? '',
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        return view('catalog::fa.vch.fachuyents201017', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maTs, string $ngay, string $loaiDt): ?array
    {
        $rows = AsFAGetDTSD::call(['pMa_cty' => $this->companyId()]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_ts'] ?? '') === $maTs
                && $this->dateOnly($arr['ngay'] ?? null) === $this->dateOnly($ngay)
                && (string) ($arr['loai_dt'] ?? '') === $loaiDt) {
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
