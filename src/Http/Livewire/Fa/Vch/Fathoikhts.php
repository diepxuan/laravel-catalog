<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Vch;

use Diepxuan\Simba\StoredProcedures\AsFaDelDungKH;
use Diepxuan\Simba\StoredProcedures\AsFaGetDungKH;
use Diepxuan\Simba\StoredProcedures\AsFaInsDungKH;
use Diepxuan\Simba\StoredProcedures\AsFaUpdDungKH;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 133 + 564 — FA: Tạm ngừng khấu hao tài sản (FAThoiKHTS), menu 20.10.14.
 *
 * Route: `fa.vch.fathoikhts` (metadata voucher, dll FAThoiKHTS,
 * `sysDictionaryComplexInfo` menuid 20.10.14 code_name **MA_THOIKHTS**
 * table **FADUNGKH**).
 *
 * 🔑 DLL `FAThoiKHTS.dll/.../frmFAThoiKHTS.cs`: `frmFAThoiKHTS : frmDMComplexView`
 * — **ẩn** `cmdChgCode`, `cmdPrint`, `cmdSearch`, `cboFilter`, `txtValue`,
 * `lblTen` → chỉ **Mới · Sửa · Xoá** (KHÔNG Đổi mã, KHÔNG In, KHÔNG tìm kiếm).
 * `frmFAThoiKHTSEdit` bind `ma_ts, ten_ts, ngay_dung_kh, Ngay_kh_lai, Dien_giai`.
 *
 * 🔑 SP (DLL DAO + `sysDAOInfo` table `FADUNGKH`):
 *  - `asFaGetDungKH` (1 `@pMa_cty`) → `Select d.ma_cty, d.ma_ts, d.ngay_dung_kh,
 *    d.ngay_kh_lai, d.dien_giai, d.cdate, d.cuser, d.ldate, d.luser from fadungkh d
 *    LEFT JOIN fadmts fa ...` → **cty 001 = 0 dòng**
 *  - `asFaInsDungKH` (7: `pMa_cty, pMa_ts, pNgay_dung_kh, pNgay_kh_lai, pDien_giai,
 *    pCUser, pRet`)
 *  - `asFaUpdDungKH` (7, key `pLUser`), `asFaDelDungKH` (4: `pMa_cty, pMa_Ts,
 *    pNgay_dung_kh, pRet`)
 *  - `asFAUpdThoiKHTS` (5: `pMa_cty, pMa_ts, pNgay_tkh, pUser, pRet`) — SP khác
 *    (FAThoiKHTS.dll DAO có `asFAChkThoiKHTS`; bảng `FADUNGKH` mới là nơi lưu)
 *  - khoá phức hợp **`(ma_cty, ma_ts, ngay_dung_kh)`**
 */
class Fathoikhts extends Component
{
    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = [
        'ma_ts' => '', 'ngay_dung_kh' => '', 'ngay_kh_lai' => '', 'dien_giai' => '',
    ];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $deleteRow = ['ma_ts' => '', 'ngay_dung_kh' => ''];

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = [
            'ma_ts' => '', 'ngay_dung_kh' => date('Y-m-d'), 'ngay_kh_lai' => '', 'dien_giai' => '',
        ];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maTs, string $ngayDungKh): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maTs, $ngayDungKh);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy tạm ngừng KH '.$maTs.'.';

            return;
        }

        $this->form = [
            'ma_ts' => (string) ($row['ma_ts'] ?? ''),
            'ngay_dung_kh' => $this->dateOnly($row['ngay_dung_kh'] ?? null),
            'ngay_kh_lai' => $this->dateOnly($row['ngay_kh_lai'] ?? null),
            'dien_giai' => (string) ($row['dien_giai'] ?? ''),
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
            'form.ma_ts' => ['required', 'string', 'max:20'],
            'form.ngay_dung_kh' => ['required', 'date'],
        ], [
            'form.ma_ts.required' => 'Mã tài sản không được rỗng.',
            'form.ngay_dung_kh.required' => 'Ngày dụng KH không được rỗng.',
        ]);

        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_ts' => trim((string) $this->form['ma_ts']),
            'pNgay_dung_kh' => trim((string) $this->form['ngay_dung_kh']),
            'pNgay_kh_lai' => trim((string) $this->form['ngay_kh_lai']),
            'pDien_giai' => trim((string) $this->form['dien_giai']),
            'pCUser' => $this->lUser(),
        ];
        if ($this->isEditing) {
            $payload['pLUser'] = $this->lUser();
        }

        try {
            $class = $this->isEditing ? AsFaUpdDungKH::class : AsFaInsDungKH::class;
            $res = $class::call($payload);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Lỗi SP pRet={$ret}.");
            }

            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật tạm ngừng KH {$payload['pMa_ts']}."
                : "Đã thêm tạm ngừng KH {$payload['pMa_ts']}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maTs, string $ngayDungKh): void
    {
        $this->deleteRow = ['ma_ts' => $maTs, 'ngay_dung_kh' => $ngayDungKh];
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
        if ('' === trim((string) ($this->deleteRow['ma_ts'] ?? ''))) {
            return;
        }

        try {
            $res = AsFaDelDungKH::call([
                'pMa_cty' => $this->companyId(),
                'pMa_Ts' => (string) $this->deleteRow['ma_ts'],
                'pNgay_dung_kh' => (string) $this->deleteRow['ngay_dung_kh'],
            ]);
            $ret = $res->first()->pRet ?? 0;
            if (0 !== (int) $ret) {
                throw new \RuntimeException("Không thể xóa (pRet={$ret}).");
            }

            $this->statusMessage = 'Đã xóa tạm ngừng KH '.$this->deleteRow['ma_ts'].'.';
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsFaGetDungKH::call([
                'pMa_cty' => $this->companyId(),
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được tạm ngừng khấu hao: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_cty' => $item->ma_cty ?? '',
            'ma_ts' => $item->ma_ts ?? '',
            'ten_ts' => $item->ten_ts ?? '',
            'ngay_dung_kh' => $item->ngay_dung_kh ?? null,
            'ngay_kh_lai' => $item->ngay_kh_lai ?? null,
            'dien_giai' => $item->dien_giai ?? '',
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        return view('catalog::fa.vch.fathoikhts', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maTs, string $ngayDungKh): ?array
    {
        $rows = AsFaGetDungKH::call(['pMa_cty' => $this->companyId()]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_ts'] ?? '') === $maTs
                && $this->dateOnly($arr['ngay_dung_kh'] ?? null) === $this->dateOnly($ngayDungKh)) {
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
