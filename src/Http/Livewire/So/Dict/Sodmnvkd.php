<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Dict;

use Diepxuan\Simba\StoredProcedures\AsDoiMa;
use Diepxuan\Simba\StoredProcedures\AsSODelDMNVKD;
use Diepxuan\Simba\StoredProcedures\AsSOGetDMNVKD;
use Diepxuan\Simba\StoredProcedures\AsSOInsDMNVKD;
use Diepxuan\Simba\StoredProcedures\AsSOUpdDMNVKD;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 210 + 555 — SO: Danh mục nhân viên kinh doanh `SoDmNvkd` (menu 06.90.38).
 *
 * Ảnh SimbaERP (`sodmnvkd-nhan-vien-kinh-doanh.webp` + `...-moi.webp`): lưới
 * **7 cột** (Mã NVKD, Tên NVKD, KSD, Ngày tạo, Người tạo, Ngày sửa cuối,
 * Người sửa cuối) + **Mới/Sửa/Xoá/Đổi mã/In** + lọc "Tên chứa"; **11 dòng**
 * (01593TM, 03166CN, 03166TM, 05605CN, 05605TM, DIEMNV, HAINV, HUYENNV,
 * MINHNV, TUANNV, TUNV).
 *
 * SP (sysDAOInfo table `SODMNVKD`):
 *  - đọc **`asSOGetDMNVKD`** (3 `@pMa_cty, @pMa_nvkd, @pStruct`) →
 *    `Select a.ma_cty, a.ma_nvkd, a.ten_nvkd, a.ksd, a.cdate, a.cuser, a.ldate,
 *     a.luser from SODMNVKD ...` → **11 dòng cty 001**
 *  - `asSOInsDMNVKD` (6), `asSOUpdDMNVKD` (6), `asSODelDMNVKD` (3)
 *  - đổi mã: `asDoiMa` (`code_name='MA_NVKD'`, `table_name='SODMNVKD'`);
 *    `sidmma` MA_NVKD có `GlCt.ma_nvkd`, `inct.ma_nvkd`, `soct.ma_nvkd`
 */
class Sodmnvkd extends Component
{
    public string $search = '';

    public string $pMa_nvkd = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = ['ma_nvkd' => '', 'ten_nvkd' => '', 'ksd' => false];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $renameForm = ['old_ma_nvkd' => '', 'new_ma_nvkd' => ''];

    public bool $showRenameForm = false;

    public ?string $deleteMaNvkd = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = ['ma_nvkd' => '', 'ten_nvkd' => '', 'ksd' => false];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maNvkd): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maNvkd);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy nhân viên kinh doanh '.$maNvkd.'.';

            return;
        }

        $this->form = [
            'ma_nvkd' => (string) ($row['ma_nvkd'] ?? ''),
            'ten_nvkd' => (string) ($row['ten_nvkd'] ?? ''),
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
            'form.ma_nvkd' => ['required', 'string', 'max:20'],
            'form.ten_nvkd' => ['required', 'string', 'max:255'],
        ], [
            'form.ma_nvkd.required' => 'Mã nhân viên KD không được rỗng.',
            'form.ten_nvkd.required' => 'Tên nhân viên KD không được rỗng.',
        ]);

        $maNvkd = trim((string) $this->form['ma_nvkd']);
        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_nvkd' => $maNvkd,
            'pTen_nvkd' => trim((string) $this->form['ten_nvkd']),
            'pKsd' => (bool) $this->form['ksd'],
            'pLUser' => $this->lUser(),
        ];

        try {
            $class = $this->isEditing ? AsSOUpdDMNVKD::class : AsSOInsDMNVKD::class;
            $res = $class::call($payload);
            $ret = $res->first()->pRet ?? null;
            if (null !== $ret && 0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật nhân viên KD {$maNvkd}."
                : "Đã thêm nhân viên KD {$maNvkd}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maNvkd): void
    {
        $this->deleteMaNvkd = $maNvkd;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteMaNvkd = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteMaNvkd || '' === trim($this->deleteMaNvkd)) {
            return;
        }

        try {
            $res = AsSODelDMNVKD::call([
                'pMa_cty' => $this->companyId(),
                'pMa_nvkd' => $this->deleteMaNvkd,
            ]);
            $ret = $res->first()->pRet ?? null;
            if (null !== $ret && 0 !== (int) $ret) {
                throw new \RuntimeException("Không thể xóa: nhân viên đã có giao dịch (pRet={$ret}).");
            }

            $this->statusMessage = "Đã xóa nhân viên KD {$this->deleteMaNvkd}.";
            $this->deleteMaNvkd = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function openRename(string $maNvkd): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->renameForm = ['old_ma_nvkd' => $maNvkd, 'new_ma_nvkd' => $maNvkd];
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
            'renameForm.old_ma_nvkd' => ['required', 'string'],
            'renameForm.new_ma_nvkd' => ['required', 'string', 'max:20'],
        ]);

        $old = trim((string) $this->renameForm['old_ma_nvkd']);
        $new = trim((string) $this->renameForm['new_ma_nvkd']);
        if ($old === $new) {
            $this->showRenameForm = false;

            return;
        }

        try {
            AsDoiMa::call([
                'pMa_Cty' => $this->companyId(),
                'pCode_name' => 'MA_NVKD',
                'pOldValue' => $old,
                'pNewValue' => $new,
                'pTable_name' => 'SODMNVKD',
            ]);
            $this->statusMessage = "Đã đổi mã nhân viên KD {$old} thành {$new}.";
            $this->showRenameForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        return view('catalog::so.dict.sodmnvkd', [
            'items' => $this->getItems(),
        ])->layout('catalog::layouts.app');
    }

    protected function getItems()
    {
        try {
            $rows = AsSOGetDMNVKD::call([
                'pMa_cty' => $this->companyId(),
                'pMa_nvkd' => $this->pMa_nvkd,
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục nhân viên KD: '.$e->getMessage();
        }

        $rows = collect($rows)->map(static fn ($item) => (object) [
            'ma_nvkd' => $item->ma_nvkd ?? $item->MA_NVKD ?? '',
            'ten_nvkd' => $item->ten_nvkd ?? $item->TEN_NVKD ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
            'cdate' => $item->cdate ?? $item->CDATE ?? null,
            'cuser' => $item->cuser ?? $item->CUSER ?? '',
            'ldate' => $item->ldate ?? $item->LDATE ?? null,
            'luser' => $item->luser ?? $item->LUSER ?? '',
        ]);

        $needle = '' !== $this->pMa_nvkd ? $this->pMa_nvkd : $this->search;
        if ('' !== $needle) {
            $s = mb_strtolower($needle);
            return $rows->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_nvkd), $s) || str_contains(mb_strtolower((string) $it->ten_nvkd), $s))->values();
        }

        return $rows;
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maNvkd): ?array
    {
        $rows = AsSOGetDMNVKD::call([
            'pMa_cty' => $this->companyId(),
            'pMa_nvkd' => $maNvkd,
            'pStruct' => '0',
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_nvkd'] ?? $arr['MA_NVKD'] ?? '') === $maNvkd) {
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
