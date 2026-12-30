<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Dict;

use Diepxuan\Simba\StoredProcedures\AsDoiMa;
use Diepxuan\Simba\StoredProcedures\AsFaDelDMLDTG;
use Diepxuan\Simba\StoredProcedures\AsFaGetDMLDTG;
use Diepxuan\Simba\StoredProcedures\AsFaInsDMLDTG;
use Diepxuan\Simba\StoredProcedures\AsFaUpdDMLDTG;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 242 + 577 — FA: Lý do tăng giảm tài sản `FaDmLdtg` (menu 20.90.05).
 *
 * 🔑 DLL `FADMLDTS.dll/AsiaErp.UserInterface/frmFADMLDTS.cs`:
 * `frmFADMLDTS : frmDMView` — **KHÔNG ẩn nút nào** (cmdChgCode/cmdAdd/cmdEdit/
 * cmdDel/cmdSearch/cmdPrint đều visible) → **Mới · Sửa · Xoá · Đổi mã · In**.
 * `frmFADMLDTGEdit` bind `ma_ldtg, ten_ldtg, tg` (SelectedValue), `ksd` (checked).
 * `DisableFields()`: `ma_ldtg` **ReadOnly** khi Sửa (chỉ sửa `ten_ldtg/tg/ksd`);
 * `ValidData()` bắt buộc `ma_ldtg` + `ten_ldtg` khác rỗng.
 * Portal trước (task 242): read-only 5 cột.
 *
 * 🔑 SP (`sysDAOInfo` table `FADMLDTG`):
 *  - đọc **`asFAGetDMLDTG`** (3 `@pMa_cty, @pMa_ldtg, @pStruct`) →
 *    **cty 001 = 0 dòng / cty 002 = 7 dòng**
 *  - `asFAInsDMLDTG` (7: `pMa_cty, pMa_ldtg, pTg, pTen_ldtg, pKsd, pLUser, pRet`)
 *  - `asFAUpdDMLDTG` (7), `asFADelDMLDTG` (3: `pMa_cty, pMa_ldtg, pRet`)
 *  - đổi mã: `asDoiMa` (`code_name='MA_LDTG'`, `table_name='FADMLDTG'`); `sidmma`
 *    MA_LDTG có `fadmldtg.ma_ldtg`, `fadmts.ma_giam_ts`, `fadmts.ma_tg_ts`,
 *    `fadmts1.ma_ldtg`
 *  - **`tg` = T (tăng) / G (giảm)** — dữ liệu thật: GDG/GNB/GTL = G; NCTS/SCL/
 *    TMM/TXD = T
 */
class Fadmldts extends Component
{
    public string $search = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = ['ma_ldtg' => '', 'tg' => 'T', 'ten_ldtg' => '', 'ksd' => false];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $renameForm = ['old_ma_ldtg' => '', 'new_ma_ldtg' => ''];

    public bool $showRenameForm = false;

    public ?string $deleteMaLdtg = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = ['ma_ldtg' => '', 'tg' => 'T', 'ten_ldtg' => '', 'ksd' => false];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maLdtg): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maLdtg);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy lý do '.$maLdtg.'.';

            return;
        }

        $this->form = [
            'ma_ldtg' => (string) ($row['ma_ldtg'] ?? ''),
            'tg' => (string) ($row['tg'] ?? 'T'),
            'ten_ldtg' => (string) ($row['ten_ldtg'] ?? ''),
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
            'form.ma_ldtg' => ['required', 'string', 'max:20'],
            'form.tg' => ['required', 'string', 'max:1'],
            'form.ten_ldtg' => ['required', 'string', 'max:255'],
        ], [
            'form.ma_ldtg.required' => 'Mã lý do không được rỗng.',
            'form.tg.required' => 'Loại tăng/giảm không được rỗng.',
            'form.ten_ldtg.required' => 'Tên lý do không được rỗng.',
        ]);

        $maLdtg = trim((string) $this->form['ma_ldtg']);
        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_ldtg' => $maLdtg,
            'pTg' => trim((string) $this->form['tg']),
            'pTen_ldtg' => trim((string) $this->form['ten_ldtg']),
            'pKsd' => (bool) $this->form['ksd'],
            'pLUser' => $this->lUser(),
        ];

        try {
            $class = $this->isEditing ? AsFaUpdDMLDTG::class : AsFaInsDMLDTG::class;
            $res = $class::call($payload);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật lý do {$maLdtg}."
                : "Đã thêm lý do {$maLdtg}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maLdtg): void
    {
        $this->deleteMaLdtg = $maLdtg;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteMaLdtg = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteMaLdtg || '' === trim($this->deleteMaLdtg)) {
            return;
        }

        try {
            $res = AsFaDelDMLDTG::call([
                'pMa_cty' => $this->companyId(),
                'pMa_ldtg' => $this->deleteMaLdtg,
            ]);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Không thể xóa: lý do đã sử dụng (pRet={$ret}).");
            }

            $this->statusMessage = "Đã xóa lý do {$this->deleteMaLdtg}.";
            $this->deleteMaLdtg = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function openRename(string $maLdtg): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->renameForm = ['old_ma_ldtg' => $maLdtg, 'new_ma_ldtg' => $maLdtg];
        $this->showRenameForm = true;
    }

    public function cancelRename(): void
    {
        $this->showRenameForm = false;
        $this->errorMessage = null;
    }

    public function renameItem(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;

        $this->validate([
            'renameForm.old_ma_ldtg' => ['required', 'string'],
            'renameForm.new_ma_ldtg' => ['required', 'string', 'max:20'],
        ]);

        $old = trim((string) $this->renameForm['old_ma_ldtg']);
        $new = trim((string) $this->renameForm['new_ma_ldtg']);
        if ($old === $new) {
            $this->showRenameForm = false;

            return;
        }

        try {
            AsDoiMa::call([
                'pMa_Cty' => $this->companyId(),
                'pCode_name' => 'MA_LDTG',
                'pOldValue' => $old,
                'pNewValue' => $new,
                'pTable_name' => 'FADMLDTG',
            ]);
            $this->statusMessage = "Đã đổi mã lý do {$old} thành {$new}.";
            $this->showRenameForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsFaGetDMLDTG::call([
                'pMa_cty' => $this->companyId(),
                'pMa_ldtg' => '',
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được lý do tăng giảm: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_ldtg' => $item->ma_ldtg ?? $item->MA_LDTG ?? '',
            'tg' => $item->tg ?? $item->TG ?? '',
            'ten_ldtg' => $item->ten_ldtg ?? $item->TEN_LDTG ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
            'cdate' => $item->cdate ?? $item->CDATE ?? null,
            'cuser' => $item->cuser ?? $item->CUSER ?? '',
            'ldate' => $item->ldate ?? $item->LDATE ?? null,
            'luser' => $item->luser ?? $item->LUSER ?? '',
        ]);

        if ('' !== trim($this->search)) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_ldtg), $s)
                || str_contains(mb_strtolower((string) $it->ten_ldtg), $s))->values();
        }

        return view('catalog::fa.dict.fadmldts', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maLdtg): ?array
    {
        $rows = AsFaGetDMLDTG::call([
            'pMa_cty' => $this->companyId(),
            'pMa_ldtg' => $maLdtg,
            'pStruct' => '0',
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_ldtg'] ?? $arr['MA_LDTG'] ?? '') === $maLdtg) {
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
