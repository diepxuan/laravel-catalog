<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Dict;

use Diepxuan\Simba\StoredProcedures\AsSODeldmgiaban;
use Diepxuan\Simba\StoredProcedures\AsSOGetdmgiaban;
use Diepxuan\Simba\StoredProcedures\AsSOInsDMgiaban;
use Diepxuan\Simba\StoredProcedures\AsSOUpddmgiaban;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 053 + 559 — SO: Danh mục giá bán `SoDmGiaBan` (menu 06.90.29).
 *
 * Route: `so.dict.sodmgiaban` (metadata source_type dictionary, dll SODMGIABAN).
 *
 * Ảnh SimbaERP (`sodmgiaban-gia-ban.webp`): lưới **8 cột** (Ngày áp dụng,
 * Mã hàng, Tên hàng, Giá, Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối)
 * + **Mới/Sửa/Xoá/Đổi mã/In** — nhưng DLL `frmSODMGIABAN : frmDMComplexView`
 * **`cmdChgCode.Enabled = false`** → nút Đổi mã **bị disable**, không port.
 *
 * SP (sysDAOInfo table `SODMGIABAN`):
 *  - đọc **`asSOGetdmgiaban`** (1 `@pMa_cty`) →
 *    `SELECT a.ma_cty, a.ma_vt, b.ten_vt, b.dvt, a.ngay_ad, a.ma_nt, a.gia_nt2,
 *     a.cdate, a.cuser, a.ldate, a.luser FROM sodmgiaban a LEFT JOIN InDmVt b ...`
 *    → **cty 001 = 0 dòng** (bảng rỗng — task 053 trước kết luận BLOCKED)
 *  - `asSOInsDMgiaban` (7 → `pMa_cty, pMa_vt, pNgay_ad, pMa_nt, pGia_nt2, pLUser, pRet`)
 *  - `asSOUpddmgiaban` (7 — cùng key)
 *  - `asSODeldmgiaban` (5 → `pMa_cty, pMa_vt, pNgay_ad, pMa_nt, pRet`)
 *  - khoá phức hợp `(ma_cty, ma_vt, ngay_ad, ma_nt)`
 *  - `sidmma` `MA_VT` có `sodmgiaban.ma_vt`, `PODmGiaMua.ma_vt`
 */
class Sodmgiaban extends Component
{
    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = [
        'ma_vt' => '', 'ngay_ad' => '', 'ma_nt' => 'VND', 'gia_nt2' => 0,
    ];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $deleteRow = ['ma_vt' => '', 'ngay_ad' => '', 'ma_nt' => ''];

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = ['ma_vt' => '', 'ngay_ad' => date('Y-m-d'), 'ma_nt' => 'VND', 'gia_nt2' => 0];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maVt, string $ngayAd, string $maNt): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maVt, $ngayAd, $maNt);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy giá bán '.$maVt.'.';

            return;
        }

        $this->form = [
            'ma_vt' => (string) ($row['ma_vt'] ?? ''),
            'ngay_ad' => $this->dateOnly($row['ngay_ad'] ?? null),
            'ma_nt' => (string) ($row['ma_nt'] ?? ''),
            'gia_nt2' => (float) ($row['gia_nt2'] ?? 0),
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
            'form.gia_nt2' => ['required', 'numeric'],
        ], [
            'form.ma_vt.required' => 'Mã hàng không được rỗng.',
            'form.ngay_ad.required' => 'Ngày áp dụng không được rỗng.',
            'form.ma_nt.required' => 'Mã ngoại tệ không được rỗng.',
            'form.gia_nt2.required' => 'Giá không được rỗng.',
        ]);

        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_vt' => trim((string) $this->form['ma_vt']),
            'pNgay_ad' => trim((string) $this->form['ngay_ad']),
            'pMa_nt' => trim((string) $this->form['ma_nt']),
            'pGia_nt2' => (float) $this->form['gia_nt2'],
            'pLUser' => $this->lUser(),
        ];

        try {
            $class = $this->isEditing ? AsSOUpddmgiaban::class : AsSOInsDMgiaban::class;
            $res = $class::call($payload);
            $ret = $res->first()->pRet ?? null;
            if (null !== $ret && 0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật giá bán {$payload['pMa_vt']}."
                : "Đã thêm giá bán {$payload['pMa_vt']}.";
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
            $res = AsSODeldmgiaban::call([
                'pMa_cty' => $this->companyId(),
                'pMa_vt' => (string) $this->deleteRow['ma_vt'],
                'pNgay_ad' => (string) $this->deleteRow['ngay_ad'],
                'pMa_nt' => (string) $this->deleteRow['ma_nt'],
            ]);
            $ret = $res->first()->pRet ?? null;
            if (null !== $ret && 0 !== (int) $ret) {
                throw new \RuntimeException("Không thể xóa (pRet={$ret}).");
            }

            $this->statusMessage = 'Đã xóa giá bán '.$this->deleteRow['ma_vt'].'.';
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsSOGetdmgiaban::call([
                'pMa_cty' => $this->companyId(),
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục giá bán: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_cty' => $item->ma_cty ?? '',
            'ma_vt' => $item->ma_vt ?? '',
            'ten_vt' => $item->ten_vt ?? '',
            'dvt' => $item->dvt ?? '',
            'ngay_ad' => $item->ngay_ad ?? null,
            'ma_nt' => $item->ma_nt ?? '',
            'gia_nt2' => (float) ($item->gia_nt2 ?? 0),
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        return view('catalog::so.dict.sodmgiaban', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maVt, string $ngayAd, string $maNt): ?array
    {
        $rows = AsSOGetdmgiaban::call(['pMa_cty' => $this->companyId()]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_vt'] ?? '') === $maVt
                && $this->dateOnly($arr['ngay_ad'] ?? null) === $this->dateOnly($ngayAd)
                && (string) ($arr['ma_nt'] ?? '') === $maNt) {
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
