<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Dict;

use Diepxuan\Simba\StoredProcedures\AsPOGetDmGiaMua;
use Illuminate\Contracts\Pagination\LengthAwarePaginator as LengthAwarePaginatorContract;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Task 431 — PO: Danh mục giá mua (PODMGIAMUA), menu 10.90.12.
 *
 * Route: `po.dict.podmgiamua`.
 *
 * SP `asPOGetDmGiaMua` (chỉ 1 tham số `pMa_cty`) → **13.858 dòng (cty 001)**
 * 12 dòng (cty 002), ~0,2s.
 *
 * Bảng `PODmGiaMua` — PK phức hợp `(ma_cty, ma_vt, ngay_ad, ma_nt)`.
 * Vì SP không có tham số lọc → lọc client-side + phân trang server-side
 * (LengthAwarePaginator, 50 dòng/trang).
 *
 * Cột: ma_cty, ma_vt, ten_vt, dvt, ngay_ad, ma_nt, gia_nt0, cdate, cuser,
 *      ldate, luser
 */
class Podmgiamua extends Component
{
    use WithPagination;

    public string $search = '';

    public string $maNt = '';

    protected int $perPage = 50;

    protected $queryString = [
        'search' => ['except' => ''],
        'maNt'   => ['except' => ''],
    ];

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedMaNt(): void
    {
        $this->resetPage();
    }

    public function render(): View
    {
        return view('catalog::po.dict.podmgiamua', [
            'items' => $this->getItemsPaginated(),
        ])->layout('catalog::layouts.app');
    }

    protected function getItemsPaginated(): LengthAwarePaginatorContract
    {
        try {
            $results = AsPOGetDmGiaMua::call([
                'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
            ]);
        } catch (\Throwable $e) {
            report($e);
            $results = collect();
        }

        $results = collect($results)->map(static fn ($item) => (object) [
            'ma_vt' => trim((string) ($item->ma_vt ?? '')),
            'ten_vt' => $item->ten_vt ?? '',
            'dvt' => $item->dvt ?? '',
            'ngay_ad' => isset($item->ngay_ad) ? substr((string) $item->ngay_ad, 0, 10) : '',
            'ma_nt' => $item->ma_nt ?? '',
            'gia_nt0' => $item->gia_nt0 ?? 0,
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);
            $results = $results->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_vt), $s)
                || str_contains(mb_strtolower((string) $it->ten_vt), $s))->values();
        }
        if ('' !== $this->maNt) {
            $nt = mb_strtolower($this->maNt);
            $results = $results->filter(static fn ($it) => mb_strtolower((string) $it->ma_nt) === $nt)->values();
        }

        return $this->paginateCollection($results);
    }

    protected function paginateCollection(Collection $items): LengthAwarePaginatorContract
    {
        $page = Paginator::resolveCurrentPage();
        $total = $items->count();
        $offset = ($page - 1) * $this->perPage;

        return new LengthAwarePaginator(
            $items->slice($offset, $this->perPage)->values(),
            $total,
            $this->perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()],
        );
    }
}
