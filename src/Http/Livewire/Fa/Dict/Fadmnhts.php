<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Dict;

use Diepxuan\Simba\StoredProcedures\AsFADelDMNHTS;
use Diepxuan\Simba\StoredProcedures\AsFAGetDMNHTS;
use Diepxuan\Simba\StoredProcedures\AsFAInsDMNHTS;
use Diepxuan\Simba\StoredProcedures\AsFAUpdDMNHTS;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 132 + 576 — FA: Danh mục nhóm tài sản `FaDmNhts` (menu 20.90.11).
 *
 * 🔑 DLL `FADMNHTS.dll/AsiaErp.UserInterface/frmFADMNHTS.cs`:
 * `frmFADMNHTS : frmDMComplexView` — **ẩn** `cmdChgCode`, `txtValue`, `cboFilter`,
 * `cmdSearch`, `lblTen`, `cmdPrint` → **Mới · Sửa · Xoá** (KHÔNG Đổi mã, KHÔNG In,
 * KHÔNG tìm kiếm). `frmFADMNHTSEdit` bind `ma_nhts, ten_nhts, loai_nh` (Selected),
 * `ksd` (Checked).
 * Portal trước (task 132): read-only 4 cột.
 *
 * 🔑 SP (`sysDAOInfo` table `FADMNHTS`):
 *  - đọc **`asFAGetDMNHTS`** (4 `@pMa_cty, @pMa_nhts, @pStruct, @pLoai_nh`) →
 *    **cty 002 = 7 dòng** (loai_nh=1 → 5, loai_nh=2 → 2); cty 001 = 0
 *  - `asFAInsDMNHTS` (7: `pMa_cty, pMa_nhts, pLoai_nh, pTen_nhts, pKsd, pLUser, pRet`)
 *  - `asFAUpdDMNHTS` (7), `asFADelDMNHTS` (4: `pMa_cty, pMa_nhts, pLoai_nh, pRet`)
 *  - **khoá `(ma_cty, ma_nhts, loai_nh)`** — 3 cột, `loai_nh` thuộc khoá
 *  - `sysDictionaryComplexInfo`: `FADMNHTS` code_name `MA_NHTS`
 *  - `frmFADMNHTSEdit.DisableFields()`: `ma_nhts` **ReadOnly**, `loai_nh`
 *    **Disabled**, chỉ `ten_nhts` sửa được → khi Sửa khoá cả `ma_nhts` + `loai_nh`
 */
class Fadmnhts extends Component
{
    public string $search = '';

    public string $pLoai_nh = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = ['ma_nhts' => '', 'loai_nh' => '1', 'ten_nhts' => '', 'ksd' => false];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $deleteRow = ['ma_nhts' => '', 'loai_nh' => '1'];

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = ['ma_nhts' => '', 'loai_nh' => '1', 'ten_nhts' => '', 'ksd' => false];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maNhts, string $loaiNh): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maNhts, $loaiNh);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy nhóm tài sản '.$maNhts.'.';

            return;
        }

        $this->form = [
            'ma_nhts' => (string) ($row['ma_nhts'] ?? ''),
            'loai_nh' => (string) ($row['loai_nh'] ?? '1'),
            'ten_nhts' => (string) ($row['ten_nhts'] ?? ''),
            'ksd' => (bool) ($row['ksd'] ?? false),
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
            'form.ma_nhts' => ['required', 'string', 'max:20'],
            'form.loai_nh' => ['required', 'string', 'max:2'],
            'form.ten_nhts' => ['required', 'string', 'max:255'],
        ], [
            'form.ma_nhts.required' => 'Mã nhóm tài sản không được rỗng.',
            'form.loai_nh.required' => 'Loại nhóm không được rỗng.',
            'form.ten_nhts.required' => 'Tên nhóm tài sản không được rỗng.',
        ]);

        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_nhts' => trim((string) $this->form['ma_nhts']),
            'pLoai_nh' => trim((string) $this->form['loai_nh']),
            'pTen_nhts' => trim((string) $this->form['ten_nhts']),
            'pKsd' => (bool) $this->form['ksd'],
            'pLUser' => $this->lUser(),
        ];

        try {
            $class = $this->isEditing ? AsFAUpdDMNHTS::class : AsFAInsDMNHTS::class;
            $res = $class::call($payload);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật nhóm tài sản {$payload['pMa_nhts']}."
                : "Đã thêm nhóm tài sản {$payload['pMa_nhts']}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maNhts, string $loaiNh): void
    {
        $this->deleteRow = ['ma_nhts' => $maNhts, 'loai_nh' => $loaiNh];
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
        if ('' === trim((string) ($this->deleteRow['ma_nhts'] ?? ''))) {
            return;
        }

        try {
            $res = AsFADelDMNHTS::call([
                'pMa_cty' => $this->companyId(),
                'pMa_nhts' => (string) $this->deleteRow['ma_nhts'],
                'pLoai_nh' => (string) $this->deleteRow['loai_nh'],
            ]);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Không thể xóa: nhóm tài sản đã sử dụng (pRet={$ret}).");
            }

            $this->statusMessage = "Đã xóa nhóm tài sản {$this->deleteRow['ma_nhts']}.";
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsFAGetDMNHTS::call([
                'pMa_cty' => $this->companyId(),
                'pMa_nhts' => '',
                'pStruct' => '0',
                'pLoai_nh' => $this->pLoai_nh,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục nhóm tài sản: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_nhts' => $item->ma_nhts ?? $item->MA_NHTS ?? '',
            'loai_nh' => $item->loai_nh ?? $item->LOAI_NH ?? '',
            'ten_nhts' => $item->ten_nhts ?? $item->TEN_NHTS ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
            'cdate' => $item->cdate ?? $item->CDATE ?? null,
            'cuser' => $item->cuser ?? $item->CUSER ?? '',
            'ldate' => $item->ldate ?? $item->LDATE ?? null,
            'luser' => $item->luser ?? $item->LUSER ?? '',
        ]);

        if ('' !== trim($this->search)) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_nhts), $s)
                || str_contains(mb_strtolower((string) $it->ten_nhts), $s))->values();
        }

        return view('catalog::fa.dict.fadmnhts', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maNhts, string $loaiNh): ?array
    {
        $rows = AsFAGetDMNHTS::call([
            'pMa_cty' => $this->companyId(),
            'pMa_nhts' => $maNhts,
            'pStruct' => '0',
            'pLoai_nh' => '',
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_nhts'] ?? $arr['MA_NHTS'] ?? '') === $maNhts
                && (string) ($arr['loai_nh'] ?? $arr['LOAI_NH'] ?? '') === $loaiNh) {
                return $arr;
            }
        }

        return null;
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
