<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Dict;

use Diepxuan\Simba\StoredProcedures\AsDoiMa;
use Diepxuan\Simba\StoredProcedures\AsINDelDMLO;
use Diepxuan\Simba\StoredProcedures\AsINGetDMLO;
use Diepxuan\Simba\StoredProcedures\AsINInsDMLO;
use Diepxuan\Simba\StoredProcedures\AsINUpdDMLO;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 106 + 580 — IN: Danh mục lô hàng `InDmLo` (menu 14.90.20).
 *
 * 🔑 Ảnh SimbaERP `indmlo-danh-muc-lo.webp`:
 * lưới **9 cột** (Mã lô, Tên lô, Hạn dùng, Trạng thái, KSD, Ngày tạo, Người tạo,
 * Ngày sửa cuối, Người sửa cuối) + **Mới · Sửa · Xoá · Đổi mã · In**.
 * DLL `INDMLO.dll/.../frmINDMLO.cs`: `frmINDMLO : frmDMView` **KHÔNG ẩn nút nào**
 * → Mới/Sửa/Xoá/Đổi mã/In. `frmINDMLOEdit` bind `Ma_Lo, Ten_Lo, Ksd` (Checked),
 * `han_dung` (Value), `trang_thai`.
 * Portal trước (task 106): read-only 5 cột.
 *
 * 🔑 SP (`sysDAOInfo` table `INDMLO`):
 *  - đọc **`asINGetDMLO`** (3 `@pMa_cty, @pMa_lo, @pStruct`) →
 *    **cty 001 = 4 dòng** (CCAY, CDHCS, CDHT, CHAT)
 *  - `asINInsDMLO` (8: `pMa_cty, pMa_lo, pTen_lo, pHan_dung, pTrang_thai, pKsd,
 *    pLUser, pRet`), `asINUpdDMLO` (8), `asINDelDMLO` (3)
 *  - đổi mã: `asDoiMa` (`code_name='MA_LO'`, `table_name='INDMLO'`); `sidmma`
 *    MA_LO có `ApCt1.ma_lo`, `ApCt3.ma_lo`, `ApCt4.ma_lo`
 *  - `han_dung` = SMALLDATETIME; dữ liệu thật `1900-01-01` (trống theo ảnh "/ /")
 */
class Indmlo extends Component
{
    public string $search = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = ['ma_lo' => '', 'ten_lo' => '', 'han_dung' => '', 'trang_thai' => '', 'ksd' => false];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $renameForm = ['old_ma_lo' => '', 'new_ma_lo' => ''];

    public bool $showRenameForm = false;

    public ?string $deleteMaLo = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = ['ma_lo' => '', 'ten_lo' => '', 'han_dung' => '', 'trang_thai' => '', 'ksd' => false];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maLo): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maLo);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy lô '.$maLo.'.';

            return;
        }

        $this->form = [
            'ma_lo' => (string) ($row['ma_lo'] ?? ''),
            'ten_lo' => (string) ($row['ten_lo'] ?? ''),
            'han_dung' => $this->dateOnly($row['han_dung'] ?? null),
            'trang_thai' => (string) ($row['trang_thai'] ?? ''),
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
            'form.ma_lo' => ['required', 'string', 'max:20'],
            'form.ten_lo' => ['required', 'string', 'max:255'],
        ], [
            'form.ma_lo.required' => 'Mã lô không được rỗng.',
            'form.ten_lo.required' => 'Tên lô không được rỗng.',
        ]);

        $maLo = trim((string) $this->form['ma_lo']);
        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_lo' => $maLo,
            'pTen_lo' => trim((string) $this->form['ten_lo']),
            'pHan_dung' => '' !== trim((string) $this->form['han_dung']) ? $this->form['han_dung'] : null,
            'pTrang_thai' => trim((string) $this->form['trang_thai']),
            'pKsd' => (bool) $this->form['ksd'],
            'pLUser' => $this->lUser(),
        ];

        try {
            $class = $this->isEditing ? AsINUpdDMLO::class : AsINInsDMLO::class;
            $res = $class::call($payload);
            $ret = is_array($res->first() ?? null) ? ($res->first()['pRet'] ?? 0) : ($res->first()->pRet ?? 0);
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật lô {$maLo}."
                : "Đã thêm lô {$maLo}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maLo): void
    {
        $this->deleteMaLo = $maLo;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteMaLo = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteMaLo || '' === trim($this->deleteMaLo)) {
            return;
        }

        try {
            $res = AsINDelDMLO::call([
                'pMa_cty' => $this->companyId(),
                'pMa_lo' => $this->deleteMaLo,
            ]);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Không thể xóa: lô đã sử dụng (pRet={$ret}).");
            }

            $this->statusMessage = "Đã xóa lô {$this->deleteMaLo}.";
            $this->deleteMaLo = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function openRename(string $maLo): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->renameForm = ['old_ma_lo' => $maLo, 'new_ma_lo' => $maLo];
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
            'renameForm.old_ma_lo' => ['required', 'string'],
            'renameForm.new_ma_lo' => ['required', 'string', 'max:20'],
        ]);

        $old = trim((string) $this->renameForm['old_ma_lo']);
        $new = trim((string) $this->renameForm['new_ma_lo']);
        if ($old === $new) {
            $this->showRenameForm = false;

            return;
        }

        try {
            AsDoiMa::call([
                'pMa_Cty' => $this->companyId(),
                'pCode_name' => 'MA_LO',
                'pOldValue' => $old,
                'pNewValue' => $new,
                'pTable_name' => 'INDMLO',
            ]);
            $this->statusMessage = "Đã đổi mã lô {$old} thành {$new}.";
            $this->showRenameForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsINGetDMLO::call([
                'pMa_cty' => $this->companyId(),
                'pMa_lo' => '',
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục lô: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_lo' => $item->ma_lo ?? $item->MA_LO ?? '',
            'ten_lo' => $item->ten_lo ?? $item->TEN_LO ?? '',
            'han_dung' => $item->han_dung ?? $item->HAN_DUNG ?? null,
            'trang_thai' => $item->trang_thai ?? $item->TRANG_THAI ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
            'cdate' => $item->cdate ?? $item->CDATE ?? null,
            'cuser' => $item->cuser ?? $item->CUSER ?? '',
            'ldate' => $item->ldate ?? $item->LDATE ?? null,
            'luser' => $item->luser ?? $item->LUSER ?? '',
        ]);

        if ('' !== trim($this->search)) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_lo), $s)
                || str_contains(mb_strtolower((string) $it->ten_lo), $s))->values();
        }

        return view('catalog::in.dict.indmlo', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maLo): ?array
    {
        $rows = AsINGetDMLO::call([
            'pMa_cty' => $this->companyId(),
            'pMa_lo' => $maLo,
            'pStruct' => '0',
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_lo'] ?? $arr['MA_LO'] ?? '') === $maLo) {
                return $arr;
            }
        }

        return null;
    }

    private function dateOnly(mixed $value): string
    {
        if (null === $value || '' === (string) $value) {
            return '';
        }

        try {
            return \Illuminate\Support\Carbon::parse((string) $value)->format('Y-m-d');
        } catch (\Throwable) {
            return substr((string) $value, 0, 10);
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
