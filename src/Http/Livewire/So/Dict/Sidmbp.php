<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Dict;

use Diepxuan\Simba\StoredProcedures\AsDoiMa;
use Diepxuan\Simba\StoredProcedures\ProcedureCaller;
use Diepxuan\Simba\StoredProcedures\AsSIDelDMBP;
use Diepxuan\Simba\StoredProcedures\AsSIGetDMBP;
use Diepxuan\Simba\StoredProcedures\AsSIInsDMBP;
use Diepxuan\Simba\StoredProcedures\AsSIUpdDMBP;
use Diepxuan\Simba\SModel\SModel;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 430 + 536 — SIDMBP: Danh mục bộ phận (3 menu: SO 06.90.35, PO 10.90.11,
 * GL 90.10.23).
 *
 * Route: `so.dict.sidmbp` (`po.dict.sidmbp`, `gl.dict.sidmbp`).
 *
 * Ảnh SimbaERP (`sidmbp-danh-muc-bo-phan.webp` + `...-moi.webp`) cho thấy CRUD
 * đầy đủ: lưới **7 cột** (Mã bộ phận, Tên bộ phận, KSD, Ngày tạo, Người tạo,
 * Ngày sửa cuối, Người sửa cuối), nút Mới / Sửa / Xoá / Đổi mã / In / Thoát,
 * lọc "Tên chứa", modal Mới/Sửa với Mã bộ phận + Tên bộ phận + checkbox
 * "Không sử dụng" (= KSD).
 *
 * SP:
 *  - đọc **`asSIGetDMBP`** (3 tham số `@pMa_cty, @pMa_bp, @pStruct`) → `Select
 *    a.ma_cty, a.ma_bp, a.ten_bp, a.ksd, a.cdate, a.cuser, a.ldate, a.luser
 *    from SIDMBP a where a.Ma_cty = @pMa_cty and a.Ma_bp like @pMa_bp + '%'
 *    and @pStruct = '0'` → **7 dòng (cty 001)** / 4 dòng (cty 002)
 *  - thêm `asSIInsDMBP` (6), sửa `asSIUpdDMBP` (6), xoá `asSIDelDMBP` (3)
 *    (`afChkExistsCodeDict` → pRet=50004 nếu đã có giao dịch)
 *  - đổi mã: **`asDoiMa`** (5 tham số `@pMa_Cty, @pCode_name='MA_BP',
 *    @pOldValue, @pNewValue, @pTable_name='SIDMBP'`) — `sidmma` có 20+ bảng
 *    tham chiếu cột `ma_bp`
 */
class Sidmbp extends Component
{
    public const MODULE_SLUG = 'so';

    public string $pMa_bp = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = ['ma_bp' => '', 'ten_bp' => '', 'ksd' => false];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $renameForm = ['old_ma_bp' => '', 'new_ma_bp' => ''];

    public bool $showRenameForm = false;

    public ?string $deleteMaBp = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = ['ma_bp' => '', 'ten_bp' => '', 'ksd' => false];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maBp): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maBp);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy bộ phận '.$maBp.'.';

            return;
        }

        $this->form = [
            'ma_bp' => (string) ($row['ma_bp'] ?? ''),
            'ten_bp' => (string) ($row['ten_bp'] ?? ''),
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
            'form.ma_bp' => ['required', 'string', 'max:20'],
            'form.ten_bp' => ['required', 'string', 'max:50'],
            'form.ksd' => ['boolean'],
        ], [
            'form.ma_bp.required' => 'Mã bộ phận không được rỗng.',
            'form.ten_bp.required' => 'Tên bộ phận không được rỗng.',
        ]);

        $maBp = trim((string) $this->form['ma_bp']);
        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_bp' => $maBp,
            'pTen_bp' => trim((string) $this->form['ten_bp']),
            'pKsd' => (bool) $this->form['ksd'],
            'pLUser' => $this->lUser(),
        ];

        try {
            $procedure = $this->isEditing ? 'asSIUpdDMBP' : 'asSIInsDMBP';
            $this->callWriteProcedure($procedure, $payload);
            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật bộ phận {$maBp}."
                : "Đã thêm bộ phận {$maBp}.";
            $this->showForm = false;
            $this->pMa_bp = '';
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maBp): void
    {
        $this->deleteMaBp = $maBp;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteMaBp = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteMaBp || '' === trim($this->deleteMaBp)) {
            return;
        }

        try {
            $this->callWriteProcedure('asSIDelDMBP', [
                'pMa_cty' => $this->companyId(),
                'pMa_bp' => $this->deleteMaBp,
            ]);
            $this->statusMessage = "Đã xóa bộ phận {$this->deleteMaBp}.";
            $this->deleteMaBp = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function openRename(string $maBp): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->renameForm = ['old_ma_bp' => $maBp, 'new_ma_bp' => $maBp];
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
            'renameForm.old_ma_bp' => ['required', 'string'],
            'renameForm.new_ma_bp' => ['required', 'string', 'max:20'],
        ]);

        $old = trim((string) $this->renameForm['old_ma_bp']);
        $new = trim((string) $this->renameForm['new_ma_bp']);
        if ($old === $new) {
            $this->showRenameForm = false;

            return;
        }

        try {
            AsDoiMa::call([
                'pMa_Cty' => $this->companyId(),
                'pCode_name' => 'MA_BP',
                'pOldValue' => $old,
                'pNewValue' => $new,
                'pTable_name' => 'SIDMBP',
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
            $rows = AsSIGetDMBP::call([
                'pMa_cty' => $this->companyId(),
                'pMa_bp' => $this->pMa_bp,
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục bộ phận: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_bp' => $item->ma_bp ?? '',
            'ten_bp' => $item->ten_bp ?? '',
            'ksd' => (bool) ($item->ksd ?? false),
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        if ('' !== $this->pMa_bp) {
            $s = mb_strtolower($this->pMa_bp);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_bp), $s)
                || str_contains(mb_strtolower((string) $it->ten_bp), $s))->values();
        }

        return view('catalog::so.dict.sidmbp', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maBp): ?array
    {
        $rows = AsSIGetDMBP::call([
            'pMa_cty' => $this->companyId(),
            'pMa_bp' => $maBp,
            'pStruct' => '0',
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_bp'] ?? '') === $maBp) {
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
        return \Diepxuan\Catalog\Support\CompanyCode::current();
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
