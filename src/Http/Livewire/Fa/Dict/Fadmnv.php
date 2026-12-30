<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Dict;

use Diepxuan\Simba\StoredProcedures\AsFAGetDMNV;
use Diepxuan\Simba\StoredProcedures\AsFAUpdDMNV;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 243 + 575 — FA: Danh mục nguồn vốn `FaDmNv` (menu 20.90.02).
 *
 * 🔑 DLL `FADMNV.dll/.../frmFADMNV.cs`: `frmFADMNV : frmDMView` — **ẩn**
 * `cmdChgCode`, `cmdDel`, `cmdAdd` → **CHỈ nút Sửa + In** (KHÔNG Mới, KHÔNG Xoá,
 * KHÔNG Đổi mã). `frmFADMNVEdit` bind `ma_nv, ten_nv, ksd`.
 * Portal trước (task 243): read-only 4 cột, không CRUD.
 *
 * 🔑 SP (`sysDAOInfo` table `FADMNV`):
 *  - đọc **`asFAGetDMNV`** (3 `@pMa_cty, @pMa_nv, @pStruct`) →
 *    **cty 001 = 4 dòng** (01 Vốn chủ sở hữu, 02 Vốn đầu tư nước ngoài,
 *    03 Vốn khác, ...), cty 002 = 4 dòng
 *  - `asFAInsDMNV` (6), `asFAUpdDMNV` (6: `pMa_cty, pMa_nv, pTen_nv, pKsd,
 *    pLUser, pRet`), `asFADelDMNV` (3)
 *  - `asFAInsDMNV`/`asFADelDMNV` **không port** (DLL khoá)
 *  - khoá **`(ma_cty, ma_nv)`**
 */
class Fadmnv extends Component
{
    public string $search = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = ['ma_nv' => '', 'ten_nv' => '', 'ksd' => false];

    public bool $showForm = false;

    public function openEdit(string $maNv): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maNv);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy nguồn vốn '.$maNv.'.';

            return;
        }

        $this->form = [
            'ma_nv' => (string) ($row['ma_nv'] ?? ''),
            'ten_nv' => (string) ($row['ten_nv'] ?? ''),
            'ksd' => (bool) ($row['ksd'] ?? false),
        ];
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
            'form.ma_nv' => ['required', 'string', 'max:20'],
            'form.ten_nv' => ['required', 'string', 'max:255'],
        ], [
            'form.ma_nv.required' => 'Mã nguồn vốn không được rỗng.',
            'form.ten_nv.required' => 'Tên nguồn vốn không được rỗng.',
        ]);

        try {
            $res = AsFAUpdDMNV::call([
                'pMa_cty' => $this->companyId(),
                'pMa_nv' => trim((string) $this->form['ma_nv']),
                'pTen_nv' => trim((string) $this->form['ten_nv']),
                'pKsd' => (bool) $this->form['ksd'],
                'pLUser' => $this->lUser(),
            ]);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = "Đã cập nhật nguồn vốn {$this->form['ma_nv']}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsFAGetDMNV::call([
                'pMa_cty' => $this->companyId(),
                'pMa_nv' => '',
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục nguồn vốn: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_nv' => $item->ma_nv ?? $item->MA_NV ?? '',
            'ten_nv' => $item->ten_nv ?? $item->TEN_NV ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
            'cdate' => $item->cdate ?? $item->CDATE ?? null,
            'cuser' => $item->cuser ?? $item->CUSER ?? '',
            'ldate' => $item->ldate ?? $item->LDATE ?? null,
            'luser' => $item->luser ?? $item->LUSER ?? '',
        ]);

        if ('' !== trim($this->search)) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_nv), $s)
                || str_contains(mb_strtolower((string) $it->ten_nv), $s))->values();
        }

        return view('catalog::fa.dict.fadmnv', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maNv): ?array
    {
        $rows = AsFAGetDMNV::call([
            'pMa_cty' => $this->companyId(),
            'pMa_nv' => $maNv,
            'pStruct' => '0',
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_nv'] ?? $arr['MA_NV'] ?? '') === $maNv) {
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
