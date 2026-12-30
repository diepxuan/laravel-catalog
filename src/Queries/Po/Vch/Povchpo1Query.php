<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Po\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGetSttRec;
use Diepxuan\Simba\StoredProcedures\AsPOInsCT1;
use Diepxuan\Simba\StoredProcedures\AsPOInsPH1;
use Diepxuan\Simba\StoredProcedures\AsPODelCT1;
use Diepxuan\Simba\StoredProcedures\AsPODelPH1;
use Diepxuan\Simba\StoredProcedures\AsPOUpdPH1;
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

    /**
     * @return list<string>
     */
    public function columns(Collection $rows): array
    {
        $first = $rows->first();

        return null === $first ? [] : array_keys(\is_array($first) ? $first : get_object_vars($first));
    }

    /**
     * Xoá chi tiết đơn hàng (asPODelCT1) — task 583.
     */
    public function deleteDetails(string $sttRec, ?string $maCty = null): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        AsPODelCT1::call(['pMa_cty' => $companyCode, 'pStt_rec' => trim($sttRec)]);

        return true;
    }

    /**
     * Chèn 1 dòng chi tiết PO1 (asPOInsCT1) — task 583.
     *
     * @param array<string, mixed> $row
     */
    public function insertDetail(string $sttRec, int $index, array $row, ?string $maCty = null): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $maVt = trim((string) ($row['ma_vt'] ?? ''));
        if ('' === $maVt) {
            return false;
        }

        $soLuong = (float) ($row['so_luong'] ?? 0);
        $gia = (float) ($row['gia'] ?? $row['gia_nt0'] ?? 0);
        $tien = $soLuong * $gia;
        $ts = (float) ($row['ts_gtgt'] ?? 0);
        $thue = $tien * $ts / 100;

        $ret = $this->retOf(AsPOInsCT1::call([
            'pMa_cty'       => $companyCode,
            'pStt_rec'      => trim($sttRec),
            'pStt_rec0'     => sprintf('%03d', $index + 1),
            'pStt_rec_pdn'  => '',
            'pStt_rec0_pdn' => '',
            'pSo_pdn'       => '',
            'pMa_vt'        => $maVt,
            'pTen_vt'       => trim((string) ($row['ten_vt'] ?? '')),
            'pTk_vt'        => '',
            'pTk_thue'      => '',
            'pMa_kho'       => trim((string) ($row['ma_kho'] ?? '')),
            'pMa_vitri'     => trim((string) ($row['ma_vitri'] ?? '')),
            'pSo_luong'     => $soLuong,
            'pDvt'          => trim((string) ($row['dvt'] ?? '')),
            'pSo_luong_qd'  => $soLuong,
            'pGia_nt0'      => $gia,
            'pGia0'         => $gia,
            'pTien_nt0'     => $tien,
            'pTien0'        => $tien,
            'pTs_gtgt'      => $ts,
            'pThue_gtgt_nt' => $thue,
            'pThue_gtgt'    => $thue,
            'pTt_nt'        => $tien + $thue,
            'pTt'           => $tien + $thue,
            'pMa_lo'        => trim((string) ($row['ma_lo'] ?? '')),
            'pMa_bp'        => trim((string) ($row['ma_bp'] ?? '')),
            'pMa_hd'        => '',
            'pMa_phi'       => trim((string) ($row['ma_phi'] ?? '')),
            'pMa_spct'      => trim((string) ($row['ma_spct'] ?? '')),
        ]));

        if (0 !== $ret) {
            throw new \RuntimeException('Lỗi lưu chi tiết PO1 dòng '.($index + 1)." (pRet={$ret}).");
        }

        return true;
    }

    /**
     * Lưu đơn đặt hàng PO1 (tạo/sửa) header + chi tiết — task 583.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,stt_rec:string,ret:int}
     */
    public function saveHeader(array $data, ?string $sttRec = null, ?string $maCty = null, string $user = ''): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $maKh = trim((string) ($data['ma_kh'] ?? ''));
        if ('' === $maKh) {
            throw new \InvalidArgumentException('Thiếu `ma_kh`.');
        }
        $ngayCt = trim((string) ($data['ngay_ct'] ?? ''));
        if ('' === $ngayCt) {
            throw new \InvalidArgumentException('Thiếu `ngay_ct`.');
        }

        if (null === $sttRec || '' === $sttRec) {
            $stt = AsGetSttRec::call(['pMa_cty' => $companyCode, 'pMa_ct' => 'PO1']);
            $first = $stt->first();
            $sttRec = (string) (is_array($first) ? ($first['pStt_rec'] ?? '') : ($first->pStt_rec ?? ''));
            if ('' === $sttRec) {
                throw new \RuntimeException('Không sinh được stt_rec cho PO1.');
            }
            $isEdit = false;
        } else {
            $isEdit = true;
        }

        $payload = [
            'pMa_cty'      => $companyCode,
            'pStt_rec'     => $sttRec,
            'pMa_ct'       => 'PO1',
            'pMa_kh'       => $maKh,
            'pNguoi_gd'    => trim((string) ($data['nguoi_gd'] ?? '')),
            'pDien_giai'   => trim((string) ($data['dien_giai'] ?? '')),
            'pSo_ct'       => trim((string) ($data['so_ct'] ?? '')),
            'pNgay_ct'     => $ngayCt,
            'pNgay_lct'    => trim((string) ($data['ngay_lct'] ?? '')) !== '' ? $data['ngay_lct'] : $ngayCt,
            'pMa_tt_po'    => trim((string) ($data['ma_tt_po'] ?? '')),
            'pHan_ck'      => 0,
            'pTl_ck'       => 0,
            'pHan_tt'      => 0,
            'pLs_qh'       => 0,
            'pMa_nt'       => trim((string) ($data['ma_nt'] ?? '')) !== '' ? trim((string) $data['ma_nt']) : 'VND',
            'pTy_gia'      => ((float) ($data['ty_gia'] ?? 0)) > 0 ? (float) $data['ty_gia'] : 1,
            'pT_tien_nt0'  => (float) ($data['t_tien_nt0'] ?? 0),
            'pT_tien0'     => (float) ($data['t_tien0'] ?? 0),
            'pT_thue'      => (float) ($data['t_thue'] ?? 0),
            'pT_thue_nt'   => (float) ($data['t_thue_nt'] ?? 0),
            'pT_tt'        => (float) ($data['t_tt'] ?? 0),
            'pT_tt_nt'     => (float) ($data['t_tt_nt'] ?? 0),
            'pT_so_luong'  => (float) ($data['t_so_luong'] ?? 0),
            'pSua_tien'    => false,
            'pSua_tt'      => false,
            'pPost2gl'     => false,
            'pTrang_thai'  => trim((string) ($data['trang_thai'] ?? '')) !== '' ? $data['trang_thai'] : '0',
            'pLUser'       => $user,
        ];

        DB::beginTransaction();
        try {
            $class = $isEdit ? AsPOUpdPH1::class : AsPOInsPH1::class;
            $ret = $this->retOf($class::call($payload));
            if (0 !== $ret) {
                throw new \RuntimeException("Lỗi lưu header PO1 (pRet={$ret}).");
            }

            $this->deleteDetails($sttRec, $maCty);

            $details = $data['details'] ?? [];
            if (\is_array($details)) {
                foreach (array_values($details) as $i => $row) {
                    $this->insertDetail($sttRec, $i, $row, $maCty);
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        return ['ok' => true, 'stt_rec' => $sttRec, 'ret' => 0];
    }

    /**
     * Xoá đơn đặt hàng PO1 (asPODelPH1) — task 583.
     */
    public function delete(string $sttRec, ?string $maCty = null, string $user = ''): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $ret = $this->retOf(AsPODelPH1::call([
            'pMa_cty'  => $companyCode,
            'pStt_rec' => trim($sttRec),
            'pLUser'   => $user,
        ]));
        if (0 !== $ret) {
            throw new \InvalidArgumentException("Không thể xoá PO1 '{$sttRec}' (pRet={$ret}).");
        }

        return true;
    }

    private function retOf(mixed $res): int
    {
        $first = \is_object($res) && method_exists($res, 'first') ? $res->first() : $res;
        if (\is_array($first)) {
            return (int) ($first['pRet'] ?? $first['PRet'] ?? 0);
        }

        return (int) (is_object($first) ? ($first->pRet ?? 0) : 0);
    }
}
