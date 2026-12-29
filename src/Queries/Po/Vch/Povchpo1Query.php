<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Po\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Đọc **ĐƠN ĐẶT HÀNG MUA** `POVchPO1` — **READ-ONLY**, menu `10.10.05`.
 *
 * TẦNG DÙNG CHUNG — web `Po\Vch\Povchpo1` và API
 * `Api\V1\Po\Vch\Povchpo1Controller` đều đọc bảng `POPH1` + `POCT1`.
 *
 * ## ⚠️ SP `asPOGetPH1` NÉM LỖI — đọc bảng `POPH1`/`POCT1` trực tiếp
 *
 * SP báo `The active result for the query contains no fields` (bảng POPH1 rỗng
 * không trả cột — cùng bug task 127) → không dùng được. Màn hình đọc **trực tiếp
 * bảng `POPH1`** (1 dòng cty 001) + **`POCT1`** (2 dòng chi tiết).
 *
 * ## Dữ liệu thật (cty 001)
 *
 * | Bảng | Số dòng |
 * |---|---:|
 * | `POPH1` (header) | **1** |
 * | `POCT1` (chi tiết) | **2** |
 *
 * ## Master-detail
 *
 * `list()` → header; `findBySttRec()` → header theo `stt_rec`; `details()` →
 * chi tiết `POCT1` theo `stt_rec`.
 *
 * ## Chỉ đọc — web chỉ có bảng + ô tìm kiếm + chọn dòng.
 *
 * Nguồn dữ liệu: bảng `POPH1`, `POCT1`.
 */
final class Povchpo1Query
{
    use ResolvesCompany;

    /**
     * Danh sách đơn đặt hàng mua.
     *
     * @param array<string, mixed> $q     Bộ lọc từ request
     * @param null|string          $maCty
     *
     * @return Collection<int, object>
     */
    public function list(array $q = [], ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $query = DB::connection('sqlsrv')->table('POPH1')->where('ma_cty', $companyCode);

        if (isset($q['search']) && '' !== trim((string) $q['search'])) {
            $s = trim((string) $q['search']);
            $query->where(static function ($w) use ($s): void {
                $w->where('so_ct', 'like', "%{$s}%")
                    ->orWhere('ma_kh', 'like', "%{$s}%")
                    ->orWhere('dien_giai', 'like', "%{$s}%");
            });
        }

        // Task 593 — Tìm kiếm nâng cao (frmPOVchPO1Find + frmVoucherFind) 13 tiêu chí.
        $f = static fn (string $k): string => trim((string) ($q[$k] ?? ''));

        if ('' !== $f('ngay_ct1')) {
            $query->where('ngay_ct', '>=', $f('ngay_ct1'));
        }
        if ('' !== $f('ngay_ct2')) {
            $query->where('ngay_ct', '<=', $f('ngay_ct2').' 23:59:59');
        }

        if ('' !== $f('so_ct1') && '' !== $f('so_ct2')) {
            $query->whereBetween('so_ct', [$f('so_ct1'), $f('so_ct2')]);
        } elseif ('' !== $f('so_ct1')) {
            $query->where('so_ct', '>=', $f('so_ct1'));
        } elseif ('' !== $f('so_ct2')) {
            $query->where('so_ct', '<=', $f('so_ct2'));
        }

        if ('' !== $f('so_tien1') && '' !== $f('so_tien2')) {
            $query->whereBetween('t_tt_nt', [(float) $f('so_tien1'), (float) $f('so_tien2')]);
        } elseif ('' !== $f('so_tien1')) {
            $query->where('t_tt_nt', '>=', (float) $f('so_tien1'));
        } elseif ('' !== $f('so_tien2')) {
            $query->where('t_tt_nt', '<=', (float) $f('so_tien2'));
        }

        if ('' !== $f('ma_kh')) {
            $query->where('ma_kh', 'like', $f('ma_kh').'%');
        }
        if ('' !== $f('nguoi_gd')) {
            $query->where('nguoi_gd', 'like', '%'.$f('nguoi_gd').'%');
        }
        if ('' !== $f('dien_giai')) {
            $query->where('dien_giai', 'like', '%'.$f('dien_giai').'%');
        }

        // 7 tiêu chí "Thông tin chi tiết" — lọc trên POCT1 qua exists (giống web).
        foreach ([
            'ma_kho'  => 'ma_kho',
            'ma_vt'   => 'ma_vt',
            'ma_hd'   => 'ma_hd',
            'ma_bp'   => 'ma_bp',
            'ma_phi'  => 'ma_phi',
            'ma_spct' => 'ma_spct',
            'so_pdn'  => 'so_pdn',
        ] as $key => $col) {
            $val = $f($key);
            if ('' === $val) {
                continue;
            }
            $query->whereExists(static function ($sub) use ($col, $val, $companyCode): void {
                $sub->selectRaw('1')
                    ->from('POCT1 as ct')
                    ->whereColumn('ct.ma_cty', 'POPH1.ma_cty')
                    ->whereColumn('ct.stt_rec', 'POPH1.stt_rec')
                    ->where('ct.ma_cty', $companyCode)
                    ->where('ct.'.$col, 'like', $val.'%');
            });
        }

        return collect($query->orderByDesc('ngay_ct')->get());
    }

    /**
     * Một phiếu theo `stt_rec` — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findBySttRec(string $sttRec, ?string $maCty = null): ?object
    {
        $target = trim($sttRec);

        if ('' === $target) {
            return null;
        }

        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $row = DB::connection('sqlsrv')->table('POPH1')
            ->where('ma_cty', $companyCode)
            ->where('stt_rec', $target)
            ->first();

        return null === $row ? null : (object) $row;
    }

    /**
     * Chi tiết `POCT1` theo `stt_rec`.
     *
     * @return Collection<int, object>
     */
    public function details(string $sttRec, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        // Task 600: leftJoin Indmvt lấy ton_kho (giống web Povchpo1).
        // POCT1 không có ton_kho; SP asPOGetCT1 join Indmvt, wrapper AsPOGetCt1
        // từng lỗi $paramObj (đã fix PR #777) — đọc trực tiếp cho ổn định.
        return collect(
            DB::connection('sqlsrv')->table('POCT1 as c')
                ->where('c.ma_cty', $companyCode)
                ->where('c.stt_rec', trim($sttRec))
                ->leftJoin('Indmvt as v', function ($j): void {
                    $j->on('v.ma_cty', '=', 'c.ma_cty')->on('v.ma_vt', '=', 'c.ma_vt');
                })
                ->orderBy('c.stt_rec0')
                ->select('c.*', 'v.ton_kho as v_ton_kho')
                ->get()
                ->map(static function ($r): object {
                    if (!isset($r->ton_kho)) {
                        $r->ton_kho = $r->v_ton_kho ?? 0;
                    }

                    return $r;
                })
        );
    }

    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }
}
