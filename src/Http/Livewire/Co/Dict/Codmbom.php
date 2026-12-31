<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Co\Dict;

use Diepxuan\Simba\StoredProcedures\AsCOGetDMCoBomCT;
use Diepxuan\Simba\StoredProcedures\AsCOGetDMCoBomPH;
use Diepxuan\Simba\StoredProcedures\ProcedureCaller;
use Diepxuan\Simba\SModel\SModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator as LengthAwarePaginatorContract;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Task 039 + 546 — CO: Định mức sản phẩm (CODMBOM), menu 18.90.11.
 *
 * Ảnh SimbaERP (`codmbom-dinh-muc-san-pham.webp`): master-detail —
 *  - Trái: "Danh mục sản phẩm" (Mã SP, Tên sản phẩm)
 *  - Phải: "Thông tin chung" (Mã sản phẩm, Tên sản phẩm, Ngày bắt đầu,
 *    Ngày kết thúc, Đơn giá lương, Ghi chú) + "Chi tiết" (Mã vật tư, Tên vật tư,
 *    Số lượng, Vật tư chính + Thêm/Xóa + lưới)
 *  - Nút **Mới / Sửa / Xoá / Thoát**
 *
 * SP (sysDAOInfo `CoDmBomPh` / `CoDmBomCt`):
 *  - `asCOGetDMCoBomPH` (2: `pMa_cty, pma_spct`) → **8 dòng cty 001**
 *  - `asCOGetDMCoBomCT` (3: `+ pMa_vt`) → **22 dòng cty 001**
 *  - `asCOInsDMCoBomPH` (8), `asCOUpdDMCoBomPH` (8), `asCODelDMCoBomPH` (3)
 *  - `asCOInsDMCoBomCT` (7), `asCODelDMCoBomCT` (4)
 */
class Codmbom extends Component
{
    use WithPagination;

    public string $search = '';

    public ?string $selectedMaSpct = null;

    protected int $perPage = 50;

    protected $queryString = ['search' => ['except' => ''], 'selectedMaSpct' => ['except' => null]];

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = [
        'ma_spct' => '',
        'ten_spct' => '',
        'ngay1' => '',
        'ngay2' => '',
        'don_gia_luong' => 0,
        'ghi_chu' => '',
    ];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var list<array<string,mixed>> */
    public array $detailRows = [];

    public string $newMa_vt = '';

    public string $newSo_luong = '1';

    public bool $newVt_chinh = false;

    public ?string $deleteMaSpct = null;

    public bool $showDeleteConfirm = false;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function selectBom(string $maSpct): void
    {
        $this->selectedMaSpct = $maSpct;
        $this->detailRows = $this->loadDetails($maSpct);
        $this->newMa_vt = '';
        $this->newSo_luong = '1';
        $this->newVt_chinh = false;
    }

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = [
            'ma_spct' => '',
            'ten_spct' => '',
            'ngay1' => now()->startOfYear()->toDateString(),
            'ngay2' => now()->endOfYear()->toDateString(),
            'don_gia_luong' => 0,
            'ghi_chu' => '',
        ];
        $this->detailRows = [];
        $this->newMa_vt = '';
        $this->newSo_luong = '1';
        $this->newVt_chinh = false;
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maSpct): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;

        $rows = AsCOGetDMCoBomPH::call([
            'pMa_cty' => $this->companyId(),
            'pma_spct' => $maSpct,
        ]);
        $row = null;
        foreach ($rows as $r) {
            $arr = (array) $r;
            if ((string) ($arr['ma_spct'] ?? '') === $maSpct) {
                $row = $arr;
                break;
            }
        }

        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy định mức sản phẩm '.$maSpct.'.';

            return;
        }

        $this->form = [
            'ma_spct' => (string) ($row['ma_spct'] ?? ''),
            'ten_spct' => (string) ($row['ten_spct'] ?? ''),
            'ngay1' => isset($row['ngay1']) ? substr((string) $row['ngay1'], 0, 10) : '',
            'ngay2' => isset($row['ngay2']) ? substr((string) $row['ngay2'], 0, 10) : '',
            'don_gia_luong' => (float) ($row['don_gia_luong'] ?? 0),
            'ghi_chu' => (string) ($row['ghi_chu'] ?? ''),
        ];
        $this->detailRows = $this->loadDetails($maSpct);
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
            'form.ma_spct' => ['required', 'string', 'max:20'],
            'form.ten_spct' => ['required', 'string', 'max:255'],
            'form.ngay1' => ['nullable', 'date'],
            'form.ngay2' => ['nullable', 'date'],
            'form.don_gia_luong' => ['nullable', 'numeric'],
        ], [
            'form.ma_spct.required' => 'Mã sản phẩm không được rỗng.',
            'form.ten_spct.required' => 'Tên sản phẩm không được rỗng.',
        ]);

        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_spct' => trim((string) $this->form['ma_spct']),
            'pNgay1' => (string) $this->form['ngay1'],
            'pNgay2' => (string) $this->form['ngay2'],
            'pDon_gia_luong' => (float) $this->form['don_gia_luong'],
            'pGhi_chu' => trim((string) $this->form['ghi_chu']),
            'pUser' => $this->lUser(),
        ];

        try {
            if ($this->isEditing) {
                ProcedureCaller::call('asCOUpdDMCoBomPH', $payload, (new SModel())->getConnectionName());
                $this->statusMessage = 'Đã cập nhật định mức sản phẩm '.$payload['pMa_spct'].'.';
            } else {
                ProcedureCaller::call('asCOInsDMCoBomPH', $payload, (new SModel())->getConnectionName());
                $this->statusMessage = 'Đã thêm định mức sản phẩm '.$payload['pMa_spct'].'.';
            }

            // Ghi các dòng detail bản nháp
            foreach ($this->detailRows as $detail) {
                $maVt = trim((string) ($detail['ma_vt'] ?? ''));
                if ('' === $maVt) {
                    continue;
                }
                ProcedureCaller::call('asCOInsDMCoBomCT', [
                    'pMa_cty' => $this->companyId(),
                    'pMa_spct' => $payload['pMa_spct'],
                    'pMa_vt' => $maVt,
                    'pvt_chinh' => (bool) ($detail['vt_chinh'] ?? false),
                    'pSo_luong' => (float) ($detail['so_luong'] ?? 0),
                    'pUser' => $this->lUser(),
                ], (new SModel())->getConnectionName());
            }

            $this->selectedMaSpct = $payload['pMa_spct'];
            $this->showForm = false;
            $this->detailRows = $this->loadDetails($payload['pMa_spct']);
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function addDetailRow(): void
    {
        $this->errorMessage = null;
        $maVt = trim($this->newMa_vt);
        if ('' === $maVt) {
            $this->errorMessage = 'Mã vật tư không được rỗng.';

            return;
        }

        if ($this->isEditing && '' !== (string) $this->form['ma_spct']) {
            try {
                ProcedureCaller::call('asCOInsDMCoBomCT', [
                    'pMa_cty' => $this->companyId(),
                    'pMa_spct' => (string) $this->form['ma_spct'],
                    'pMa_vt' => $maVt,
                    'pvt_chinh' => (bool) $this->newVt_chinh,
                    'pSo_luong' => (float) $this->newSo_luong,
                    'pUser' => $this->lUser(),
                ], (new SModel())->getConnectionName());
                $this->detailRows = $this->loadDetails((string) $this->form['ma_spct']);
                $this->statusMessage = "Đã thêm vật tư {$maVt}.";
            } catch (\Throwable $e) {
                $this->errorMessage = $e->getMessage();
            }
        } else {
            $this->detailRows[] = [
                'ma_vt' => $maVt,
                'ten_vt' => '',
                'so_luong' => (float) $this->newSo_luong,
                'vt_chinh' => (bool) $this->newVt_chinh,
            ];
        }

        $this->newMa_vt = '';
        $this->newSo_luong = '1';
        $this->newVt_chinh = false;
    }

    public function removeDetailRow(int $index): void
    {
        if (!isset($this->detailRows[$index])) {
            return;
        }

        $row = $this->detailRows[$index];
        $maVt = trim((string) ($row['ma_vt'] ?? ''));

        if ($this->isEditing && '' !== (string) $this->form['ma_spct'] && '' !== $maVt) {
            try {
                ProcedureCaller::call('asCODelDMCoBomCT', [
                    'pMa_cty' => $this->companyId(),
                    'pMa_spct' => (string) $this->form['ma_spct'],
                    'pMa_vt' => $maVt,
                ], (new SModel())->getConnectionName());
                $this->detailRows = $this->loadDetails((string) $this->form['ma_spct']);
                $this->statusMessage = "Đã xóa vật tư {$maVt}.";

                return;
            } catch (\Throwable $e) {
                $this->errorMessage = $e->getMessage();
            }
        }

        unset($this->detailRows[$index]);
        $this->detailRows = array_values($this->detailRows);
    }

    public function confirmDelete(string $maSpct): void
    {
        $this->deleteMaSpct = $maSpct;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteMaSpct = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteMaSpct || '' === trim($this->deleteMaSpct)) {
            return;
        }

        try {
            ProcedureCaller::call('asCODelDMCoBomPH', [
                'pMa_cty' => $this->companyId(),
                'pMa_spct' => $this->deleteMaSpct,
            ], (new SModel())->getConnectionName());
            $this->statusMessage = 'Đã xóa định mức sản phẩm '.$this->deleteMaSpct.'.';
            if ($this->selectedMaSpct === $this->deleteMaSpct) {
                $this->selectedMaSpct = null;
                $this->detailRows = [];
            }
            $this->deleteMaSpct = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        return view('catalog::co.dict.codmbom', [
            'headers' => $this->getHeadersPaginated(),
            'details' => $this->getDetails(),
        ])->layout('catalog::layouts.app');
    }

    protected function getHeadersPaginated(): LengthAwarePaginatorContract
    {
        $rows = AsCOGetDMCoBomPH::call(['pMa_cty' => $this->companyId(), 'pma_spct' => '']);
        $rows = $rows->map(static fn ($item) => (object) [
            'ma_spct' => $item->ma_spct ?? $item->MA_SPCT ?? '',
            'ten_spct' => $item->ten_spct ?? $item->TEN_SPCT ?? '',
            'ngay1' => $item->ngay1 ?? $item->NGAY1 ?? null,
            'ngay2' => $item->ngay2 ?? $item->NGAY2 ?? null,
            'don_gia_luong' => (float) ($item->don_gia_luong ?? $item->DON_GIA_LUONG ?? 0),
            'ghi_chu' => $item->ghi_chu ?? $item->GHI_CHU ?? '',
        ]);

        if ('' !== $this->search) {
            $search = mb_strtolower($this->search);
            $rows = $rows->filter(static fn ($item) => str_contains(mb_strtolower((string) $item->ma_spct), $search) || str_contains(mb_strtolower((string) $item->ten_spct), $search))->values();
        }

        return $this->paginateCollection($rows);
    }

    protected function getDetails(): Collection
    {
        if (!$this->selectedMaSpct) {
            return collect();
        }

        return collect($this->loadDetails($this->selectedMaSpct))->map(static fn (array $d): object => (object) $d);
    }

    /** @return list<array<string,mixed>> */
    private function loadDetails(string $maSpct): array
    {
        try {
            $rows = AsCOGetDMCoBomCT::call([
                'pMa_cty' => $this->companyId(),
                'pma_spct' => $maSpct,
                'pMa_vt' => '',
            ]);
        } catch (\Throwable) {
            return [];
        }

        $out = [];
        foreach ($rows as $item) {
            $arr = (array) $item;
            $out[] = [
                'ma_vt' => (string) ($arr['ma_vt'] ?? $arr['MA_VT'] ?? ''),
                'ten_vt' => (string) ($arr['ten_vt'] ?? $arr['TEN_VT'] ?? ''),
                'so_luong' => (float) ($arr['so_luong'] ?? $arr['SO_LUONG'] ?? 0),
                'vt_chinh' => (bool) ($arr['vt_chinh'] ?? $arr['VT_CHINH'] ?? false),
            ];
        }

        return $out;
    }

    protected function paginateCollection($items): LengthAwarePaginatorContract
    {
        $page = Paginator::resolveCurrentPage();
        $total = \count($items);

        return new LengthAwarePaginator(collect($items)->slice(($page - 1) * $this->perPage, $this->perPage)->values(), $total, $this->perPage, $page, ['path' => request()->url(), 'query' => request()->query()]);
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
