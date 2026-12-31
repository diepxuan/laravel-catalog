<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Ca\Dict;

use Diepxuan\Simba\StoredProcedures\AsDoiMa;
use Diepxuan\Simba\StoredProcedures\AsSIDelDMNT;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMNT;
use Diepxuan\Simba\StoredProcedures\AsSIInsDMNT;
use Diepxuan\Simba\StoredProcedures\AsSIUpdDMNT;
use Diepxuan\Simba\StoredProcedures\ProcedureCaller;
use Diepxuan\Simba\SModel\SModel;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 479 + 537 — CA: Danh mục ngoại tệ (SiDmNt), menu 90.10.26.
 *
 * Route: `ca.dict.sidmnt`.
 *
 * Ảnh SimbaERP (`sidmnt-danh-muc-ngoai-te.webp`): lưới **8 cột**
 * (Mã ntệ, Tên ngoại tệ, KSD, Ngày tạo, Người tạo, Ngày sửa cuối,
 * Người sửa cuối, ma_cty) + **Mới/Sửa/Xoá/In/Thoát** + lọc "Tên chứa".
 *
 * SP (sysDAOInfo table `SIDMNT`):
 *  - đọc **`asSIGetDMNT`** (3 `@pMa_cty, @pMa_nt, @pStruct`) →
 *    `Select a.ma_cty, a.ma_nt, a.ten_nt, a.ksd, a.cdate, a.cuser, a.ldate,
 *    a.luser from SIDMNT a where a.Ma_cty like @pMa_cty + '%' and
 *    a.Ma_nt like @pMa_nt + '%' and @pStruct = '0'` → **7 dòng cty 001**
 *  - `asSIInsDMNT` (6), `asSIUpdDMNT` (6), `asSIDelDMNT` (3)
 *  - đổi mã: `asDoiMa` (`code_name='MA_NT'`, `table_name='SIDMNT'`)
 */
class Sidmnt extends Component
{
    public string $pMa_nt = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = ['ma_nt' => '', 'ten_nt' => '', 'ksd' => false];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $renameForm = ['old_ma_nt' => '', 'new_ma_nt' => ''];

    public bool $showRenameForm = false;

    public ?string $deleteMaNt = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = ['ma_nt' => '', 'ten_nt' => '', 'ksd' => false];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maNt): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maNt);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy ngoại tệ '.$maNt.'.';

            return;
        }

        $this->form = [
            'ma_nt' => (string) ($row['ma_nt'] ?? ''),
            'ten_nt' => (string) ($row['ten_nt'] ?? ''),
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
            'form.ma_nt' => ['required', 'string', 'max:20'],
            'form.ten_nt' => ['required', 'string', 'max:50'],
            'form.ksd' => ['boolean'],
        ], [
            'form.ma_nt.required' => 'Mã ngoại tệ không được rỗng.',
            'form.ten_nt.required' => 'Tên ngoại tệ không được rỗng.',
        ]);

        $maNt = trim((string) $this->form['ma_nt']);
        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_nt' => $maNt,
            'pTen_nt' => trim((string) $this->form['ten_nt']),
            'pKsd' => (bool) $this->form['ksd'],
            'pLUser' => $this->lUser(),
        ];

        try {
            $procedure = $this->isEditing ? 'asSIUpdDMNT' : 'asSIInsDMNT';
            $this->callWriteProcedure($procedure, $payload);
            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật ngoại tệ {$maNt}."
                : "Đã thêm ngoại tệ {$maNt}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maNt): void
    {
        $this->deleteMaNt = $maNt;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteMaNt = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteMaNt || '' === trim($this->deleteMaNt)) {
            return;
        }

        try {
            $this->callWriteProcedure('asSIDelDMNT', [
                'pMa_cty' => $this->companyId(),
                'pMa_nt' => $this->deleteMaNt,
            ]);
            $this->statusMessage = "Đã xóa ngoại tệ {$this->deleteMaNt}.";
            $this->deleteMaNt = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function openRename(string $maNt): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->renameForm = ['old_ma_nt' => $maNt, 'new_ma_nt' => $maNt];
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
            'renameForm.old_ma_nt' => ['required', 'string'],
            'renameForm.new_ma_nt' => ['required', 'string', 'max:20'],
        ]);

        $old = trim((string) $this->renameForm['old_ma_nt']);
        $new = trim((string) $this->renameForm['new_ma_nt']);
        if ($old === $new) {
            $this->showRenameForm = false;

            return;
        }

        try {
            AsDoiMa::call([
                'pMa_Cty' => $this->companyId(),
                'pCode_name' => 'MA_NT',
                'pOldValue' => $old,
                'pNewValue' => $new,
                'pTable_name' => 'SIDMNT',
            ]);
            $this->statusMessage = "Đã đổi mã ngoại tệ {$old} thành {$new}.";
            $this->showRenameForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsSIGetDMNT::call([
                'pMa_cty' => $this->companyId(),
                'pMa_nt' => $this->pMa_nt,
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục ngoại tệ: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_cty' => $item->ma_cty ?? '',
            'ma_nt' => $item->ma_nt ?? '',
            'ten_nt' => $item->ten_nt ?? '',
            'ksd' => (bool) ($item->ksd ?? false),
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        return view('catalog::ca.dict.sidmnt', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maNt): ?array
    {
        $rows = AsSIGetDMNT::call([
            'pMa_cty' => $this->companyId(),
            'pMa_nt' => $maNt,
            'pStruct' => '0',
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_nt'] ?? '') === $maNt) {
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
