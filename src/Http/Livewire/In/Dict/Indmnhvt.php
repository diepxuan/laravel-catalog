<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Dict;

use Diepxuan\Simba\StoredProcedures\AsDoiMa;
use Diepxuan\Simba\StoredProcedures\AsINDelDMNHVT;
use Diepxuan\Simba\StoredProcedures\AsINGetDMNHVT;
use Diepxuan\Simba\StoredProcedures\AsINInsDMNHVT;
use Diepxuan\Simba\StoredProcedures\AsINUpdDMNHVT;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 225 + 578 — IN: Nhóm hàng hóa, vật tư `InDmNhvt` (menu 14.90.05).
 *
 * 🔑 Ảnh SimbaERP `indmnhvt-nhom-vat-tu.webp` + `...-moi.webp`:
 * lưới **13 cột** (Mã nhóm VT, Tên nhóm VT, Cấp, Nhóm mẹ, Cộng SL, TK VT,
 * TK DT, TK DTNB, TK GV, TK HBLTL, TK CK, KSD, Ngày tạo, Người tạo, Ngày sửa
 * cuối, Người sửa cuối) + **Mới · Sửa · Xoá · Đổi mã · In**.
 * Popup Mới: Mã nhóm, Tên nhóm, Nhóm mẹ, TK vật tư, TK doanh thu, TK DT nội bộ,
 * TK giá vốn, TK trả lại, TK chiết khấu, checkbox "Cộng số lượng" + "Cấp", checkbox
 * "Không sử dụng" → **Mới · Nhận · Huỷ bỏ**.
 * `INDMNHVT.dll/.../frmINDMNHVT.cs` `frmINDMNHVT : frmDMView` **KHÔNG ẩn nút nào**;
 * `frmINDMNHVTEdit.DisableFields()`: `Ma_NhVt.Enabled = false` khi Sửa.
 * Portal trước (task 225): read-only 15 cột, KHÔNG CRUD.
 *
 * 🔑 SP (`sysDAOInfo` table `inDMNHVT`):
 *  - đọc **`asINGetDMNHVT`** (3 `@pMa_cty, @pMa_nhvt, @pStruct`) →
 *    **cty 001 = 106 dòng**
 *  - `asINInsDMNHVT` (**16**), `asINUpdDMNHVT` (16), `asINDelDMNHVT` (3)
 *  - `sidmma` MA_NHVT có `indmnhvt.ma_nhvt`, `indmnhvt.nhom_me`, `indmvt.ma_nhvt`
 */
class Indmnhvt extends Component
{
    public string $search = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = [
        'ma_nhvt' => '', 'ten_nhvt' => '', 'nhom_me' => '',
        'cong_sl' => false, 'cap' => 1,
        'tk_vt' => '', 'tk_dt' => '', 'tk_dtnb' => '', 'tk_gv' => '',
        'tk_tl' => '', 'tk_ck' => '', 'ksd' => false,
    ];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $renameForm = ['old_ma_nhvt' => '', 'new_ma_nhvt' => ''];

    public bool $showRenameForm = false;

    public ?string $deleteMaNhvt = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = [
            'ma_nhvt' => '', 'ten_nhvt' => '', 'nhom_me' => '',
            'cong_sl' => false, 'cap' => 1,
            'tk_vt' => '', 'tk_dt' => '', 'tk_dtnb' => '', 'tk_gv' => '',
            'tk_tl' => '', 'tk_ck' => '', 'ksd' => false,
        ];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maNhvt): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maNhvt);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy nhóm vật tư '.$maNhvt.'.';

            return;
        }

        $this->form = [
            'ma_nhvt' => (string) ($row['ma_nhvt'] ?? ''),
            'ten_nhvt' => (string) ($row['ten_nhvt'] ?? ''),
            'nhom_me' => (string) ($row['nhom_me'] ?? ''),
            'cong_sl' => (bool) ($row['cong_sl'] ?? false),
            'cap' => (int) ($row['cap'] ?? 1),
            'tk_vt' => (string) ($row['tk_vt'] ?? ''),
            'tk_dt' => (string) ($row['tk_dt'] ?? ''),
            'tk_dtnb' => (string) ($row['tk_dtnb'] ?? ''),
            'tk_gv' => (string) ($row['tk_gv'] ?? ''),
            'tk_tl' => (string) ($row['tk_tl'] ?? ''),
            'tk_ck' => (string) ($row['tk_ck'] ?? ''),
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
            'form.ma_nhvt' => ['required', 'string', 'max:50'],
            'form.ten_nhvt' => ['required', 'string', 'max:200'],
        ], [
            'form.ma_nhvt.required' => 'Mã nhóm vật tư không được rỗng.',
            'form.ten_nhvt.required' => 'Tên nhóm vật tư không được rỗng.',
        ]);

        $maNhvt = trim((string) $this->form['ma_nhvt']);
        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_nhvt' => $maNhvt,
            'pTen_nhvt' => trim((string) $this->form['ten_nhvt']),
            'pCap' => (int) $this->form['cap'],
            'pStt_nhom' => '', // SP tự sinh trong DLL gốc
            'pNhom_me' => trim((string) $this->form['nhom_me']),
            'pCong_sl' => (bool) $this->form['cong_sl'],
            'pTk_vt' => trim((string) $this->form['tk_vt']),
            'pTk_dt' => trim((string) $this->form['tk_dt']),
            'pTk_dtnb' => trim((string) $this->form['tk_dtnb']),
            'pTk_gv' => trim((string) $this->form['tk_gv']),
            'pTk_tl' => trim((string) $this->form['tk_tl']),
            'pTk_ck' => trim((string) $this->form['tk_ck']),
            'pKsd' => (bool) $this->form['ksd'],
            'pLUser' => $this->lUser(),
        ];

        try {
            $class = $this->isEditing ? AsINUpdDMNHVT::class : AsINInsDMNHVT::class;
            $res = $class::call($payload);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật nhóm vật tư {$maNhvt}."
                : "Đã thêm nhóm vật tư {$maNhvt}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maNhvt): void
    {
        $this->deleteMaNhvt = $maNhvt;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteMaNhvt = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteMaNhvt || '' === trim($this->deleteMaNhvt)) {
            return;
        }

        try {
            $res = AsINDelDMNHVT::call([
                'pMa_cty' => $this->companyId(),
                'pMa_nhvt' => $this->deleteMaNhvt,
            ]);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Không thể xóa: nhóm vật tư đã sử dụng (pRet={$ret}).");
            }

            $this->statusMessage = "Đã xóa nhóm vật tư {$this->deleteMaNhvt}.";
            $this->deleteMaNhvt = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function openRename(string $maNhvt): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->renameForm = ['old_ma_nhvt' => $maNhvt, 'new_ma_nhvt' => $maNhvt];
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
            'renameForm.old_ma_nhvt' => ['required', 'string'],
            'renameForm.new_ma_nhvt' => ['required', 'string', 'max:50'],
        ]);

        $old = trim((string) $this->renameForm['old_ma_nhvt']);
        $new = trim((string) $this->renameForm['new_ma_nhvt']);
        if ($old === $new) {
            $this->showRenameForm = false;

            return;
        }

        try {
            AsDoiMa::call([
                'pMa_Cty' => $this->companyId(),
                'pCode_name' => 'MA_NHVT',
                'pOldValue' => $old,
                'pNewValue' => $new,
                'pTable_name' => 'INDMNHVT',
            ]);
            $this->statusMessage = "Đã đổi mã nhóm vật tư {$old} thành {$new}.";
            $this->showRenameForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsINGetDMNHVT::call([
                'pMa_cty' => $this->companyId(),
                'pMa_nhvt' => '',
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được nhóm vật tư: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_nhvt' => $item->ma_nhvt ?? $item->MA_NHVT ?? '',
            'ten_nhvt' => $item->ten_nhvt ?? $item->TEN_NHVT ?? '',
            'cap' => $item->cap ?? $item->CAP ?? '',
            'nhom_me' => $item->nhom_me ?? $item->NHOM_ME ?? '',
            'cong_sl' => (bool) ($item->cong_sl ?? $item->CONG_SL ?? false),
            'tk_vt' => $item->tk_vt ?? $item->TK_VT ?? '',
            'tk_dt' => $item->tk_dt ?? $item->TK_DT ?? '',
            'tk_dtnb' => $item->tk_dtnb ?? $item->TK_DTNB ?? '',
            'tk_gv' => $item->tk_gv ?? $item->TK_GV ?? '',
            'tk_tl' => $item->tk_tl ?? $item->TK_TL ?? '',
            'tk_ck' => $item->tk_ck ?? $item->TK_CK ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
            'cdate' => $item->cdate ?? $item->CDATE ?? null,
            'cuser' => $item->cuser ?? $item->CUSER ?? '',
            'ldate' => $item->ldate ?? $item->LDATE ?? null,
            'luser' => $item->luser ?? $item->LUSER ?? '',
        ]);

        if ('' !== trim($this->search)) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_nhvt), $s)
                || str_contains(mb_strtolower((string) $it->ten_nhvt), $s))->values();
        }

        return view('catalog::in.dict.indmnhvt', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maNhvt): ?array
    {
        $rows = AsINGetDMNHVT::call([
            'pMa_cty' => $this->companyId(),
            'pMa_nhvt' => $maNhvt,
            'pStruct' => '0',
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_nhvt'] ?? $arr['MA_NHVT'] ?? '') === $maNhvt) {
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
