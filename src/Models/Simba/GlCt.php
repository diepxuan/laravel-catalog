<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-05-16 00:28:09
 */

namespace Diepxuan\Catalog\Models\Simba;

use Diepxuan\Simba\Models\GlCt as SimbaModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class GlCt extends SimbaModel
{
    /**
     * Gọi function afDuDauTk để lấy dữ liệu đầu kỳ.
     *
     * @return array
     */
    public function scopeAfDuDauTk(Builder $query, array $params): Builder
    {
        $params = [
            'pMaCty' => $params['pMaCty'] ?? '111',
            'pTk'    => $params['pTk'] ?? '111',
            'pNgay'  => $params['pNgay'] ?? '2020-01-01',
            'pMaNt'  => $params['pMaNt'] ?? 'VND',
            'pNam'   => $params['pNam'] ?? \CatalogFunctions::afNamTC([
                'pMaCty' => $params['pMaCty'] ?? '111',
                'pNgay'  => $params['pNgay'] ?? '2020-01-01',
            ]),
            'pNgayDnTc' => $params['pNgayDnTc'] ?? \CatalogFunctions::afNgay_DNTC([
                'pMaCty' => $params['pMaCty'] ?? '111',
                'pNam'   => $params['pNam'] ?? '2020',
            ]),
        ];

        return $query
            ->select('ma_cty', 'tk', 'ma_nt')
            ->selectRaw('SUM(ps_no - ps_co) as du_no')
            ->selectRaw('0 as du_co')
            ->selectRaw('SUM(ps_no_nt - ps_co_nt) as du_no_nt')
            ->selectRaw('0 as du_co_nt')
            ->filterByMaCty($params['pMaCty'])
            ->filterByTkList($params['pTk'] ?? '')
            ->filterByMaNt($params['pMaNt'] ?? '')
            ->whereBetween('Ngay_ct', [$params['pNgayDnTc'], $params['pNgay']])
            ->where('Ngay_ct', '<', $params['pNgay'])
            ->groupBy('ma_cty', 'tk', 'ma_nt')
        ;
    }

    /**
     * Gọi stored procedure asCARptTMNH01 để lấy dữ liệu báo cáo tiền mặt ngân hàng.
     *
     * @return array
     */
    public function scopeGetCARptTMNH(Builder $query, array $params): Builder
    {
        $params = [
            'pMa_Cty'   => $params['ma_Cty'] ?? '111',
            'pTk'       => $params['tk'] ?? '111',
            'pNgay_Ct1' => $params['ngay_Ct1'],
            'pNgay_Ct2' => $params['ngay_Ct2'],
            'pMa_Nt'    => $params['ma_Nt'] ?? 'VND',
        ];

        return $query
            ->filterByMaCty($params['pMa_Cty'])
            ->filterByNgayCt($params['pNgay_Ct1'], $params['pNgay_Ct2'])
            ->filterByTkList($params['pTk'] ?? '')
            ->filterByMaNt($params['pMa_Nt'] ?? '')
            ->with('arDmKh')
            ->orderBy('ngay_ct')
            ->orderBy('so_ct')
            ->orderBy('stt_rec')
        ;
    }

    /**
     * Gọi stored procedure asGLRptNKC03 để lấy dữ liệu sổ nhật ký thu/chi.
     *
     * @return Collection
     */
    public function scopeGetNKThuChi(Builder $query, array $params): Builder
    {
        $params = [
            'pMa_Cty'    => $params['ma_cty'] ?? '',
            'pNgay_Ct1'  => $params['ngay_ct1'] ?? '2000-01-01',
            'pNgay_Ct2'  => $params['ngay_ct2'] ?? now(),
            'pTk_List'   => $params['tk_list'] ?? '111,112',
            'pTkdu_List' => $params['tkdu_list'] ?? '',
            'pMa_Bp'     => $params['ma_bp'] ?? '',
            'pMa_Nt'     => $params['ma_nt'] ?? 'VND',
        ];

        return $query
            ->filterByMaCty($params['pMa_Cty'])
            ->filterByNgayCt($params['pNgay_Ct1'], $params['pNgay_Ct2'])
            ->filterByTkList($params['pTk_List'] ?? '')
            ->filterByTkduList($params['pTkdu_List'] ?? '')
            ->filterByMaBp($params['pMa_Bp'] ?? '')
            ->filterByMaNt($params['pMa_Nt'] ?? '')
            ->with('arDmKh')
            // ->where('ps_no', '<>', 0)
            ->orderBy('ngay_ct')->orderBy('ma_ct')->orderBy('so_ct')
        ;
    }

    public function arDmKh()
    {
        return $this->belongsTo(ArDmKh::class, 'ma_kh', 'ma_kh');
    }

    /**
     * Gọi stored procedure asCARptTMNH01 để lấy dữ liệu báo cáo tiền mặt ngân hàng.
     *
     * @return array
     */
    public static function getCARptTMNH01(array $params): Collection
    {
        return self::hydrate(parent::getCARptTMNH01($params)->toArray());
    }

    public static function getCARptTMNH02(array $params): Collection
    {
        return self::hydrate(parent::getCARptTMNH02($params)->toArray());
    }

    /**
     * Gọi stored procedure asGLRptNKC03 để lấy dữ liệu sổ nhật ký thu/chi.
     */
    public static function getGLRptNKC03(array $params): Collection
    {
        return self::hydrate(parent::getGLRptNKC03($params)->toArray());
    }

    protected function ngayCt(): Attribute
    {
        return Attribute::get(
            static fn ($value, array $attributes) => ($value = $attributes['ngay_ct'] ?? $attributes['Ngay_ct'] ?? null)
                ? (
                    ($date = Carbon::parse($value))->isSameDay(Carbon::create(1_900, 1, 1))
                    ? ' / / '
                    : $date->format('d/m/Y')
                ) : ' / / '
        );
    }

    protected function soCt(): Attribute
    {
        return Attribute::get(
            static fn ($value, array $attributes) => $value ?? $attributes['so_ct'] ?? $attributes['So_ct']
        );
    }

    protected function dienGiai(): Attribute
    {
        return Attribute::get(
            static function ($value, array $attributes) {
                $value ??= $attributes['dien_giai'] ?? $attributes['Dien_giai'];

                switch ($value) {
                    case '#CARptTMNH_DDK':
                        return 'Dư đầu kỳ';

                    case '#CARptTMNH_DCK':
                        return 'Dư cuối kỳ';

                    case '#CARptTMNH_TPS':
                        return 'Tổng phát sinh trong kỳ';

                    case '#GLRpt_TPS':
                        return 'Tổng phát sinh';

                    default:
                        return $value;
                }
            }
        );
    }

    /**
     * Task 612 — `asGLRptNKC03` / `asCARptTMNH01` / `asCARptTMNH02` trả
     * `tk_no` + `tk_co` (không có `tk`/`tk_du`). Trước đây view CA1/CA2/CA3/CA4
     * đọc `$glCt->tk` và `$glCt->tk_du` -> NULL -> cột TK luôn rỗng.
     *
     * Quy ước: `tk` = `tk_no` (TK ghi nợ / TK tiền), `tk_du` = `tk_co`
     * (TK đối ứng / TK ghi có) — đúng nghĩa 2 cột "TK ghi nợ"/"TK ghi có" của
     * danh sách báo cáo sổ nhật ký thu/chi.
     */
    protected function tk(): Attribute
    {
        return Attribute::get(
            static fn ($value, array $attributes) => $value
                ?? $attributes['tk']
                ?? $attributes['tk_no']
                ?? null
        );
    }

    protected function tkDu(): Attribute
    {
        return Attribute::get(
            static fn ($value, array $attributes) => $value
                ?? $attributes['tk_du']
                ?? $attributes['tk_co']
                ?? null
        );
    }

    protected function psNo(): Attribute
    {
        return Attribute::get(
            static fn ($value, array $attributes) => $value ?? $attributes['ps_no'] ?? $attributes['Ps_no'] ?? null
        );
    }

    protected function psCo(): Attribute
    {
        return Attribute::get(
            static fn ($value, array $attributes) => $value ?? $attributes['ps_co'] ?? $attributes['Ps_co'] ?? null
        );
    }

    protected function ngayLct(): Attribute
    {
        // Task 613 — dòng "Dư đầu" của asCARptTMNH01 trả Ngay_lct = 1900-01-01;
        // phải hiển thị ' / / ' giống ngayCt, không để lọt '01/01/1900'.
        return Attribute::get(
            static function ($value, array $attributes) {
                $raw = $attributes['ngay_lct'] ?? $attributes['Ngay_lct'] ?? $value ?? null;
                if (!$raw) {
                    return null;
                }
                $date = Carbon::parse($raw);
                if ($date->isSameDay(Carbon::create(1_900, 1, 1))) {
                    return ' / / ';
                }

                return $date->format('d/m/Y');
            }
        );
    }
}
