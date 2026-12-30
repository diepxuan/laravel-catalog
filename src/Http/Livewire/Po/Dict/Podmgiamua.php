<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Dict;

use Diepxuan\Catalog\Queries\Po\Dict\PodmgiamuaQuery;
use Illuminate\Contracts\Pagination\LengthAwarePaginator as LengthAwarePaginatorContract;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Task 431 + 574 — PO: Danh mục giá mua `PoDmGiaMua` (menu 10.90.12).
 *
 * Trước (task 431): read-only 7 cột, có phân trang (13.858 dòng cty 001),
 * **KHÔNG CRUD** — `PodmgiamuaQuery` (tầng API) đã có `create/update/delete`
 * qua SP gốc nhưng UI chưa dùng.
 *
 * 🔑 SP (`sysDAOInfo` table `PODMGIAMUA`; wrapper thực tế `PodmgiamuaQuery` gọi):
 *  - đọc **`asPOGetDmGiaMua`** (1 `@pMa_cty`) — trả TOÀN BỘ, không tham số lọc →
 *    **13.858 dòng cty 001 / 12 dòng cty 002** → phải lọc client + phân trang
 *  - `asPOInsDmGiaMua` (7), `asPOUpdDmGiaMua` (7), `asPODelDmGiaMua` (5)
 *  - (DB còn có bộ tên `asPOGetDMGIAMUA/asPOInsDMGIAMUA/...` cùng chữ ký —
 *    `sysDAOInfo` trỏ về bộ này; wrapper Portal dùng bộ `...DmGiaMua`)
 *  - **PK phức hợp 4 cột**: `(ma_cty, ma_vt, ngay_ad, ma_nt)`
 *  - `sidmma` `PODMGIAMUA` có `ma_vt` (MA_VT) + `ma_nt` (MA_NT)
 *  - ⚠️ DLL `PODMGIAMUA.dll` **không có decompiled** → không có bằng chứng nút
 *    nào ẩn/hiện → port **Mới · Sửa · Xoá** (không Đổi mã, không In), ghi rõ
 *    trong task doc.
 */
class Podmgiamua extends Component
{
    use WithPagination;

    public string $search = '';

    public string $maNt = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    protected int $perPage = 50;

    protected $queryString = [
        'search' => ['except' => ''],
        'maNt'   => ['except' => ''],
    ];

    /** @var array<string,mixed> */
    public array $form = ['ma_vt' => '', 'ngay_ad' => '', 'ma_nt' => 'VND', 'gia_nt0' => 0];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $deleteRow = ['ma_vt' => '', 'ngay_ad' => '', 'ma_nt' => ''];

    public bool $showDeleteConfirm = false;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedMaNt(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = ['ma_vt' => '', 'ngay_ad' => date('Y-m-d'), 'ma_nt' => 'VND', 'gia_nt0' => 0];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maVt, string $ngayAd, string $maNt): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;

        /** @var PodmgiamuaQuery $query */
        $query = app(PodmgiamuaQuery::class);
        $row = $query->findByKey($maVt, $ngayAd, $maNt);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy giá mua '.$maVt.'.';

            return;
        }

        $arr = (array) $row;
        $this->form = [
            'ma_vt' => (string) ($arr['ma_vt'] ?? ''),
            'ngay_ad' => $this->dateOnly($arr['ngay_ad'] ?? null),
            'ma_nt' => (string) ($arr['ma_nt'] ?? ''),
            'gia_nt0' => (float) ($arr['gia_nt0'] ?? 0),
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
            'form.ma_vt' => ['required', 'string', 'max:20'],
            'form.ngay_ad' => ['required', 'date'],
            'form.ma_nt' => ['required', 'string', 'max:3'],
            'form.gia_nt0' => ['required', 'numeric'],
        ], [
            'form.ma_vt.required' => 'Mã vật tư không được rỗng.',
            'form.ngay_ad.required' => 'Ngày áp dụng không được rỗng.',
            'form.ma_nt.required' => 'Mã ngoại tệ không được rỗng.',
            'form.gia_nt0.required' => 'Giá mua không được rỗng.',
        ]);

        /** @var PodmgiamuaQuery $query */
        $query = app(PodmgiamuaQuery::class);

        try {
            $result = $this->isEditing
                ? $query->update((string) $this->form['ma_vt'], (string) $this->form['ngay_ad'], (string) $this->form['ma_nt'], $this->form, null, $this->lUser())
                : $query->create($this->form, null, $this->lUser());

            if (!($result['ok'] ?? false)) {
                $this->errorMessage = 'Không lưu được giá mua (pRet='.($result['ret'] ?? '?').').';

                return;
            }

            $this->statusMessage = $this->isEditing
                ? 'Đã cập nhật giá mua '.$result['ma_vt'].'.'
                : 'Đã thêm giá mua '.$result['ma_vt'].'.';
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maVt, string $ngayAd, string $maNt): void
    {
        $this->deleteRow = ['ma_vt' => $maVt, 'ngay_ad' => $ngayAd, 'ma_nt' => $maNt];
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
        if ('' === trim((string) ($this->deleteRow['ma_vt'] ?? ''))) {
            return;
        }

        try {
            /** @var PodmgiamuaQuery $query */
            $query = app(PodmgiamuaQuery::class);
            $query->delete(
                (string) $this->deleteRow['ma_vt'],
                (string) $this->deleteRow['ngay_ad'],
                (string) $this->deleteRow['ma_nt'],
            );

            $this->statusMessage = 'Đã xóa giá mua '.$this->deleteRow['ma_vt'].'.';
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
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
            /** @var PodmgiamuaQuery $query */
            $query = app(PodmgiamuaQuery::class);
            $results = $query->list(null, null);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $results = collect();
            $this->errorMessage = 'Không tải được danh mục giá mua: '.$e->getMessage();
        }

        $results = collect($results)->map(static fn ($item) => (object) [
            'ma_vt' => $item->ma_vt ?? '',
            'ten_vt' => $item->ten_vt ?? '',
            'dvt' => $item->dvt ?? '',
            'ngay_ad' => $item->ngay_ad ?? '',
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

    private function lUser(): string
    {
        try {
            return (string) (\CatalogService::simbaUser()->username ?? auth()->user()->name ?? 'SYSTEM');
        } catch (\Throwable) {
            return 'SYSTEM';
        }
    }
}
