<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\So\Dict;

use Diepxuan\Simba\StoredProcedures\AsSIGetDMHTTT;
use Illuminate\Contracts\Pagination\LengthAwarePaginator as LengthAwarePaginatorContract;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Task 208 — Danh mục hình thức thanh toán (SO).
 *
 * Menu 06.90.05 `SODMHTTT` — dùng chung bảng `SiDmHttt` + SP `asSIGetDMHTTT`
 * với PO (10.90.02 — task 068) và IN (14.90.32).
 *
 * SP Get có tham số `pModuleid` → SO lấy 7 dòng, PO lấy 6 dòng.
 */
class Sodmhttt extends Component
{
    use WithPagination;

    public string $search = '';

    protected int $perPage = 50;

    protected $queryString = ['search' => ['except' => '']];

    /** Module id lọc (SO/PO/IN) — override ở subclass. */
    protected string $moduleId = 'SO';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render(): View
    {
        return view('catalog::so.dict.sodmhttt', [
            'items' => $this->getItemsPaginated(),
            'moduleTitle' => $this->moduleTitle(),
            'moduleId' => $this->moduleId,
        ])->layout('catalog::layouts.app');
    }

    protected function moduleTitle(): string
    {
        return 'Hình thức thanh toán - Bán hàng';
    }

    protected function getItemsPaginated(): LengthAwarePaginatorContract
    {
        $results = AsSIGetDMHTTT::call([
            'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
            'pMa_httt' => '',
            'pModuleid' => $this->moduleId,
            'pStruct' => '0',
        ]);

        $results = $this->normalizeRows($results);

        if ('' !== $this->search) {
            $results = $this->filterSearchResults($results);
        }

        return $this->paginateCollection($results);
    }

    protected function normalizeRows(Collection $results): Collection
    {
        return $results->map(static fn ($item) => (object) [
            'ma_httt' => $item->ma_httt ?? $item->MA_HTTT ?? '',
            'ten_httt' => $item->ten_httt ?? $item->TEN_HTTT ?? '',
            'tk' => $item->tk ?? $item->TK ?? '',
            'tk_thue_gtgt_ban' => $item->tk_thue_gtgt_ban ?? $item->TK_THUE_GTGT_BAN ?? '',
            'tk_thue_gtgt_mua' => $item->tk_thue_gtgt_mua ?? $item->TK_THUE_GTGT_MUA ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
        ]);
    }

    protected function filterSearchResults(Collection $results): Collection
    {
        $search = mb_strtolower($this->search);

        return $results->filter(static function ($item) use ($search): bool {
            foreach ([$item->ma_httt, $item->ten_httt, $item->tk] as $field) {
                if (str_contains(mb_strtolower((string) $field), $search)) {
                    return true;
                }
            }

            return false;
        })->values();
    }

    protected function paginateCollection($items): LengthAwarePaginatorContract
    {
        $page = Paginator::resolveCurrentPage();
        $total = \count($items);
        $offset = ($page - 1) * $this->perPage;

        return new LengthAwarePaginator(
            collect($items)->slice($offset, $this->perPage)->values(),
            $total,
            $this->perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()],
        );
    }
}
