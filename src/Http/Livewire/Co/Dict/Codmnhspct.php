<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Co\Dict;

use Diepxuan\Simba\StoredProcedures\AsCODelDMNHSPCT;
use Diepxuan\Simba\StoredProcedures\AsCOGetDMNHSPCT;
use Diepxuan\Simba\StoredProcedures\AsCOInsDMNHSPCT;
use Diepxuan\Simba\StoredProcedures\AsCOUpdDMNHSPCT;
use Diepxuan\Simba\StoredProcedures\AsDoiMa;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 041 + 560 — CO: Danh mục nhóm công trình `CoDmNhSpct` (menu 18.90.08).
 *
 * 🔑 Trước (task 041): KHÔNG có component, KHÔNG có route → SHELL_ONLY.
 * Nay port đủ UI + CRUD.
 *
 * Ảnh SimbaERP (`codmnhspct-nhom-cong-trinh.webp` + `...-moi.webp`): lưới
 * **12 cột** (Mã nhóm, Tên nhóm, Cấp, Nhóm mẹ, STT nhóm, Tên nhóm SPCT, Ghi chú,
 * KSD, Ngày tạo, Người tạo, Ngày sửa, Người sửa) + **Mới/Sửa/Xoá/Đổi mã/In** —
 * DLL `frmCODMNHSPCT : frmDMView` không ẩn nút nào.
 *
 * 🔑 SP (sysDAOInfo table `CODMNHSPCT`):
 *  - đọc **`asCOGetDMNHSPCT`** (3 `@pMa_cty, @pma_nhspct, @pStruct`) →
 *    `SPACE((cap-1)*3)+ten_nhspct AS ten_nhspct_view`, `LEFT JOIN codmnhspct b`
 *    (nhóm mẹ) → **cty 001 = 0 dòng** (bảng rỗng; `zCDT_NHSPCT` / `conflict_...`
 *    cũng 0)
 *  - `asCOInsDMNHSPCT` (11: `pMa_cty, pma_nhspct, pten_nhspct, pCap, pStt_nhom,
 *    pNhom_me, pGhi_chu, pCong_sl, pKsd, pLUser, pRet`)
 *  - `asCOUpdDMNHSPCT` (11)
 *  - `asCODelDMNHSPCT` (3: `pMa_cty, pMa_nhspct, pRet`) — `afChkExistsCodeDict`
 *    → **pRet=50004** nếu đã dùng; xoá xong còn `asUpdateLevel2Tree`
 *  - đổi mã: `asDoiMa` (`code_name='MA_NHSPCT'`, `table_name='CODMNHSPCT'`);
 *    `sidmma` MA_NHSPCT có `codmnhspct.ma_nhspct`, `codmspct.ma_nhspct`
 *
 * 🐛 **3 wrapper bug đã fix trong task này**:
 *  - `AsCOGetDMNHSPCT::call()` truyền `[]` (mất cả 3 param)
 *  - `AsCOUpdDMNHSPCT::call()` truyền `[]` (mất cả 11 param)
 *  - `AsCOInsDMNHSPCT::call()` thiếu `pMa_cty` + thiếu `pRet` output
 */
class Codmnhspct extends Component
{
    public string $pMa_nhspct = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = [
        'ma_nhspct' => '', 'ten_nhspct' => '', 'cap' => 1, 'stt_nhom' => '',
        'nhom_me' => '', 'ghi_chu' => '', 'cong_sl' => false, 'ksd' => false,
    ];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $renameForm = ['old_ma_nhspct' => '', 'new_ma_nhspct' => ''];

    public bool $showRenameForm = false;

    public ?string $deleteMaNhspct = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = [
            'ma_nhspct' => '', 'ten_nhspct' => '', 'cap' => 1, 'stt_nhom' => '',
            'nhom_me' => '', 'ghi_chu' => '', 'cong_sl' => false, 'ksd' => false,
        ];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maNhspct): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maNhspct);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy nhóm công trình '.$maNhspct.'.';

            return;
        }

        $this->form = [
            'ma_nhspct' => (string) ($row['ma_nhspct'] ?? ''),
            'ten_nhspct' => (string) ($row['ten_nhspct'] ?? ''),
            'cap' => (int) ($row['cap'] ?? 1),
            'stt_nhom' => (string) ($row['stt_nhom'] ?? ''),
            'nhom_me' => (string) ($row['nhom_me'] ?? ''),
            'ghi_chu' => (string) ($row['ghi_chu'] ?? ''),
            'cong_sl' => (bool) ($row['cong_sl'] ?? false),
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
            'form.ma_nhspct' => ['required', 'string', 'max:8'],
            'form.ten_nhspct' => ['required', 'string', 'max:50'],
            'form.cap' => ['required', 'integer', 'min:0'],
        ], [
            'form.ma_nhspct.required' => 'Mã nhóm không được rỗng.',
            'form.ten_nhspct.required' => 'Tên nhóm không được rỗng.',
        ]);

        $maNhspct = trim((string) $this->form['ma_nhspct']);
        $payload = [
            'pMa_cty' => $this->companyId(),
            'pma_nhspct' => $maNhspct,
            'pten_nhspct' => trim((string) $this->form['ten_nhspct']),
            'pCap' => (int) $this->form['cap'],
            'pStt_nhom' => trim((string) $this->form['stt_nhom']),
            'pNhom_me' => trim((string) $this->form['nhom_me']),
            'pGhi_chu' => trim((string) $this->form['ghi_chu']),
            'pCong_sl' => (bool) $this->form['cong_sl'],
            'pKsd' => (bool) $this->form['ksd'],
            'pLUser' => $this->lUser(),
        ];

        try {
            $class = $this->isEditing ? AsCOUpdDMNHSPCT::class : AsCOInsDMNHSPCT::class;
            $res = $class::call($payload);
            $ret = $res->first()->pRet ?? null;
            if (null !== $ret && 0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật nhóm công trình {$maNhspct}."
                : "Đã thêm nhóm công trình {$maNhspct}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maNhspct): void
    {
        $this->deleteMaNhspct = $maNhspct;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteMaNhspct = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteMaNhspct || '' === trim($this->deleteMaNhspct)) {
            return;
        }

        try {
            $res = AsCODelDMNHSPCT::call([
                'pMa_cty' => $this->companyId(),
                'pMa_nhspct' => $this->deleteMaNhspct,
            ]);
            $ret = $res->first()->pRet ?? null;
            if (50004 === (int) $ret) {
                throw new \RuntimeException('Không thể xóa: nhóm đã được sử dụng (pRet=50004).');
            }
            if (null !== $ret && 0 !== (int) $ret) {
                throw new \RuntimeException("Không thể xóa (pRet={$ret}).");
            }

            $this->statusMessage = "Đã xóa nhóm công trình {$this->deleteMaNhspct}.";
            $this->deleteMaNhspct = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function openRename(string $maNhspct): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->renameForm = ['old_ma_nhspct' => $maNhspct, 'new_ma_nhspct' => $maNhspct];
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
            'renameForm.old_ma_nhspct' => ['required', 'string'],
            'renameForm.new_ma_nhspct' => ['required', 'string', 'max:8'],
        ]);

        $old = trim((string) $this->renameForm['old_ma_nhspct']);
        $new = trim((string) $this->renameForm['new_ma_nhspct']);
        if ($old === $new) {
            $this->showRenameForm = false;

            return;
        }

        try {
            AsDoiMa::call([
                'pMa_Cty' => $this->companyId(),
                'pCode_name' => 'MA_NHSPCT',
                'pOldValue' => $old,
                'pNewValue' => $new,
                'pTable_name' => 'CODMNHSPCT',
            ]);
            $this->statusMessage = "Đã đổi mã nhóm {$old} thành {$new}.";
            $this->showRenameForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsCOGetDMNHSPCT::call([
                'pMa_cty' => $this->companyId(),
                'pma_nhspct' => $this->pMa_nhspct,
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục nhóm công trình: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_nhspct' => $item->ma_nhspct ?? '',
            'ten_nhspct' => $item->ten_nhspct ?? '',
            'ten_nhspct_view' => $item->ten_nhspct_view ?? ($item->ten_nhspct ?? ''),
            'cap' => $item->cap ?? 0,
            'stt_nhom' => $item->stt_nhom ?? '',
            'nhom_me' => $item->nhom_me ?? '',
            'ten_nhom_me' => $item->ten_nhom_me ?? '',
            'ghi_chu' => $item->ghi_chu ?? '',
            'cong_sl' => (bool) ($item->cong_sl ?? false),
            'ksd' => (bool) ($item->ksd ?? false),
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        return view('catalog::co.dict.codmnhspct', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maNhspct): ?array
    {
        $rows = AsCOGetDMNHSPCT::call([
            'pMa_cty' => $this->companyId(),
            'pma_nhspct' => $maNhspct,
            'pStruct' => '0',
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_nhspct'] ?? '') === $maNhspct) {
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
