<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Dict;

use Diepxuan\Simba\StoredProcedures\AsDoiMa;
use Diepxuan\Simba\StoredProcedures\AsSIDelDMPHI;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMPHI;
use Diepxuan\Simba\StoredProcedures\AsSIInsDMPHI;
use Diepxuan\Simba\StoredProcedures\AsSIUpdDMPHI;
use Diepxuan\Simba\StoredProcedures\ProcedureCaller;
use Diepxuan\Simba\SModel\SModel;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 478 + 541 — GL: Danh mục khoản mục phí (SiDmPhi), 2 menu:
 *   `17.90.04` → gl.dict.sidmphi179004
 *   `90.10.20` → gl.dict.sidmphi901020
 *
 * Ảnh SimbaERP (`sidmphi-khoan-muc-phi.webp`): lưới **7 cột** (Mã phí, Tên phí,
 * KSD, Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối) + **Mới/Sửa/Xoá/
 * Đổi mã/Thoát** + lọc "Tên chứa".
 *
 * SP (sysDAOInfo table `SIDMPHI`):
 *  - đọc **`asSIGetDMPHI`** (3 `@pMa_cty, @pMa_phi, @pStruct`) →
 *    `Select ... from SIDMPHI a where a.Ma_cty like @pMa_cty + '%' and
 *    a.Ma_phi like @pMa_phi + '%' and @pStruct = '0'` → **7 dòng cty 001**
 *    / 4 dòng cty 002
 *  - `asSIInsDMPHI` (6), `asSIUpdDMPHI` (6), `asSIDelDMPHI` (3)
 *  - đổi mã: `asDoiMa` (`code_name='MA_PHI'`, `table_name='SIDMPHI'`)
 */
class Sidmphi extends Component
{
    public string $pMa_phi = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = ['ma_phi' => '', 'ten_phi' => '', 'ksd' => false];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $renameForm = ['old_ma_phi' => '', 'new_ma_phi' => ''];

    public bool $showRenameForm = false;

    public ?string $deleteMaPhi = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = ['ma_phi' => '', 'ten_phi' => '', 'ksd' => false];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maPhi): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maPhi);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy khoản mục phí '.$maPhi.'.';

            return;
        }

        $this->form = [
            'ma_phi' => (string) ($row['ma_phi'] ?? ''),
            'ten_phi' => (string) ($row['ten_phi'] ?? ''),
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
            'form.ma_phi' => ['required', 'string', 'max:20'],
            'form.ten_phi' => ['required', 'string', 'max:255'],
            'form.ksd' => ['boolean'],
        ], [
            'form.ma_phi.required' => 'Mã phí không được rỗng.',
            'form.ten_phi.required' => 'Tên phí không được rỗng.',
        ]);

        $maPhi = trim((string) $this->form['ma_phi']);
        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_phi' => $maPhi,
            'pTen_phi' => trim((string) $this->form['ten_phi']),
            'pKsd' => (bool) $this->form['ksd'],
            'pLUser' => $this->lUser(),
        ];

        try {
            $procedure = $this->isEditing ? 'asSIUpdDMPHI' : 'asSIInsDMPHI';
            $this->callWriteProcedure($procedure, $payload);
            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật khoản mục phí {$maPhi}."
                : "Đã thêm khoản mục phí {$maPhi}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maPhi): void
    {
        $this->deleteMaPhi = $maPhi;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteMaPhi = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteMaPhi || '' === trim($this->deleteMaPhi)) {
            return;
        }

        try {
            $this->callWriteProcedure('asSIDelDMPHI', [
                'pMa_cty' => $this->companyId(),
                'pMa_phi' => $this->deleteMaPhi,
            ]);
            $this->statusMessage = "Đã xóa khoản mục phí {$this->deleteMaPhi}.";
            $this->deleteMaPhi = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function openRename(string $maPhi): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->renameForm = ['old_ma_phi' => $maPhi, 'new_ma_phi' => $maPhi];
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
            'renameForm.old_ma_phi' => ['required', 'string'],
            'renameForm.new_ma_phi' => ['required', 'string', 'max:20'],
        ]);

        $old = trim((string) $this->renameForm['old_ma_phi']);
        $new = trim((string) $this->renameForm['new_ma_phi']);
        if ($old === $new) {
            $this->showRenameForm = false;

            return;
        }

        try {
            AsDoiMa::call([
                'pMa_Cty' => $this->companyId(),
                'pCode_name' => 'MA_PHI',
                'pOldValue' => $old,
                'pNewValue' => $new,
                'pTable_name' => 'SIDMPHI',
            ]);
            $this->statusMessage = "Đã đổi mã phí {$old} thành {$new}.";
            $this->showRenameForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsSIGetDMPHI::call([
                'pMa_cty' => $this->companyId(),
                'pMa_phi' => $this->pMa_phi,
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục khoản mục phí: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_phi' => $item->ma_phi ?? '',
            'ten_phi' => $item->ten_phi ?? '',
            'ksd' => (bool) ($item->ksd ?? false),
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        return view('catalog::gl.dict.sidmphi', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maPhi): ?array
    {
        $rows = AsSIGetDMPHI::call([
            'pMa_cty' => $this->companyId(),
            'pMa_phi' => $maPhi,
            'pStruct' => '0',
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_phi'] ?? '') === $maPhi) {
                return $arr;
            }
        }

        return null;
    }

    /** @param array<string,mixed> $params */
    private function callWriteProcedure(string $procedure, array $params): void
    {
        $result = ProcedureCaller::call($procedure, $params, (new SModel())->getConnectionName());
        $ret = $result->first()->pRet ?? null;
        if (null !== $ret && 0 !== (int) $ret) {
            throw new \RuntimeException("{$procedure} trả pRet={$ret}.");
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
