<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Si\Vch;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 361 — SI: Ngày đầu năm tài chính (SMFFY), menu 90.30.26.
 *
 * Route: `si.vch.smffy`.
 * Dữ liệu: bảng `SiSetup` (ngay_dntc, ngay_ks).
 * SP cập nhật (không gọi): `asSiUpd_Ngay_dntc` (pMa_cty, pNgay_dntc).
 *
 * Màn hình hiển thị cấu hình hiện tại + form cập nhật ngày đầu năm tài chính.
 */
class Smffy extends Component
{
    public ?string $pNgay_dntc = null;

    public ?string $pNgay_ks = null;

    public ?string $errorMessage = null;

    public ?string $successMessage = null;

    public function mount(): void
    {
        $this->loadSetup();
    }

    public function loadSetup(): void
    {
        try {
            $row = DB::connection('sqlsrv')->table('SiSetup')
                ->where('ma_cty', (string) \CatalogService::company()->id)
                ->first();
        } catch (\Throwable $e) {
            report($e);
            $row = null;
        }

        if (null !== $row) {
            $this->pNgay_dntc = isset($row->ngay_dntc) ? substr((string) $row->ngay_dntc, 0, 10) : null;
            $this->pNgay_ks = isset($row->ngay_ks) ? substr((string) $row->ngay_ks, 0, 10) : null;
        }
    }

    public function render(): View
    {
        return view('catalog::si.vch.smffy', [
            'ngayDntc' => $this->pNgay_dntc,
            'ngayKs' => $this->pNgay_ks,
        ])->layout('catalog::layouts.app');
    }
}
