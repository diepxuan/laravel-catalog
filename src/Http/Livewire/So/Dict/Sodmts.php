<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Dict;

use Diepxuan\Simba\StoredProcedures\AsSODelDMTS;
use Diepxuan\Simba\StoredProcedures\AsSOGetDMTS;
use Diepxuan\Simba\StoredProcedures\AsSOInsDMTS;
use Diepxuan\Simba\StoredProcedures\AsSOUpdDMTS;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 211 + 556 — SO: Danh mục thuế suất `SoDmTs` (menu 06.90.50).
 *
 * Ảnh SimbaERP (`sodmts-thue-suat.webp` + `...-moi.webp`): lưới **10 cột**
 * (Mã, Diễn giải, Thuế suất, Thuế suất GTGT, KCT, ksd, cdate, cuser, ldate,
 * luser) + **Mới/Sửa/Xoá/In** (KHÔNG Đổi mã); **5 dòng**
 * (00 Thuế GTGT đầu ra 0%, 05 5%, 10 10%, KT Không chịu thuế, xx).
 *
 * SP (sysDAOInfo table `SODMTS`):
 *  - đọc **`asSOGetDMTS`** (3 `@pMa_cty, @pMa_thue, @pStruct`) →
 *    `Select a.ma_cty, a.ma_thue, a.ten_thue, a.ts_gtgt, a.tk_thue_co, a.kct,
 *     a.ksd, a.cdate, a.cuser, a.ldate, a.luser from SODMTS ...`
 *    → **5 dòng cty 001 & 5 dòng cty 002**
 *  - `asSOInsDMTS` (9), `asSOUpdDMTS` (9), `asSODelDMTS` (3)
 *  - `sidmma` `MA_THUE` có `indmvt.ma_thue`, `poct5.ma_thue`, `soct1/2/3.ma_thue`
 */
class Sodmts extends Component
{
    public string $search = '';

    public string $pMa_thue = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = [
        'ma_thue' => '', 'ten_thue' => '', 'ts_gtgt' => 0, 'tk_thue_co' => '',
        'kct' => false, 'ksd' => false,
    ];

    public bool $showForm = false;

    public bool $isEditing = false;

    public ?string $deleteMaThue = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = [
            'ma_thue' => '', 'ten_thue' => '', 'ts_gtgt' => 0, 'tk_thue_co' => '',
            'kct' => false, 'ksd' => false,
        ];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maThue): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maThue);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy thuế suất '.$maThue.'.';

            return;
        }

        $this->form = [
            'ma_thue' => (string) ($row['ma_thue'] ?? ''),
            'ten_thue' => (string) ($row['ten_thue'] ?? ''),
            'ts_gtgt' => (float) ($row['ts_gtgt'] ?? 0),
            'tk_thue_co' => (string) ($row['tk_thue_co'] ?? ''),
            'kct' => (bool) ($row['kct'] ?? false),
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
            'form.ma_thue' => ['required', 'string', 'max:20'],
            'form.ten_thue' => ['required', 'string', 'max:255'],
            'form.ts_gtgt' => ['required', 'numeric'],
        ], [
            'form.ma_thue.required' => 'Mã thuế không được rỗng.',
            'form.ten_thue.required' => 'Diễn giải không được rỗng.',
            'form.ts_gtgt.required' => 'Thuế suất không được rỗng.',
        ]);

        $maThue = trim((string) $this->form['ma_thue']);
        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_thue' => $maThue,
            'pTen_Thue' => trim((string) $this->form['ten_thue']),
            'pTs_gtgt' => (float) $this->form['ts_gtgt'],
            'pKct' => (bool) $this->form['kct'],
            'pTk_thue_co' => trim((string) $this->form['tk_thue_co']),
            'pKsd' => (bool) $this->form['ksd'],
            'pLUser' => $this->lUser(),
        ];

        try {
            $class = $this->isEditing ? AsSOUpdDMTS::class : AsSOInsDMTS::class;
            $res = $class::call($payload);
            $ret = $res->first()->pRet ?? null;
            if (null !== $ret && 0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật thuế suất {$maThue}."
                : "Đã thêm thuế suất {$maThue}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maThue): void
    {
        $this->deleteMaThue = $maThue;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteMaThue = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteMaThue || '' === trim($this->deleteMaThue)) {
            return;
        }

        try {
            $res = AsSODelDMTS::call([
                'pMa_cty' => $this->companyId(),
                'pMa_thue' => $this->deleteMaThue,
            ]);
            $ret = $res->first()->pRet ?? null;
            if (null !== $ret && 0 !== (int) $ret) {
                throw new \RuntimeException("Không thể xóa: thuế suất đã được sử dụng (pRet={$ret}).");
            }

            $this->statusMessage = "Đã xóa thuế suất {$this->deleteMaThue}.";
            $this->deleteMaThue = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        return view('catalog::so.dict.sodmts', [
            'items' => $this->getItems(),
        ])->layout('catalog::layouts.app');
    }

    protected function getItems()
    {
        try {
            $rows = AsSOGetDMTS::call([
                'pMa_cty' => $this->companyId(),
                'pMa_thue' => $this->pMa_thue,
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục thuế suất: '.$e->getMessage();
        }

        $rows = collect($rows)->map(static fn ($item) => (object) [
            'ma_thue' => $item->ma_thue ?? $item->MA_THUE ?? '',
            'ten_thue' => $item->ten_thue ?? $item->TEN_THUE ?? '',
            'ts_gtgt' => $item->ts_gtgt ?? $item->TS_GTGT ?? 0,
            'tk_thue_co' => $item->tk_thue_co ?? $item->TK_THUE_CO ?? '',
            'kct' => (bool) ($item->kct ?? $item->KCT ?? false),
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
            'cdate' => $item->cdate ?? $item->CDATE ?? null,
            'cuser' => $item->cuser ?? $item->CUSER ?? '',
            'ldate' => $item->ldate ?? $item->LDATE ?? null,
            'luser' => $item->luser ?? $item->LUSER ?? '',
        ]);

        $needle = '' !== $this->pMa_thue ? $this->pMa_thue : $this->search;
        if ('' !== $needle) {
            $s = mb_strtolower($needle);
            return $rows->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_thue), $s) || str_contains(mb_strtolower((string) $it->ten_thue), $s))->values();
        }

        return $rows;
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maThue): ?array
    {
        $rows = AsSOGetDMTS::call([
            'pMa_cty' => $this->companyId(),
            'pMa_thue' => $maThue,
            'pStruct' => '0',
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_thue'] ?? $arr['MA_THUE'] ?? '') === $maThue) {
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
