<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Dict;

use Diepxuan\Catalog\Queries\Gl\Dict\GldmtkQuery;
use Diepxuan\Simba\StoredProcedures\AsDoiMa;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 146 + 552 — GL: Danh mục tài khoản kế toán (GLDMTK), menu 02.90.02.
 *
 * Ảnh SimbaERP (`gldmtk-danh-muc-tai-khoan.webp` + `...-tai-khoan-moi.webp`):
 * lưới **15 cột** + **Mới/Sửa/Xoá/Đổi mã/In** + lọc "Tên chứa"; **154 dòng**
 * (111 Tiền mặt, 1111 Tiền Việt Nam, 1112 Ngoại tệ, 112, 11211 ...).
 *
 * Trước (task 146): component chỉ đọc bằng Eloquent `GlDmTk` model — **KHÔNG**
 * CRUD, **KHÔNG** dùng SP, **KHÔNG** Đổi mã.
 *
 * Nay: dùng chung **`GldmtkQuery`** (đã có `list/findByCode/create/update/delete`
 * qua SP `asGLGetDMTK`/`asGLInsDMTK`/`asGLUpdDMTK`/`asGLDelDMTK`) — đồng bộ với
 * API `api.v1.gl.dict.gldmtk`.
 *
 * 🔑 `asGLInsDMTK`/`asGLUpdDMTK` (19 param), `asGLDelDMTK` (3).
 * `sidmma` code_name **`TK`** (`gldmtk.tk`, `apct1.tk`, `arct1.tk`...) → đổi mã
 * dùng `asDoiMa` (`pCode_name='TK'`, `pTable_name='GLDMTK'`).
 */
class Gldmtk extends Component
{
    public string $search = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = [
        'tk' => '', 'ten_tk' => '', 'ma_nt' => 'VND', 'chi_tiet' => true,
        'tk_me' => '', 'bac_tk' => 1, 'tk_sc' => true, 'tk_cn' => false,
        'pp_tinh_tggs_no' => '0', 'pp_tinh_tggs_co' => '0', 'kieu_sd' => '1',
        'ksd' => false, 'so_tk' => '', 'ma_ngh' => '', 'ten_ngh' => '', 'tinh_tp' => '',
    ];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $renameForm = ['old_tk' => '', 'new_tk' => ''];

    public bool $showRenameForm = false;

    public ?string $deleteTk = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = [
            'tk' => '', 'ten_tk' => '', 'ma_nt' => 'VND', 'chi_tiet' => true,
            'tk_me' => '', 'bac_tk' => 1, 'tk_sc' => true, 'tk_cn' => false,
            'pp_tinh_tggs_no' => '0', 'pp_tinh_tggs_co' => '0', 'kieu_sd' => '1',
            'ksd' => false, 'so_tk' => '', 'ma_ngh' => '', 'ten_ngh' => '', 'tinh_tp' => '',
        ];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $tk): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;

        /** @var GldmtkQuery $query */
        $query = app(GldmtkQuery::class);
        $row = $query->findByCode($tk);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy tài khoản '.$tk.'.';

            return;
        }

        $arr = (array) $row;
        $this->form = [
            'tk' => (string) ($arr['tk'] ?? ''),
            'ten_tk' => trim((string) ($arr['ten_tk'] ?? '')),
            'ma_nt' => (string) ($arr['ma_nt'] ?? ''),
            'chi_tiet' => (bool) ($arr['chi_tiet'] ?? false),
            'tk_me' => (string) ($arr['tk_me'] ?? ''),
            'bac_tk' => (int) ($arr['bac_tk'] ?? 1),
            'tk_sc' => (bool) ($arr['tk_sc'] ?? false),
            'tk_cn' => (bool) ($arr['tk_cn'] ?? false),
            'pp_tinh_tggs_no' => (string) ($arr['pp_tinh_tggs_no'] ?? '0'),
            'pp_tinh_tggs_co' => (string) ($arr['pp_tinh_tggs_co'] ?? '0'),
            'kieu_sd' => (string) ($arr['kieu_sd'] ?? '1'),
            'ksd' => (bool) ($arr['ksd'] ?? false),
            'so_tk' => (string) ($arr['so_tk'] ?? ''),
            'ma_ngh' => (string) ($arr['ma_ngh'] ?? ''),
            'ten_ngh' => (string) ($arr['ten_ngh'] ?? ''),
            'tinh_tp' => (string) ($arr['tinh_tp'] ?? ''),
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
            'form.tk' => ['required', 'string', 'max:20'],
            'form.ten_tk' => ['required', 'string', 'max:255'],
            'form.bac_tk' => ['required', 'integer', 'min:1'],
        ], [
            'form.tk.required' => 'Số tài khoản không được rỗng.',
            'form.ten_tk.required' => 'Tên tài khoản không được rỗng.',
        ]);

        /** @var GldmtkQuery $query */
        $query = app(GldmtkQuery::class);
        $data = $this->form;

        try {
            $result = $this->isEditing
                ? $query->update(trim((string) $this->form['tk']), $data, null, $this->lUser())
                : $query->create($data, null, $this->lUser());

            if (!($result['ok'] ?? false)) {
                $this->errorMessage = 'Không lưu được tài khoản '.$result['tk'].' (pRet='.($result['ret'] ?? '?').').';

                return;
            }

            $this->statusMessage = $this->isEditing
                ? 'Đã cập nhật tài khoản '.$result['tk'].'.'
                : 'Đã thêm tài khoản '.$result['tk'].'.';
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $tk): void
    {
        $this->deleteTk = $tk;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteTk = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteTk || '' === trim($this->deleteTk)) {
            return;
        }

        try {
            /** @var GldmtkQuery $query */
            $query = app(GldmtkQuery::class);
            $query->delete($this->deleteTk);
            $this->statusMessage = 'Đã xóa tài khoản '.$this->deleteTk.'.';
            $this->deleteTk = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function openRename(string $tk): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->renameForm = ['old_tk' => $tk, 'new_tk' => $tk];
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
            'renameForm.old_tk' => ['required', 'string'],
            'renameForm.new_tk' => ['required', 'string', 'max:20'],
        ]);

        $old = trim((string) $this->renameForm['old_tk']);
        $new = trim((string) $this->renameForm['new_tk']);
        if ($old === $new) {
            $this->showRenameForm = false;

            return;
        }

        try {
            AsDoiMa::call([
                'pMa_Cty' => $this->companyId(),
                'pCode_name' => 'TK',
                'pOldValue' => $old,
                'pNewValue' => $new,
                'pTable_name' => 'GLDMTK',
            ]);
            $this->statusMessage = "Đã đổi số tài khoản {$old} thành {$new}.";
            $this->showRenameForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            /** @var GldmtkQuery $query */
            $query = app(GldmtkQuery::class);
            $rows = $query->list('' !== $this->search ? $this->search : null);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục tài khoản: '.$e->getMessage();
        }

        return view('catalog::gl.dict.gldmtk', [
            'glDmTks' => $rows,
            'total' => $rows->count(),
        ])->layout('catalog::layouts.app');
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
