<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Dict;

use Diepxuan\Simba\StoredProcedures\AsDoiMa;
use Diepxuan\Simba\StoredProcedures\AsSIDelDMNHHD;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMNHHD;
use Diepxuan\Simba\StoredProcedures\AsSIInsDMNHHD;
use Diepxuan\Simba\StoredProcedures\AsSIUpdDMNHHD;
use Diepxuan\Simba\StoredProcedures\ProcedureCaller;
use Diepxuan\Simba\SModel\SModel;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 084 + 540 — SI: Danh mục nhóm hợp đồng `SiDmNhHd`.
 *
 * Menu SO 06.90.31 / PO 10.90.07 / IN 14.90.25.
 *
 * Ảnh SimbaERP (`sidmnhhd-nhom-hop-dong.webp`): lưới **7 cột** (Mã nhóm HĐ,
 * Tên nhóm HĐ, KSD, Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối) +
 * **Mới/Sửa/Xoá/Đổi mã/Thoát** + lọc "Tên chứa".
 *
 * SP (sysDAOInfo table `SIDMNHHD`):
 *  - đọc **`asSIGetDMNHHD`** (3 `@pMa_cty, @pMa_nhhd, @pStruct`) →
 *    `Select a.ma_cty, a.ma_nhhd, a.ten_nhhd, a.ksd, a.cdate, a.cuser, a.ldate,
 *    a.luser from SIDMNHHD a where a.Ma_cty = @pMa_cty AND a.ma_nhhd LIKE
 *    @pMa_nhhd +'%' AND @pStruct='0'` → **0 dòng cty 001** / **4 dòng cty 002**
 *  - `asSIInsDMNHHD` (6), `asSIUpdDMNHHD` (6), `asSIDelDMNHHD` (3)
 *  - đổi mã: `asDoiMa` (`code_name='MA_NHHD'`, `table_name='SIDMNHHD'`)
 */
class Sidmnhhd extends Component
{
    public string $search = '';

    public string $pMa_nhhd = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = ['ma_nhhd' => '', 'ten_nhhd' => '', 'ksd' => false];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $renameForm = ['old_ma_nhhd' => '', 'new_ma_nhhd' => ''];

    public bool $showRenameForm = false;

    public ?string $deleteMaNhhd = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = ['ma_nhhd' => '', 'ten_nhhd' => '', 'ksd' => false];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maNhhd): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maNhhd);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy nhóm hợp đồng '.$maNhhd.'.';

            return;
        }

        $this->form = [
            'ma_nhhd' => (string) ($row['ma_nhhd'] ?? ''),
            'ten_nhhd' => (string) ($row['ten_nhhd'] ?? ''),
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
            'form.ma_nhhd' => ['required', 'string', 'max:20'],
            'form.ten_nhhd' => ['required', 'string', 'max:255'],
            'form.ksd' => ['boolean'],
        ], [
            'form.ma_nhhd.required' => 'Mã nhóm hợp đồng không được rỗng.',
            'form.ten_nhhd.required' => 'Tên nhóm hợp đồng không được rỗng.',
        ]);

        $maNhhd = trim((string) $this->form['ma_nhhd']);
        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_nhhd' => $maNhhd,
            'pTen_nhhd' => trim((string) $this->form['ten_nhhd']),
            'pKsd' => (bool) $this->form['ksd'],
            'pLUser' => $this->lUser(),
        ];

        try {
            $procedure = $this->isEditing ? 'asSIUpdDMNHHD' : 'asSIInsDMNHHD';
            $this->callWriteProcedure($procedure, $payload);
            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật nhóm hợp đồng {$maNhhd}."
                : "Đã thêm nhóm hợp đồng {$maNhhd}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maNhhd): void
    {
        $this->deleteMaNhhd = $maNhhd;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteMaNhhd = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteMaNhhd || '' === trim($this->deleteMaNhhd)) {
            return;
        }

        try {
            $this->callWriteProcedure('asSIDelDMNHHD', [
                'pMa_cty' => $this->companyId(),
                'pMa_nhhd' => $this->deleteMaNhhd,
            ]);
            $this->statusMessage = "Đã xóa nhóm hợp đồng {$this->deleteMaNhhd}.";
            $this->deleteMaNhhd = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function openRename(string $maNhhd): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->renameForm = ['old_ma_nhhd' => $maNhhd, 'new_ma_nhhd' => $maNhhd];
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
            'renameForm.old_ma_nhhd' => ['required', 'string'],
            'renameForm.new_ma_nhhd' => ['required', 'string', 'max:20'],
        ]);

        $old = trim((string) $this->renameForm['old_ma_nhhd']);
        $new = trim((string) $this->renameForm['new_ma_nhhd']);
        if ($old === $new) {
            $this->showRenameForm = false;

            return;
        }

        try {
            AsDoiMa::call([
                'pMa_Cty' => $this->companyId(),
                'pCode_name' => 'MA_NHHD',
                'pOldValue' => $old,
                'pNewValue' => $new,
                'pTable_name' => 'SIDMNHHD',
            ]);
            $this->statusMessage = "Đã đổi mã nhóm hợp đồng {$old} thành {$new}.";
            $this->showRenameForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsSIGetDMNHHD::call([
                'pMa_cty' => $this->companyId(),
                'pMa_nhhd' => '',
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được nhóm hợp đồng: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_nhhd' => $item->ma_nhhd ?? $item->MA_NHHD ?? '',
            'ten_nhhd' => $item->ten_nhhd ?? $item->TEN_NHHD ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        $needle = '' !== $this->pMa_nhhd ? $this->pMa_nhhd : $this->search;
        if ('' !== $needle) {
            $s = mb_strtolower($needle);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_nhhd), $s)
                || str_contains(mb_strtolower((string) $it->ten_nhhd), $s))->values();
        }

        return view('catalog::so.dict.sidmnhhd', [
            'items' => $items,
            'total' => $items->count(),
            'moduleTitle' => $this->moduleTitle(),
        ])->layout('catalog::layouts.app');
    }

    protected function moduleTitle(): string
    {
        return 'Nhóm hợp đồng - Bán hàng';
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maNhhd): ?array
    {
        $rows = AsSIGetDMNHHD::call([
            'pMa_cty' => $this->companyId(),
            'pMa_nhhd' => $maNhhd,
            'pStruct' => '0',
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_nhhd'] ?? $arr['MA_NHHD'] ?? '') === $maNhhd) {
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
