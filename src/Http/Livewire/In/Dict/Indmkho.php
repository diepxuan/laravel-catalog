<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Dict;

use Diepxuan\Catalog\Queries\In\Dict\IndmkhoQuery;
use Diepxuan\Simba\StoredProcedures\AsDoiMa;
use Diepxuan\Simba\StoredProcedures\AsINDelDMKHO;
use Diepxuan\Simba\StoredProcedures\AsINGetDMKHO;
use Diepxuan\Simba\StoredProcedures\AsINInsDMKHO;
use Diepxuan\Simba\StoredProcedures\AsINUpdDMKHO;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 100 + 579 — IN: Danh mục kho hàng `InDmKho` (menu 14.90.14).
 *
 * 🔑 Ảnh SimbaERP `indmkho-danh-muc-kho.webp`:
 * lưới **14 cột** (Mã kho, Tên kho, Kho đại lý, TK đại lý, Địa chỉ, Người liên
 * hệ, ĐT, Fax, Email, STT NTXT, KSD, Ngày tạo, Người tạo, Ngày sửa cuối, Người
 * sửa cuối) + **Mới · Sửa · Xoá · Đổi mã · In**.
 * DLL `INDMKHO.dll/.../frmINDMKHO.cs`: `frmINDMKHO : frmDMView` **KHÔNG ẩn nút
 * nào**. `frmINDMKHOEdit` bind `Ma_Kho, Ten_Kho, Kho_dl` (Checked), `Tk_Dl`,
 * `Stt_Ntxt` (Value), `Dia_Chi, Nguoi_Lh, Tel, Fax, Email, Ksd`.
 * Portal trước (task 100): **read-only** qua `mount()` + `IndmkhoQuery`.
 *
 * 🔑 SP (`sysDAOInfo` table `INDMKHO`):
 *  - đọc **`asINGetDMKHO`** (3 `@pMa_cty, @pMa_kho, @pStruct`) →
 *    **cty 001 = 19 dòng**
 *  - `asINInsDMKHO` (14), `asINUpdDMKHO` (14), `asINDelDMKHO` (3)
 *  - đổi mã: `asDoiMa` (`code_name='MA_KHO'`, `table_name='INDMKHO'`); `sidmma`
 *    MA_KHO có `incdfifo/incdvt/InCdVt13/inct/indmkho.ma_kho`
 *  - bảng `INDMKHO` 16 cột (có `cdate/cuser/ldate/luser`)
 */
class Indmkho extends Component
{
    public string $search = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = [
        'ma_kho' => '', 'ten_kho' => '', 'kho_dl' => false, 'tk_dl' => '',
        'stt_ntxt' => 0, 'dia_chi' => '', 'nguoi_lh' => '', 'tel' => '',
        'fax' => '', 'email' => '', 'ksd' => false,
    ];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $renameForm = ['old_ma_kho' => '', 'new_ma_kho' => ''];

    public bool $showRenameForm = false;

    public ?string $deleteMaKho = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = [
            'ma_kho' => '', 'ten_kho' => '', 'kho_dl' => false, 'tk_dl' => '',
            'stt_ntxt' => 0, 'dia_chi' => '', 'nguoi_lh' => '', 'tel' => '',
            'fax' => '', 'email' => '', 'ksd' => false,
        ];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maKho): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maKho);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy kho '.$maKho.'.';

            return;
        }

        $this->form = [
            'ma_kho' => (string) ($row['ma_kho'] ?? ''),
            'ten_kho' => (string) ($row['ten_kho'] ?? ''),
            'kho_dl' => (bool) ($row['kho_dl'] ?? false),
            'tk_dl' => (string) ($row['tk_dl'] ?? ''),
            'stt_ntxt' => (int) ($row['stt_ntxt'] ?? 0),
            'dia_chi' => (string) ($row['dia_chi'] ?? ''),
            'nguoi_lh' => (string) ($row['nguoi_lh'] ?? ''),
            'tel' => (string) ($row['tel'] ?? ''),
            'fax' => (string) ($row['fax'] ?? ''),
            'email' => (string) ($row['email'] ?? ''),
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
            'form.ma_kho' => ['required', 'string', 'max:20'],
            'form.ten_kho' => ['required', 'string', 'max:255'],
        ], [
            'form.ma_kho.required' => 'Mã kho không được rỗng.',
            'form.ten_kho.required' => 'Tên kho không được rỗng.',
        ]);

        $maKho = trim((string) $this->form['ma_kho']);
        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_kho' => $maKho,
            'pTen_kho' => trim((string) $this->form['ten_kho']),
            'pKho_dl' => (bool) $this->form['kho_dl'],
            'pTk_dl' => trim((string) $this->form['tk_dl']),
            'pStt_ntxt' => (int) $this->form['stt_ntxt'],
            'pDia_chi' => trim((string) $this->form['dia_chi']),
            'pNguoi_lh' => trim((string) $this->form['nguoi_lh']),
            'pTel' => trim((string) $this->form['tel']),
            'pFax' => trim((string) $this->form['fax']),
            'pEmail' => trim((string) $this->form['email']),
            'pKsd' => (bool) $this->form['ksd'],
            'pLUser' => $this->lUser(),
        ];

        try {
            $class = $this->isEditing ? AsINUpdDMKHO::class : AsINInsDMKHO::class;
            $res = $class::call($payload);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật kho {$maKho}."
                : "Đã thêm kho {$maKho}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maKho): void
    {
        $this->deleteMaKho = $maKho;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteMaKho = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteMaKho || '' === trim($this->deleteMaKho)) {
            return;
        }

        try {
            $res = AsINDelDMKHO::call([
                'pMa_cty' => $this->companyId(),
                'pMa_kho' => $this->deleteMaKho,
            ]);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Không thể xóa: kho đã sử dụng (pRet={$ret}).");
            }

            $this->statusMessage = "Đã xóa kho {$this->deleteMaKho}.";
            $this->deleteMaKho = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function openRename(string $maKho): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->renameForm = ['old_ma_kho' => $maKho, 'new_ma_kho' => $maKho];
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
            'renameForm.old_ma_kho' => ['required', 'string'],
            'renameForm.new_ma_kho' => ['required', 'string', 'max:20'],
        ]);

        $old = trim((string) $this->renameForm['old_ma_kho']);
        $new = trim((string) $this->renameForm['new_ma_kho']);
        if ($old === $new) {
            $this->showRenameForm = false;

            return;
        }

        try {
            AsDoiMa::call([
                'pMa_Cty' => $this->companyId(),
                'pCode_name' => 'MA_KHO',
                'pOldValue' => $old,
                'pNewValue' => $new,
                'pTable_name' => 'INDMKHO',
            ]);
            $this->statusMessage = "Đã đổi mã kho {$old} thành {$new}.";
            $this->showRenameForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            /** @var IndmkhoQuery $query */
            $query = app(IndmkhoQuery::class);
            $rows = $query->list(null, '' !== trim($this->search) ? $this->search : null);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục kho: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_kho' => $item->ma_kho ?? $item->MA_KHO ?? '',
            'ten_kho' => $item->ten_kho ?? $item->TEN_KHO ?? '',
            'kho_dl' => (bool) ($item->kho_dl ?? $item->KHO_DL ?? false),
            'tk_dl' => $item->tk_dl ?? $item->TK_DL ?? '',
            'stt_ntxt' => $item->stt_ntxt ?? $item->STT_NTXT ?? '',
            'dia_chi' => $item->dia_chi ?? $item->DIA_CHI ?? '',
            'nguoi_lh' => $item->nguoi_lh ?? $item->NGUOI_LH ?? '',
            'tel' => $item->tel ?? $item->TEL ?? '',
            'fax' => $item->fax ?? $item->FAX ?? '',
            'email' => $item->email ?? $item->EMAIL ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
            'cdate' => $item->cdate ?? $item->CDATE ?? null,
            'cuser' => $item->cuser ?? $item->CUSER ?? '',
            'ldate' => $item->ldate ?? $item->LDATE ?? null,
            'luser' => $item->luser ?? $item->LUSER ?? '',
        ]);

        if ('' !== trim($this->search)) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_kho), $s)
                || str_contains(mb_strtolower((string) $it->ten_kho), $s))->values();
        }

        return view('catalog::in.dict.indmkho', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maKho): ?array
    {
        $rows = AsINGetDMKHO::call([
            'pMa_cty' => $this->companyId(),
            'pMa_kho' => $maKho,
            'pStruct' => '0',
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_kho'] ?? $arr['MA_KHO'] ?? '') === $maKho) {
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
