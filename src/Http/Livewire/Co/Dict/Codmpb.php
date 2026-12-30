<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Co\Dict;

use Diepxuan\Catalog\Queries\Co\Dict\CodmpbQuery;
use Diepxuan\Simba\StoredProcedures\AsCODelDMPB;
use Diepxuan\Simba\StoredProcedures\AsCOInsDMPB;
use Diepxuan\Simba\StoredProcedures\AsCOUpdDMPB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 462 + 581 — CO: Bút toán phân bổ tự động `CoDmPb` (menu 18.90.20).
 *
 * 🔑 Ảnh SimbaERP `codmpb-but-toan-phan-bo-tu-dong.webp`:
 * lưới chính **8 cột** (STT, Tên bút toán, TK phân bổ, Số ctừ, Theo SPCT, KSD,
 * Người tạo, Người sửa cuối) + lưới con `TK nhận phân bổ | Tên TK nhận phân bổ`;
 * nút **Mới · Sửa · Xoá** (không Đổi mã, không In).
 * `CODMPB.dll/AsiaERP.UserInterface/frmCODMPB.cs`: `frmCODMPB : frmDMComplexView`
 * — **ẩn** `cmdChgCode`, `cmdPrint` → **Mới · Sửa · Xoá**.
 * `frmCODMPBEdit` bind `ten_bt, tk_pb, stt, so_ct, ksd, TheoBP, TheoTKDU,
 * TheoSPCT` (checkbox).
 * Portal trước (task 462): **read-only** 10 cột, không CRUD.
 *
 * 🔑 SP (`sysDAOInfo` table `CODMPB`):
 *  - đọc **`asCOGetDMPB`** (2 `@pMa_cty, @pModuleId`) → **cty 002 = 2 dòng**
 *    (cty 001 = 0); module `CO`
 *  - `asCOInsDMPB` (12: `pMa_cty, pStt, pTen_bt, pTk_pb, pSo_ct, pKsd, pUser,
 *    pTheoSPCT, pTheoBP, pTheoTKDU, pModuleId, pRet`)
 *  - `asCOUpdDMPB` (13: + **`pID`** sau `pMa_cty`, ...)
 *  - `asCODelDMPB` (5: `pMa_cty, pId, pTk_pb, pMa_ct, pRet`) — `pMa_ct` = module
 *    (SP kiểm tra `glct.stt_rec` theo `ma_cty + ws_id + ma_ct + id`)
 *  - `sysDAOInfo` còn `CODMPB1` (`asCOGetDMPB1`/`asCOInsDMPB1`/`asCODelDMPB1`) —
 *    lưới con "TK nhận phân bổ"; PR này chỉ làm lưới chính (như ảnh, lưới con
 *    trống với 2 dòng cty 002).
 */
class Codmpb extends Component
{
    public string $search = '';

    public string $pModuleId = 'CO';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = [
        'id' => '', 'stt' => 1, 'ten_bt' => '', 'tk_pb' => '', 'so_ct' => '',
        'ksd' => false, 'theospct' => false, 'theobp' => false, 'theotkdu' => false,
    ];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $deleteRow = ['id' => '', 'tk_pb' => ''];

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = [
            'id' => '', 'stt' => 1, 'ten_bt' => '', 'tk_pb' => '', 'so_ct' => '',
            'ksd' => false, 'theospct' => false, 'theobp' => false, 'theotkdu' => false,
        ];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $id): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;

        $row = $this->findRow($id);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy bút toán id '.$id.'.';

            return;
        }

        $this->form = [
            'id' => (string) ($row['id'] ?? ''),
            'stt' => (int) ($row['stt'] ?? 1),
            'ten_bt' => (string) ($row['ten_bt'] ?? ''),
            'tk_pb' => (string) ($row['tk_pb'] ?? ''),
            'so_ct' => (string) ($row['so_ct'] ?? ''),
            'ksd' => (bool) ($row['ksd'] ?? false),
            'theospct' => (bool) ($row['theospct'] ?? $row['TheoSPCT'] ?? false),
            'theobp' => (bool) ($row['TheoBP'] ?? false),
            'theotkdu' => (bool) ($row['TheoTKDU'] ?? false),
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
            'form.ten_bt' => ['required', 'string', 'max:50'],
            'form.tk_pb' => ['required', 'string', 'max:20'],
        ], [
            'form.ten_bt.required' => 'Tên bút toán không được rỗng.',
            'form.tk_pb.required' => 'TK phân bổ không được rỗng.',
        ]);

        $base = [
            'pMa_cty' => $this->companyId(),
            'pStt' => (int) $this->form['stt'],
            'pTen_bt' => trim((string) $this->form['ten_bt']),
            'pTk_pb' => trim((string) $this->form['tk_pb']),
            'pSo_ct' => trim((string) $this->form['so_ct']),
            'pKsd' => (bool) $this->form['ksd'],
            'pUser' => $this->lUser(),
            'pTheoSPCT' => (bool) $this->form['theospct'],
            'pTheoBP' => (bool) $this->form['theobp'],
            'pTheoTKDU' => (bool) $this->form['theotkdu'],
            'pModuleId' => $this->pModuleId,
        ];

        try {
            if ($this->isEditing) {
                $res = AsCOUpdDMPB::call($base + ['pID' => (int) $this->form['id']]);
            } else {
                $res = AsCOInsDMPB::call($base);
            }
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật bút toán phân bổ {$this->form['ten_bt']}."
                : "Đã thêm bút toán phân bổ {$this->form['ten_bt']}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $id, string $tkPb): void
    {
        $this->deleteRow = ['id' => $id, 'tk_pb' => $tkPb];
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if ('' === trim((string) ($this->deleteRow['id'] ?? ''))) {
            return;
        }

        try {
            $res = AsCODelDMPB::call([
                'pMa_cty' => $this->companyId(),
                'pId' => (int) $this->deleteRow['id'],
                'pTk_pb' => (string) $this->deleteRow['tk_pb'],
                'pMa_ct' => $this->pModuleId,
            ]);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Không thể xóa: bút toán đã phát sinh GL (pRet={$ret}).");
            }

            $this->statusMessage = "Đã xóa bút toán phân bổ id {$this->deleteRow['id']}.";
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            /** @var CodmpbQuery $query */
            $query = app(CodmpbQuery::class);
            $rows = $query->list($this->pModuleId, null);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được bút toán phân bổ: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'id' => $item->id ?? '',
            'stt' => $item->stt ?? '',
            'ten_bt' => $item->ten_bt ?? '',
            'tk_pb' => $item->tk_pb ?? '',
            'so_ct' => $item->so_ct ?? '',
            'ksd' => (bool) ($item->ksd ?? false),
            'theospct' => (bool) ($item->theospct ?? $item->TheoSPCT ?? false),
            'TheoBP' => (bool) ($item->TheoBP ?? false),
            'TheoTKDU' => (bool) ($item->TheoTKDU ?? false),
            'tien_pb' => $item->tien_pb ?? 0,
            'cuser' => $item->cuser ?? '',
            'luser' => $item->luser ?? '',
        ]);

        if ('' !== trim($this->search)) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ten_bt), $s)
                || str_contains(mb_strtolower((string) $it->tk_pb), $s)
                || str_contains(mb_strtolower((string) $it->so_ct), $s))->values();
        }

        return view('catalog::co.dict.codmpb', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $id): ?array
    {
        /** @var CodmpbQuery $query */
        $query = app(CodmpbQuery::class);
        $row = $query->findById($id, $this->pModuleId, null);

        return null === $row ? null : (array) $row;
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
