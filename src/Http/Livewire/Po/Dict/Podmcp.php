<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Dict;

use Diepxuan\Simba\StoredProcedures\AsDoiMa;
use Diepxuan\Simba\StoredProcedures\AsPODelDMCP;
use Diepxuan\Simba\StoredProcedures\AsPOGetDMCP;
use Diepxuan\Simba\StoredProcedures\AsPOInsDMCP;
use Diepxuan\Simba\StoredProcedures\AsPOUpdDMCP;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 063 + 573 — PO: Danh mục chi phí mua hàng `PoDmCp` (menu 10.90.14).
 *
 * Trước (task 063): read-only 5 cột, có pagination, **không CRUD**.
 * Ảnh SimbaERP (`po/masters/...` — DLL `PODMCP`): lưới **Mã CP, Tên CP,
 * Phân bổ, KSD** + **Mới · Sửa · Xoá · Đổi mã** — DLL `frmPODMCP : frmDMView`
 * **ẩn `cmdPrint`** (KHÔNG In) nhưng mở Mới/Sửa/Xoá/Đổi mã.
 * `frmPODMCPEdit` bind `Ma_cp, Ten_cp, Ksd, tt_pb`.
 *
 * 🔑 SP (`sysDAOInfo` table `PODMCP`):
 *  - đọc **`asPOGetDMCP`** (3 `@pMa_cty, @pMa_cp, @pStruct`) → **cty 001 = 3 dòng;
 *    cty 002 = 2 dòng**
 *  - `asPOInsDMCP` (7: `pMa_cty, pMa_cp, pTen_cp, pTt_pb, pKsd, pLUser, pRet`)
 *  - `asPOUpdDMCP` (7), `asPODelDMCP` (3: `pMa_cty, pMa_cp, pRet`)
 *  - đổi mã: `asDoiMa` (`code_name='MA_CP'`, `table_name='PODMCP'`); `sidmma`
 *    MA_CP có `pocp2/3/4/8.ma_cp`, `podmcp.ma_cp`
 *  - khoá **`(ma_cty, ma_cp)`**
 */
class Podmcp extends Component
{
    public string $search = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = ['ma_cp' => '', 'ten_cp' => '', 'tt_pb' => '', 'ksd' => false];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $renameForm = ['old_ma_cp' => '', 'new_ma_cp' => ''];

    public bool $showRenameForm = false;

    public ?string $deleteMaCp = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = ['ma_cp' => '', 'ten_cp' => '', 'tt_pb' => '', 'ksd' => false];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maCp): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maCp);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy chi phí '.$maCp.'.';

            return;
        }

        $this->form = [
            'ma_cp' => (string) ($row['ma_cp'] ?? ''),
            'ten_cp' => (string) ($row['ten_cp'] ?? ''),
            'tt_pb' => (string) ($row['tt_pb'] ?? ''),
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
            'form.ma_cp' => ['required', 'string', 'max:50'],
            'form.ten_cp' => ['required', 'string', 'max:255'],
        ], [
            'form.ma_cp.required' => 'Mã chi phí không được rỗng.',
            'form.ten_cp.required' => 'Tên chi phí không được rỗng.',
        ]);

        $maCp = trim((string) $this->form['ma_cp']);
        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_cp' => $maCp,
            'pTen_cp' => trim((string) $this->form['ten_cp']),
            'pTt_pb' => trim((string) $this->form['tt_pb']),
            'pKsd' => (bool) $this->form['ksd'],
            'pLUser' => $this->lUser(),
        ];

        try {
            $class = $this->isEditing ? AsPOUpdDMCP::class : AsPOInsDMCP::class;
            $res = $class::call($payload);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật chi phí mua hàng {$maCp}."
                : "Đã thêm chi phí mua hàng {$maCp}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maCp): void
    {
        $this->deleteMaCp = $maCp;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteMaCp = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteMaCp || '' === trim($this->deleteMaCp)) {
            return;
        }

        try {
            $res = AsPODelDMCP::call([
                'pMa_cty' => $this->companyId(),
                'pMa_cp' => $this->deleteMaCp,
            ]);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Không thể xóa: chi phí đã sử dụng (pRet={$ret}).");
            }

            $this->statusMessage = "Đã xóa chi phí mua hàng {$this->deleteMaCp}.";
            $this->deleteMaCp = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function openRename(string $maCp): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->renameForm = ['old_ma_cp' => $maCp, 'new_ma_cp' => $maCp];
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
            'renameForm.old_ma_cp' => ['required', 'string'],
            'renameForm.new_ma_cp' => ['required', 'string', 'max:50'],
        ]);

        $old = trim((string) $this->renameForm['old_ma_cp']);
        $new = trim((string) $this->renameForm['new_ma_cp']);
        if ($old === $new) {
            $this->showRenameForm = false;

            return;
        }

        try {
            AsDoiMa::call([
                'pMa_Cty' => $this->companyId(),
                'pCode_name' => 'MA_CP',
                'pOldValue' => $old,
                'pNewValue' => $new,
                'pTable_name' => 'PODMCP',
            ]);
            $this->statusMessage = "Đã đổi mã chi phí {$old} thành {$new}.";
            $this->showRenameForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsPOGetDMCP::call([
                'pMa_cty' => $this->companyId(),
                'pMa_cp' => '' !== trim($this->search) ? $this->search : null,
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục chi phí mua hàng: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_cp' => $item->ma_cp ?? $item->MA_CP ?? '',
            'ten_cp' => $item->ten_cp ?? $item->TEN_CP ?? '',
            'tt_pb' => $item->tt_pb ?? $item->TT_PB ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
            'cdate' => $item->cdate ?? $item->CDATE ?? null,
            'cuser' => $item->cuser ?? $item->CUSER ?? '',
            'ldate' => $item->ldate ?? $item->LDATE ?? null,
            'luser' => $item->luser ?? $item->LUSER ?? '',
        ]);

        if ('' !== trim($this->search)) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_cp), $s)
                || str_contains(mb_strtolower((string) $it->ten_cp), $s)
                || str_contains(mb_strtolower((string) $it->tt_pb), $s))->values();
        }

        return view('catalog::po.dict.podmcp', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maCp): ?array
    {
        $rows = AsPOGetDMCP::call([
            'pMa_cty' => $this->companyId(),
            'pMa_cp' => $maCp,
            'pStruct' => '0',
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_cp'] ?? $arr['MA_CP'] ?? '') === $maCp) {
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
