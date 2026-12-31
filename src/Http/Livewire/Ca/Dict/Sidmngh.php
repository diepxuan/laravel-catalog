<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Ca\Dict;

use Diepxuan\Simba\StoredProcedures\AsDoiMa;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMNGH;
use Diepxuan\Simba\StoredProcedures\AsSIInsdmngh;
use Diepxuan\Simba\StoredProcedures\AsSIUpddmngh;
use Diepxuan\Simba\StoredProcedures\AssiDeldmngh;
use Diepxuan\Simba\StoredProcedures\ProcedureCaller;
use Diepxuan\Simba\SModel\SModel;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 479 + 539 — CA: Danh mục ngân hàng (SiDmNgh), menu 04.90.08.
 *
 * Route: `ca.dict.sidmngh`.
 *
 * Ảnh SimbaERP (`sidmngh-danh-muc-ngan-hang.webp`): lưới **7 cột** (Mã ngân
 * hàng, Tên ngân hàng, Ghi chú, Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa
 * cuối) + **Mới/Sửa/Xoá/Thoát** + lọc "Tên chứa".
 *
 * SP (sysDAOInfo table `SIDMNGH`):
 *  - đọc **`asSIGetDMNGH`** (3 `@pMa_cty, @pMa_ngh, @pStruct`) →
 *    `Select a.ma_cty, a.ma_ngh, a.ten_ngh, a.ghi_chu, a.ksd, a.ldate,
 *    a.cdate, a.luser, a.cuser from sidmngh a where a.Ma_cty like
 *    @pMa_cty + '%' and a.Ma_ngh like @pMa_ngh + '%' and @pStruct = '0'`
 *    → **47 dòng cty 001**
 *  - `asSIInsdmngh` (7: `pMa_cty,pMa_ngh,pTen_ngh,pGhi_chu,pKsd,pLUser,pRet`),
 *    `asSIUpddmngh` (7, chú ý key wrapper là **`pkSd`**), `assiDeldmngh` (3)
 *  - đổi mã: `asDoiMa` (`code_name='MA_NGH'`, `table_name='SIDMNGH'`; `sidmma`
 *    có ArDmKh, ardMkhngh, gldmtk, sidmngh...)
 */
class Sidmngh extends Component
{
    public string $pMa_ngh = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = ['ma_ngh' => '', 'ten_ngh' => '', 'ghi_chu' => '', 'ksd' => false];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $renameForm = ['old_ma_ngh' => '', 'new_ma_ngh' => ''];

    public bool $showRenameForm = false;

    public ?string $deleteMaNgh = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = ['ma_ngh' => '', 'ten_ngh' => '', 'ghi_chu' => '', 'ksd' => false];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maNgh): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maNgh);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy ngân hàng '.$maNgh.'.';

            return;
        }

        $this->form = [
            'ma_ngh' => (string) ($row['ma_ngh'] ?? ''),
            'ten_ngh' => (string) ($row['ten_ngh'] ?? ''),
            'ghi_chu' => (string) ($row['ghi_chu'] ?? ''),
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
            'form.ma_ngh' => ['required', 'string', 'max:20'],
            'form.ten_ngh' => ['required', 'string', 'max:255'],
            'form.ghi_chu' => ['nullable', 'string', 'max:255'],
            'form.ksd' => ['boolean'],
        ], [
            'form.ma_ngh.required' => 'Mã ngân hàng không được rỗng.',
            'form.ten_ngh.required' => 'Tên ngân hàng không được rỗng.',
        ]);

        $maNgh = trim((string) $this->form['ma_ngh']);
        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_ngh' => $maNgh,
            'pTen_ngh' => trim((string) $this->form['ten_ngh']),
            'pGhi_chu' => trim((string) $this->form['ghi_chu']),
            'pLUser' => $this->lUser(),
        ];

        try {
            if ($this->isEditing) {
                $payload['pkSd'] = (bool) $this->form['ksd']; // wrapper asSIUpddmngh dùng key pkSd
                $this->callWriteProcedure('asSIUpddmngh', $payload);
            } else {
                $payload['pKsd'] = (bool) $this->form['ksd'];
                $this->callWriteProcedure('asSIInsdmngh', $payload);
            }

            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật ngân hàng {$maNgh}."
                : "Đã thêm ngân hàng {$maNgh}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maNgh): void
    {
        $this->deleteMaNgh = $maNgh;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteMaNgh = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteMaNgh || '' === trim($this->deleteMaNgh)) {
            return;
        }

        try {
            $this->callWriteProcedure('assiDeldmngh', [
                'pMa_cty' => $this->companyId(),
                'pMa_ngh' => $this->deleteMaNgh,
            ]);
            $this->statusMessage = "Đã xóa ngân hàng {$this->deleteMaNgh}.";
            $this->deleteMaNgh = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function openRename(string $maNgh): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->renameForm = ['old_ma_ngh' => $maNgh, 'new_ma_ngh' => $maNgh];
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
            'renameForm.old_ma_ngh' => ['required', 'string'],
            'renameForm.new_ma_ngh' => ['required', 'string', 'max:20'],
        ]);

        $old = trim((string) $this->renameForm['old_ma_ngh']);
        $new = trim((string) $this->renameForm['new_ma_ngh']);
        if ($old === $new) {
            $this->showRenameForm = false;

            return;
        }

        try {
            AsDoiMa::call([
                'pMa_Cty' => $this->companyId(),
                'pCode_name' => 'MA_NGH',
                'pOldValue' => $old,
                'pNewValue' => $new,
                'pTable_name' => 'SIDMNGH',
            ]);
            $this->statusMessage = "Đã đổi mã ngân hàng {$old} thành {$new}.";
            $this->showRenameForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsSIGetDMNGH::call([
                'pMa_cty' => $this->companyId(),
                'pMa_ngh' => $this->pMa_ngh,
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục ngân hàng: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_ngh' => $item->ma_ngh ?? '',
            'ten_ngh' => $item->ten_ngh ?? '',
            'ghi_chu' => $item->ghi_chu ?? '',
            'ksd' => (bool) ($item->ksd ?? false),
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        return view('catalog::ca.dict.sidmngh', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maNgh): ?array
    {
        $rows = AsSIGetDMNGH::call([
            'pMa_cty' => $this->companyId(),
            'pMa_ngh' => $maNgh,
            'pStruct' => '0',
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_ngh'] ?? '') === $maNgh) {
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
