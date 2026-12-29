<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Vch;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 065 — PO: Đơn đặt hàng mua (POVchPO1), menu 10.10.05.
 *
 * Route: `po.vch.povchpo1`.
 *
 * SP `asPOGetPH1` (pMa_cty, pStt_rec, pMa_ct, pStruct) **NÉM LỖI**
 * `The active result for the query contains no fields` (bảng POPH1 rỗng
 * KHÔNG trả cột — cùng bug task 127) → KHÔNG dùng được.
 *
 * → Màn hình đọc trực tiếp bảng `POPH1` (1 dòng cty 001) + `POCT1`
 *   (2 dòng chi tiết), đúng dữ liệu SP nhắm tới.
 */
class Povchpo1 extends Component
{
    public string $search = '';

    public ?string $selectedSttRec = null;

    public ?string $errorMessage = null;

    /**
     * Task 593 — hộp **Tìm kiếm** nâng cao theo `frmPOVchPO1Find : frmVoucherFind`
     * (ảnh `po1-tim-kiem.webp`): Thông tin chung (Chứng từ ngày từ/đến ngày,
     * Chứng từ số từ/đến số, Số tiền từ/đến, Mã khách hàng, Người giao dịch,
     * Diễn giải) + Thông tin chi tiết (Mã kho, Mã hàng, Hợp đồng, Bộ phận,
     * Mã phí, Mã SPCT, Số phiếu ĐN).
     * DLL: `txt<Field>` → cột `<field>` cùng tên; với `dien_giai` và `nguoi_gd`
     * dùng `like N'%..%'`, còn lại `like N'..%'` (lọc theo đầu chuỗi); chi tiết
     * lọc `exists (select 1 from POCT1 ... where <field> like ...)`.
     */
    public bool $showFilter = false;

    public string $pNgayCt1 = '';

    public string $pNgayCt2 = '';

    public string $pSoCt1 = '';

    public string $pSoCt2 = '';

    public string $pSoTien1 = '';

    public string $pSoTien2 = '';

    public string $pMaKh = '';

    public string $pNguoiGd = '';

    public string $pDienGiai = '';

    public string $pMaKho = '';

    public string $pMaVt = '';

    public string $pMaHd = '';

    public string $pMaBp = '';

    public string $pMaPhi = '';

    public string $pMaSpct = '';

    public string $pSoPdn = '';

    public function toggleFilter(): void
    {
        $this->showFilter = !$this->showFilter;
    }

    public function applyFilter(): void
    {
        $this->showFilter = false;
    }

    public function clearFilter(): void
    {
        foreach ([
            'pNgayCt1', 'pNgayCt2', 'pSoCt1', 'pSoCt2', 'pSoTien1', 'pSoTien2',
            'pMaKh', 'pNguoiGd', 'pDienGiai', 'pMaKho', 'pMaVt', 'pMaHd',
            'pMaBp', 'pMaPhi', 'pMaSpct', 'pSoPdn',
        ] as $field) {
            $this->{$field} = '';
        }

        $this->showFilter = false;
    }

    public function hasFilter(): bool
    {
        foreach ([
            'pNgayCt1', 'pNgayCt2', 'pSoCt1', 'pSoCt2', 'pSoTien1', 'pSoTien2',
            'pMaKh', 'pNguoiGd', 'pDienGiai', 'pMaKho', 'pMaVt', 'pMaHd',
            'pMaBp', 'pMaPhi', 'pMaSpct', 'pSoPdn',
        ] as $field) {
            if ('' !== trim($this->{$field})) {
                return true;
            }
        }

        return false;
    }

    public function render(): View
    {
        try {
            $maCty = (string) \CatalogService::company()->id;
            $q = DB::connection('sqlsrv')->table('POPH1')->where('ma_cty', $maCty);
            if ('' !== $this->search) {
                $s = $this->search;
                $q->where(static function ($w) use ($s): void {
                    $w->where('so_ct', 'like', "%{$s}%")
                        ->orWhere('ma_kh', 'like', "%{$s}%")
                        ->orWhere('dien_giai', 'like', "%{$s}%");
                });
            }

            // Task 593 — Tìm kiếm nâng cao (frmPOVchPO1Find + frmVoucherFind).
            if ('' !== trim($this->pNgayCt1)) {
                $q->where('ngay_ct', '>=', $this->pNgayCt1);
            }
            if ('' !== trim($this->pNgayCt2)) {
                $q->where('ngay_ct', '<=', $this->pNgayCt2.' 23:59:59');
            }
            if ('' !== trim($this->pSoCt1) && '' !== trim($this->pSoCt2)) {
                $q->whereBetween('so_ct', [trim($this->pSoCt1), trim($this->pSoCt2)]);
            } elseif ('' !== trim($this->pSoCt1)) {
                $q->where('so_ct', '>=', trim($this->pSoCt1));
            } elseif ('' !== trim($this->pSoCt2)) {
                $q->where('so_ct', '<=', trim($this->pSoCt2));
            }
            if ('' !== trim($this->pSoTien1) && '' !== trim($this->pSoTien2)) {
                $q->whereBetween('t_tt_nt', [(float) $this->pSoTien1, (float) $this->pSoTien2]);
            } elseif ('' !== trim($this->pSoTien1)) {
                $q->where('t_tt_nt', '>=', (float) $this->pSoTien1);
            } elseif ('' !== trim($this->pSoTien2)) {
                $q->where('t_tt_nt', '<=', (float) $this->pSoTien2);
            }
            if ('' !== trim($this->pMaKh)) {
                $q->where('ma_kh', 'like', trim($this->pMaKh).'%');
            }
            if ('' !== trim($this->pNguoiGd)) {
                $q->where('nguoi_gd', 'like', '%'.trim($this->pNguoiGd).'%');
            }
            if ('' !== trim($this->pDienGiai)) {
                $q->where('dien_giai', 'like', '%'.trim($this->pDienGiai).'%');
            }

            // Thông tin chi tiết — lọc trên POCT1 (exists).
            $detailFields = [
                'ma_kho' => $this->pMaKho,
                'ma_vt' => $this->pMaVt,
                'ma_hd' => $this->pMaHd,
                'ma_bp' => $this->pMaBp,
                'ma_phi' => $this->pMaPhi,
                'ma_spct' => $this->pMaSpct,
                'so_pdn' => $this->pSoPdn,
            ];
            foreach ($detailFields as $col => $val) {
                $val = trim((string) $val);
                if ('' === $val) {
                    continue;
                }
                $q->whereExists(static function ($sub) use ($col, $val, $maCty): void {
                    $sub->selectRaw('1')
                        ->from('POCT1 as ct')
                        ->whereColumn('ct.ma_cty', 'POPH1.ma_cty')
                        ->whereColumn('ct.stt_rec', 'POPH1.stt_rec')
                        ->where('ct.ma_cty', $maCty)
                        ->where('ct.'.$col, 'like', $val.'%');
                });
            }

            $rows = $q->orderByDesc('ngay_ct')->get();
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được đơn đặt hàng: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($r) => (object) [
            'stt_rec' => $r->stt_rec ?? '',
            'ma_ct' => $r->ma_ct ?? 'PO1',
            'so_ct' => $r->so_ct ?? '',
            'ngay_ct' => isset($r->ngay_ct) ? substr((string) $r->ngay_ct, 0, 10) : '',
            'ma_kh' => $r->ma_kh ?? '',
            'nguoi_gd' => $r->nguoi_gd ?? '',
            'dien_giai' => $r->dien_giai ?? '',
            'ma_nt' => $r->ma_nt ?? '',
            't_tien0' => $r->t_tien0 ?? 0,
            't_thue' => $r->t_thue ?? 0,
            't_tt' => $r->t_tt ?? 0,
        ]);

        // Chi tiết của chứng từ đang chọn (mặc định chứng từ đầu tiên)
        $chiTiet = collect();
        $sttRec = $this->selectedSttRec ?: ($items->first()->stt_rec ?? null);
        if (null !== $sttRec && '' !== $sttRec) {
            try {
                // Task 600 — ảnh `po1-don-hang-mua.webp` có lưới chi tiết **16 cột**:
                // Mã hàng, Tên hàng, Đvt, Kho, Vị trí, Tồn, Số lượng, Đơn giá VND,
                // Thành tiền VND, %VAT, VAT VND, Bộ phận, Phí, SPCT, Lô, Hợp đồng.
                // `asPOGetCT1` trả đủ các cột này (ton_kho từ Indmvt, ten_kho/ten_vitri/
                // ten_lo/ten_bp/ten_phi/ten_spct/ten_hd join sẵn). Ở đây đọc bảng POCT1
                // + join Indmvt để có ton_kho (wrapper `AsPOGetCt1` chưa dùng được do bug
                // `$paramObj` chưa khởi tạo — đã fix ở PR #777 task 584).
                $chiTiet = DB::connection('sqlsrv')->table('POCT1 as c')
                    ->where('c.ma_cty', (string) \CatalogService::company()->id)
                    ->where('c.stt_rec', $sttRec)
                    ->leftJoin('Indmvt as v', function ($j) {
                        $j->on('v.ma_cty', '=', 'c.ma_cty')->on('v.ma_vt', '=', 'c.ma_vt');
                    })
                    ->orderBy('c.stt_rec0')
                    ->select('c.*', 'v.ton_kho as v_ton_kho')
                    ->get()
                    ->map(static fn ($r) => (object) [
                        'stt_rec0' => $r->stt_rec0 ?? '',
                        'ma_vt' => $r->ma_vt ?? '',
                        'ten_vt' => $r->ten_vt ?? '',
                        'dvt' => $r->dvt ?? '',
                        'ma_kho' => $r->ma_kho ?? '',
                        'ma_vitri' => $r->ma_vitri ?? '',
                        'ton_kho' => $r->v_ton_kho ?? 0,
                        'so_luong' => $r->so_luong ?? 0,
                        'gia_nt0' => $r->gia_nt0 ?? 0,
                        'gia0' => $r->gia0 ?? 0,
                        'tien0' => $r->tien0 ?? 0,
                        'ts_gtgt' => $r->ts_gtgt ?? 0,
                        'thue_gtgt' => $r->thue_gtgt ?? 0,
                        'ma_bp' => $r->ma_bp ?? '',
                        'ma_phi' => $r->ma_phi ?? '',
                        'ma_spct' => $r->ma_spct ?? '',
                        'ma_lo' => $r->ma_lo ?? '',
                        'ma_hd' => $r->ma_hd ?? '',
                    ]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return view('catalog::po.vch.povchpo1', [
            'items' => $items,
            'total' => $items->count(),
            'chiTiet' => $chiTiet,
            'hasFilter' => $this->hasFilter(),
        ])->layout('catalog::layouts.app');
    }

    public function selectVoucher(string $sttRec): void
    {
        $this->selectedSttRec = $sttRec;
    }
}
