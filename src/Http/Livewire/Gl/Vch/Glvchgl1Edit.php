<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Vch;

use Diepxuan\Simba\StoredProcedures\AsGetSoCt;
use Diepxuan\Simba\StoredProcedures\AsGetSttRec;
use Diepxuan\Simba\StoredProcedures\AsGLDelCt1;
use Diepxuan\Simba\StoredProcedures\AsGLDelPh1;
use Diepxuan\Simba\StoredProcedures\AsGLGetCt1;
use Diepxuan\Simba\StoredProcedures\AsGLGetPh1;
use Diepxuan\Simba\StoredProcedures\AsGLInsCt1;
use Diepxuan\Simba\StoredProcedures\AsGLInsPh1;
use Diepxuan\Simba\StoredProcedures\AsGLUpdPh1;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 592 — GL: **Phiếu kế toán** `GL1` — màn hình Mới / Sửa / Xoá (menu 02.10.02).
 *
 * Ảnh SimbaERP `glvchgl1-phieu-ke-toan.webp`: header (Ngày chứng từ, Số chứng từ,
 * Ngày lập, checkbox Ngoại tệ chung + mã NT + tỷ giá), tab Chi tiết / Thuế vào /
 * Thuế ra; lưới chi tiết (TK, Mã KH, Tên khách, Ps nợ VND, Ps có VND, Diễn giải,
 * ĐK); tổng Phát sinh N/C, VAT vào/ra, Tổng; nút **Mới · In · Sửa · Xoá · Copy**
 * (F4 Thêm dòng, F8 Xoá dòng).
 * `GLVchGL1.dll/.../frmGlVchGL1.cs`: `frmGlVchGL1 : frmVoucher` — nút
 * `cmdAdd/cmdEdit/cmdDelete/cmdCopy/cmdPrint` visible; KHÔNG có `cmdChgCode`.
 *
 * 🔑 SP (`sysDAOInfo` table `GLPH1` + `GLCT1`):
 *  - `asGLGetPH1` (4), `asGLGetCT1` (3), `asGLFilt1` (2)
 *  - `asGLInsPH1` (**22**: `pMa_cty, pMa_ct, pStt_rec, pSo_ct, pNgay_ct,
 *    pNgay_lct, pNt_ph, pKht_thue_vao, pKht_thue_ra, pMa_nt, pTy_gia, pT_tien,
 *    pT_tien_nt, pT_thue_vao, pT_thue_ra, pT_thue_vao_nt, pT_thue_ra_nt, pT_tt,
 *    pT_tt_nt, pTrang_thai, pUser, pRet`)
 *  - `asGLUpdPH1` (22, `pLUser` thay `pUser`)
 *  - `asGLDelPh1` (4: `pMa_cty, pStt_rec, pLUser, pRet`)
 *  - `asGLInsCT1` (**20**: `pMa_cty, pStt_rec, pStt_rec0, pTk, pMa_nt, pTy_gia,
 *    pMa_kh, pDien_giai, pPs_co, pPs_co_nt, pPs_no, pPs_no_nt, pNh_dk, pMa_ku,
 *    pMa_lo, pMa_bp, pMa_hd, pMa_phi, pMa_spct, pRet`)
 *  - `asGLDelCT1` (3: `pMa_cty, pStt_rec, pRet`)
 *  - `asGetSttRec` / `asGetSoCt`
 *  - Dữ liệu thật cty 001: **GLPH1 = 29 dòng**, **GLCT1 = 58 dòng**; mới nhất
 *    `stt_rec=001wGL10000013799197, so_ct=00007, ngay_ct=2017-06-30,
 *    t_tien=1.660.000, t_tt=1.660.000, post2gl=1`.
 *
 * 🐛 1 wrapper bug đã fix (pRet OUTPUT): `AsGLDelPh1` (thiếu `pRet` output).
 */
class Glvchgl1Edit extends Component
{
    public const MA_CT = 'GL1';

    public ?string $pStt_rec = null;

    public string $pMode = 'create';

    public string $pSo_ct = '';

    public string $pNgay_ct = '';

    public string $pNgay_lct = '';

    public string $pNt_ph = '1';

    public string $pMa_nt = 'VND';

    public float $pTy_gia = 1;

    public string $pT_trang_thai = '';

    public float $pT_tien = 0;

    public float $pT_tien_nt = 0;

    public float $pT_thue_vao = 0;

    public float $pT_thue_ra = 0;

    public float $pT_thue_vao_nt = 0;

    public float $pT_thue_ra_nt = 0;

    public float $pT_tt = 0;

    public float $pT_tt_nt = 0;

    /** @var array<int,array<string,mixed>> */
    public array $pChiTiet = [];

    public ?string $errorMessage = null;

    public ?string $successMessage = null;

    public function mount(?string $id = null): void
    {
        $this->pNgay_ct = now()->format('Y-m-d');
        $this->pNgay_lct = now()->format('Y-m-d');

        if (null !== $id && '' !== $id) {
            $this->pMode = 'edit';
            $this->loadVoucher($id);

            return;
        }

        try {
            $this->pSo_ct = (string) AsGetSoCt::call([
                'pMa_ct' => self::MA_CT,
                'pMa_Cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
                'pNgay_Ct' => $this->pNgay_ct,
            ]);
            if ('' === $this->pSo_ct) {
                $this->pSo_ct = '00000';
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public function loadVoucher(string $sttRec): void
    {
        try {
            $rows = AsGLGetPh1::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pStt_rec' => $sttRec,
                'pMa_ct' => self::MA_CT,
                'pStruct' => '0',
            ]);
        } catch (\Throwable $e) {
            report($e);
            $this->errorMessage = 'Không tải được phiếu kế toán: '.$e->getMessage();

            return;
        }

        $first = $rows->first();
        if (null === $first) {
            $this->errorMessage = 'Không tìm thấy phiếu '.$sttRec.'.';

            return;
        }

        $h = is_array($first) ? $first : (array) $first;
        $this->pStt_rec = (string) ($h['stt_rec'] ?? $sttRec);
        $this->pSo_ct = (string) ($h['so_ct'] ?? '');
        $this->pNgay_ct = $this->dateOnly($h['ngay_ct'] ?? '');
        $this->pNgay_lct = $this->dateOnly($h['ngay_lct'] ?? '');
        $this->pNt_ph = (string) ($h['nt_ph'] ?? '1');
        $this->pMa_nt = (string) ($h['ma_nt'] ?? 'VND');
        $this->pTy_gia = (float) ($h['ty_gia'] ?? 1);
        $this->pT_trang_thai = (string) ($h['trang_thai'] ?? '');
        $this->pT_tien = (float) ($h['t_tien'] ?? 0);
        $this->pT_tien_nt = (float) ($h['t_tien_nt'] ?? 0);
        $this->pT_thue_vao = (float) ($h['t_thue_vao'] ?? 0);
        $this->pT_thue_ra = (float) ($h['t_thue_ra'] ?? 0);
        $this->pT_thue_vao_nt = (float) ($h['t_thue_vao_nt'] ?? 0);
        $this->pT_thue_ra_nt = (float) ($h['t_thue_ra_nt'] ?? 0);
        $this->pT_tt = (float) ($h['t_tt'] ?? 0);
        $this->pT_tt_nt = (float) ($h['t_tt_nt'] ?? 0);

        try {
            $ct = AsGLGetCt1::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pStt_rec' => $sttRec,
                'pStruct' => '0',
            ]);
            $this->pChiTiet = collect($ct)->map(static function ($r) {
                $a = is_array($r) ? $r : (array) $r;

                return [
                    'stt_rec0' => (string) ($a['stt_rec0'] ?? ''),
                    'tk' => (string) ($a['tk'] ?? ''),
                    'ma_kh' => (string) ($a['ma_kh'] ?? ''),
                    'ten_kh' => (string) ($a['ten_kh'] ?? ''),
                    'ps_no' => (float) ($a['ps_no'] ?? 0),
                    'ps_no_nt' => (float) ($a['ps_no_nt'] ?? 0),
                    'ps_co' => (float) ($a['ps_co'] ?? 0),
                    'ps_co_nt' => (float) ($a['ps_co_nt'] ?? 0),
                    'dien_giai' => (string) ($a['dien_giai'] ?? ''),
                    'nh_dk' => (string) ($a['nh_dk'] ?? ''),
                    'ma_nt' => (string) ($a['ma_nt'] ?? 'VND'),
                    'ty_gia' => (float) ($a['ty_gia'] ?? 1),
                    'ma_bp' => (string) ($a['ma_bp'] ?? ''),
                    'ma_phi' => (string) ($a['ma_phi'] ?? ''),
                    'ma_hd' => (string) ($a['ma_hd'] ?? ''),
                    'ma_spct' => (string) ($a['ma_spct'] ?? ''),
                    'ma_lo' => (string) ($a['ma_lo'] ?? ''),
                    'ma_ku' => (string) ($a['ma_ku'] ?? ''),
                ];
            })->all();
        } catch (\Throwable $e) {
            report($e);
            $this->pChiTiet = [];
        }
    }

    public function addRow(): void
    {
        $this->pChiTiet[] = [
            'stt_rec0' => '', 'tk' => '', 'ma_kh' => '', 'ten_kh' => '',
            'ps_no' => 0, 'ps_no_nt' => 0, 'ps_co' => 0, 'ps_co_nt' => 0,
            'dien_giai' => '', 'nh_dk' => '', 'ma_nt' => 'VND', 'ty_gia' => 1,
            'ma_bp' => '', 'ma_phi' => '', 'ma_hd' => '', 'ma_spct' => '',
            'ma_lo' => '', 'ma_ku' => '',
        ];
    }

    public function removeRow(int $index): void
    {
        unset($this->pChiTiet[$index]);
        $this->pChiTiet = array_values($this->pChiTiet);
    }

    public function recalcTotals(): void
    {
        $no = 0.0;
        $co = 0.0;
        $tyGia = $this->pTy_gia > 0 ? $this->pTy_gia : 1;

        foreach ($this->pChiTiet as $i => $row) {
            $psNo = (float) ($row['ps_no'] ?? 0);
            $psCo = (float) ($row['ps_co'] ?? 0);
            $this->pChiTiet[$i]['ps_no_nt'] = round($psNo / $tyGia, 4);
            $this->pChiTiet[$i]['ps_co_nt'] = round($psCo / $tyGia, 4);

            $no += $psNo;
            $co += $psCo;
        }

        $pack = max($no, $co);
        $this->pT_tien = $pack;
        $this->pT_tien_nt = round($pack / $tyGia, 4);
        $this->pT_tt = $pack + $this->pT_thue_vao + $this->pT_thue_ra;
        $this->pT_tt_nt = round($this->pT_tt / $tyGia, 4);
    }

    public function submit(): void
    {
        $this->errorMessage = null;
        $this->successMessage = null;

        $this->validate([
            'pSo_ct' => ['required', 'string', 'max:12'],
            'pNgay_ct' => ['required', 'date'],
        ], [
            'pSo_ct.required' => 'Số chứng từ không được rỗng.',
            'pNgay_ct.required' => 'Ngày chứng từ không được rỗng.',
        ]);

        $maCty = (string) \CatalogService::company()->id;
        $this->recalcTotals();

        try {
            if (null === $this->pStt_rec || '' === $this->pStt_rec) {
                $stt = AsGetSttRec::call([
                    'pMa_cty' => $maCty,
                    'pMa_ct' => self::MA_CT,
                ]);
                $first = $stt->first();
                $this->pStt_rec = (string) (is_array($first) ? ($first['pStt_rec'] ?? '') : ($first->pStt_rec ?? ''));
                if ('' === $this->pStt_rec) {
                    throw new \RuntimeException('Không sinh được stt_rec cho GL1.');
                }
            }

            DB::beginTransaction();

            $payload = [
                'pMa_cty' => $maCty,
                'pMa_ct' => self::MA_CT,
                'pStt_rec' => $this->pStt_rec,
                'pSo_ct' => trim($this->pSo_ct),
                'pNgay_ct' => $this->pNgay_ct,
                'pNgay_lct' => '' !== $this->pNgay_lct ? $this->pNgay_lct : $this->pNgay_ct,
                'pNt_ph' => '' !== trim($this->pNt_ph) ? trim($this->pNt_ph) : '1',
                'pKht_thue_vao' => false,
                'pKht_thue_ra' => false,
                'pMa_nt' => '' !== trim($this->pMa_nt) ? trim($this->pMa_nt) : 'VND',
                'pTy_gia' => $this->pTy_gia > 0 ? $this->pTy_gia : 1,
                'pT_tien' => $this->pT_tien,
                'pT_tien_nt' => $this->pT_tien_nt,
                'pT_thue_vao' => $this->pT_thue_vao,
                'pT_thue_ra' => $this->pT_thue_ra,
                'pT_thue_vao_nt' => $this->pT_thue_vao_nt,
                'pT_thue_ra_nt' => $this->pT_thue_ra_nt,
                'pT_tt' => $this->pT_tt,
                'pT_tt_nt' => $this->pT_tt_nt,
                'pTrang_thai' => $this->pT_trang_thai,
            ];

            if ('edit' === $this->pMode) {
                $payload['pLUser'] = $this->lUser();
                $ret = $this->retOf(AsGLUpdPh1::call($payload));
            } else {
                $payload['pUser'] = $this->lUser();
                $ret = $this->retOf(AsGLInsPh1::call($payload));
            }
            if (0 !== $ret) {
                throw new \RuntimeException('Lỗi lưu header GL1 (pRet='.$ret.').');
            }

            AsGLDelCt1::call([
                'pMa_cty' => $maCty,
                'pStt_rec' => $this->pStt_rec,
            ]);

            foreach (array_values($this->pChiTiet) as $i => $row) {
                $tk = trim((string) ($row['tk'] ?? ''));
                if ('' === $tk) {
                    continue;
                }

                $ctRet = $this->retOf(AsGLInsCt1::call([
                    'pMa_cty' => $maCty,
                    'pStt_rec' => $this->pStt_rec,
                    'pStt_rec0' => sprintf('%03d', $i + 1),
                    'pTk' => $tk,
                    'pMa_nt' => '' !== trim((string) ($row['ma_nt'] ?? '')) ? trim((string) $row['ma_nt']) : 'VND',
                    'pTy_gia' => (float) ($row['ty_gia'] ?? 1),
                    'pMa_kh' => trim((string) ($row['ma_kh'] ?? '')),
                    'pDien_giai' => trim((string) ($row['dien_giai'] ?? '')),
                    'pPs_co' => (float) ($row['ps_co'] ?? 0),
                    'pPs_co_nt' => (float) ($row['ps_co_nt'] ?? 0),
                    'pPs_no' => (float) ($row['ps_no'] ?? 0),
                    'pPs_no_nt' => (float) ($row['ps_no_nt'] ?? 0),
                    'pNh_dk' => trim((string) ($row['nh_dk'] ?? '')),
                    'pMa_ku' => trim((string) ($row['ma_ku'] ?? '')),
                    'pMa_lo' => trim((string) ($row['ma_lo'] ?? '')),
                    'pMa_bp' => trim((string) ($row['ma_bp'] ?? '')),
                    'pMa_hd' => trim((string) ($row['ma_hd'] ?? '')),
                    'pMa_phi' => trim((string) ($row['ma_phi'] ?? '')),
                    'pMa_spct' => trim((string) ($row['ma_spct'] ?? '')),
                ]));
                if (0 !== $ctRet) {
                    throw new \RuntimeException('Lỗi lưu chi tiết GL1 dòng '.($i + 1).' (pRet='.$ctRet.').');
                }
            }

            DB::commit();

            $this->successMessage = 'Đã lưu phiếu kế toán '.$this->pStt_rec.'.';
            $this->pMode = 'edit';
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->errorMessage = $e->getMessage();
        }
    }

    public function deleteVoucher(): void
    {
        $this->errorMessage = null;
        $this->successMessage = null;

        if (null === $this->pStt_rec || '' === $this->pStt_rec) {
            $this->errorMessage = 'Chưa có chứng từ để xóa.';

            return;
        }

        try {
            $ret = $this->retOf(AsGLDelPh1::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pStt_rec' => $this->pStt_rec,
                'pLUser' => $this->lUser(),
            ]));
            if (0 !== $ret) {
                throw new \RuntimeException('Không thể xóa phiếu kế toán (pRet='.$ret.').');
            }

            $this->successMessage = 'Đã xóa phiếu '.$this->pStt_rec.'.';
            $this->redirect(simbaroute('gl.vch.glvchgl1'));
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        return view('catalog::gl.vch.glvchgl1-edit', [
            'mode' => $this->pMode,
        ])->layout('catalog::layouts.app');
    }

    private function retOf(mixed $res): int
    {
        $first = $res->first() ?? null;
        if (null === $first) {
            return 0;
        }
        $a = is_array($first) ? $first : (array) $first;

        return (int) ($a['pRet'] ?? 0);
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
