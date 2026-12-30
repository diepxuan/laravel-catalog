<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Dict;

use Diepxuan\Simba\StoredProcedures\AsDoiMa;
use Diepxuan\Simba\StoredProcedures\AsFADelDMBPSD;
use Diepxuan\Simba\StoredProcedures\AsFAGetDMBPSD;
use Diepxuan\Simba\StoredProcedures\AsFAInsDMBPSD;
use Diepxuan\Simba\StoredProcedures\AsFAUpdDMBPSD;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 129 + 571 — FA/IN: Danh mục bộ phận sử dụng `FaDmBpsd`
 * (menu 20.90.08 FA, 14.90.29 IN).
 *
 * Ảnh SimbaERP (`fadmpsd-bo-phan-su-dung.webp` + `...-moi.webp`): lưới **7 cột**
 * (Mã BPSD, Tên BPSD, KSD, Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối)
 * + **Mới · Sửa · Xoá · Đổi mã · In** — DLL `frmFADMBPSD : frmDMView` **KHÔNG
 * ẩn nút nào**.
 *
 * 🔑 SP (`sysDAOInfo` table `FADMBPSD`):
 *  - đọc **`asFAGetDMBPSD`** (3 `@pMa_cty, @pMa_bpsd, @pStruct`) →
 *    **cty 001 = 0 dòng; cty 002 = 3 dòng**
 *  - `asFAInsDMBPSD` (6: `pMa_cty, pMa_bpsd, pTen_bpsd, pKsd, pLUser, pRet`)
 *  - `asFAUpdDMBPSD` (6), `asFADelDMBPSD` (3: `pMa_cty, pMa_bpsd, pRet`)
 *  - đổi mã: `asDoiMa` (`code_name='MA_BPSD'`, `table_name='FADMBPSD'`);
 *    `sidmma` MA_BPSD có `fadmbpsd.ma_bpsd`, `codmcptt.ma_bpsd`, `cokhcptt.ma_bpsd`
 */
class Fadmbpsd extends Component
{
    public string $search = '';

    public string $pMa_bpsd = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = ['ma_bpsd' => '', 'ten_bpsd' => '', 'ksd' => false];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $renameForm = ['old_ma_bpsd' => '', 'new_ma_bpsd' => ''];

    public bool $showRenameForm = false;

    public ?string $deleteMaBpsd = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = ['ma_bpsd' => '', 'ten_bpsd' => '', 'ksd' => false];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maBpsd): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maBpsd);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy bộ phận sử dụng '.$maBpsd.'.';

            return;
        }

        $this->form = [
            'ma_bpsd' => (string) ($row['ma_bpsd'] ?? ''),
            'ten_bpsd' => (string) ($row['ten_bpsd'] ?? ''),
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
            'form.ma_bpsd' => ['required', 'string', 'max:20'],
            'form.ten_bpsd' => ['required', 'string', 'max:255'],
        ], [
            'form.ma_bpsd.required' => 'Mã bộ phận không được rỗng.',
            'form.ten_bpsd.required' => 'Tên bộ phận không được rỗng.',
        ]);

        $maBpsd = trim((string) $this->form['ma_bpsd']);
        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_bpsd' => $maBpsd,
            'pTen_bpsd' => trim((string) $this->form['ten_bpsd']),
            'pKsd' => (bool) $this->form['ksd'],
            'pLUser' => $this->lUser(),
        ];

        try {
            $class = $this->isEditing ? AsFAUpdDMBPSD::class : AsFAInsDMBPSD::class;
            $res = $class::call($payload);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật bộ phận sử dụng {$maBpsd}."
                : "Đã thêm bộ phận sử dụng {$maBpsd}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maBpsd): void
    {
        $this->deleteMaBpsd = $maBpsd;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteMaBpsd = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteMaBpsd || '' === trim($this->deleteMaBpsd)) {
            return;
        }

        try {
            $res = AsFADelDMBPSD::call([
                'pMa_cty' => $this->companyId(),
                'pMa_bpsd' => $this->deleteMaBpsd,
            ]);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Không thể xóa: bộ phận đã sử dụng (pRet={$ret}).");
            }

            $this->statusMessage = "Đã xóa bộ phận sử dụng {$this->deleteMaBpsd}.";
            $this->deleteMaBpsd = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function openRename(string $maBpsd): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->renameForm = ['old_ma_bpsd' => $maBpsd, 'new_ma_bpsd' => $maBpsd];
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
            'renameForm.old_ma_bpsd' => ['required', 'string'],
            'renameForm.new_ma_bpsd' => ['required', 'string', 'max:20'],
        ]);

        $old = trim((string) $this->renameForm['old_ma_bpsd']);
        $new = trim((string) $this->renameForm['new_ma_bpsd']);
        if ($old === $new) {
            $this->showRenameForm = false;

            return;
        }

        try {
            AsDoiMa::call([
                'pMa_Cty' => $this->companyId(),
                'pCode_name' => 'MA_BPSD',
                'pOldValue' => $old,
                'pNewValue' => $new,
                'pTable_name' => 'FADMBPSD',
            ]);
            $this->statusMessage = "Đã đổi mã bộ phận {$old} thành {$new}.";
            $this->showRenameForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsFAGetDMBPSD::call([
                'pMa_cty' => $this->companyId(),
                'pMa_bpsd' => $this->pMa_bpsd,
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục bộ phận sử dụng: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_bpsd' => $item->ma_bpsd ?? $item->MA_BPSD ?? '',
            'ten_bpsd' => $item->ten_bpsd ?? $item->TEN_BPSD ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
            'cdate' => $item->cdate ?? $item->CDATE ?? null,
            'cuser' => $item->cuser ?? $item->CUSER ?? '',
            'ldate' => $item->ldate ?? $item->LDATE ?? null,
            'luser' => $item->luser ?? $item->LUSER ?? '',
        ]);

        $needle = '' !== trim($this->pMa_bpsd) ? $this->pMa_bpsd : $this->search;
        if ('' !== trim($needle)) {
            $s = mb_strtolower($needle);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_bpsd), $s)
                || str_contains(mb_strtolower((string) $it->ten_bpsd), $s))->values();
        }

        return view('catalog::fa.dict.fadmbpsd', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maBpsd): ?array
    {
        $rows = AsFAGetDMBPSD::call([
            'pMa_cty' => $this->companyId(),
            'pMa_bpsd' => $maBpsd,
            'pStruct' => '0',
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_bpsd'] ?? $arr['MA_BPSD'] ?? '') === $maBpsd) {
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
