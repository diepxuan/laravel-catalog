<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Ca\Vch;

use Diepxuan\Catalog\Models\Simba\CaCt1;
use Diepxuan\Catalog\Models\Simba\CaPh1;
use Diepxuan\Simba\StoredProcedures\AsCADelCT1;
use Diepxuan\Simba\StoredProcedures\AsCADelPH1;
use Diepxuan\Simba\StoredProcedures\AsCAInsCT1;
use Diepxuan\Simba\StoredProcedures\AsCAInsPH1;
use Diepxuan\Simba\StoredProcedures\AsCAUpdPH1;
use Diepxuan\Simba\StoredProcedures\AsGetSttRec;
use Diepxuan\Simba\StoredProcedures\AsPostCaPh1_glct;
use Diepxuan\Simba\StoredProcedures\AsProcessCT;
use Illuminate\Support\Facades\DB;
use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptNKC03;
use Illuminate\Support\Collection;

/**
 * Đọc **BÁO CÓ** `CAVchCA3` — READ-ONLY, menu `04.10.06`.
 *
 * Web `Ca\Vch\Cavchca3` dùng `GlCt::getGLRptNKC03` (SP `asGLRptNKC03`) với
 * `pTk_List='112'`. Task 611: lưới danh sách bỏ 2 cột sai `tk_no`/`tk_du`,
 * chỉ còn `TK`. Chi tiết phiếu lưu ở `CACT1` (model `CaCt1`).
 */
class Cavchca3Query
{
    public const MA_CT = 'CA3';
    use ResolvesCompany;

    /**
     * Danh sách báo có.
     *
     * @param array<string, mixed> $q
     *
     * @return Collection<int, object>
     */
    public function list(array $q = [], ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsGLRptNKC03::call([
            'pMa_Cty'    => $companyCode,
            'pNgay_Ct1'  => (string) ($q['ngay_ct1'] ?? now()->startOfMonth()->toDateString()),
            'pNgay_Ct2'  => (string) ($q['ngay_ct2'] ?? now()->toDateString()),
            'pTk_List'   => (string) ($q['tk_list'] ?? '112'),
            'pTkdu_List' => (string) ($q['tkdu_list'] ?? ''),
            'pMa_Bp'     => (string) ($q['ma_bp'] ?? ''),
            'pMa_Nt'     => (string) ($q['ma_nt'] ?? 'VND'),
        ]);
    }

    /**
     * @return list<string>
     */
    public function columns(Collection $rows): array
    {
        $first = $rows->first();

        if (null === $first) {
            return [];
        }

        return array_keys(\is_array($first) ? $first : get_object_vars($first));
    }

    /**
     * Chi tiết báo có (CACT1) theo `stt_rec`.
     *
     * @return Collection<int, CaCt1>
     */
    public function details(string $sttRec, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return CaCt1::query()
            ->where('ma_cty', $companyCode)
            ->where('stt_rec', trim($sttRec))
            ->orderBy('stt_rec0')
            ->get();
    }

    /**
     * Tìm header CaPh1 theo stt_rec (ma_ct CA3).
     */
    public function findHeader(string $sttRec, ?string $maCty = null): ?CaPh1
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return CaPh1::query()
            ->where('ma_cty', $companyCode)
            ->where('ma_ct', self::MA_CT)
            ->where('stt_rec', trim($sttRec))
            ->first();
    }


    /**
     * Tìm header theo stt_rec (alias findHeader cho convention write test).
     */
    public function findBySttRec(string $sttRec, ?string $maCty = null): ?CaPh1
    {
        return $this->findHeader($sttRec, $maCty);
    }

    /**
     * Xoá chi tiết (asCADelCT1) — task 530.
     */
    public function deleteDetails(string $sttRec, ?string $maCty = null): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $res = AsCADelCT1::call(['pMa_cty' => $companyCode, 'pStt_rec' => trim($sttRec)]);
        $ret = $this->retOf($res);
        if (0 !== $ret) {
            throw new \RuntimeException("Không thể xoá chi tiết CA3 (pRet={$ret}).");
        }

        return true;
    }

    /**
     * Chèn 1 dòng chi tiết (asCAInsCT1) — task 530.
     *
     * @param array<string, mixed> $row
     */
    public function insertDetail(string $sttRec, int $index, array $row, ?string $maCty = null): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $tk = trim((string) ($row['ma_tk'] ?? $row['tk'] ?? ''));
        if ('' === $tk) {
            return false;
        }

        $ret = $this->retOf(AsCAInsCT1::call([
            'pMa_cty'    => $companyCode,
            'pStt_rec'   => trim($sttRec),
            'pStt_rec0'  => str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
            'pTk'        => $tk,
            'pPs_no'     => (float) ($row['ps_no'] ?? 0),
            'pPs_co'     => (float) ($row['ps_co'] ?? 0),
            'pPs_no_nt'  => (float) ($row['ps_no_nt'] ?? 0),
            'pPs_co_nt'  => (float) ($row['ps_co_nt'] ?? 0),
            'pDien_giai' => trim((string) ($row['dien_giai'] ?? '')),
            'pMa_kh'     => trim((string) ($row['ma_kh'] ?? '')),
            'pMa_ku'     => trim((string) ($row['ma_ku'] ?? '')),
            'pMa_lo'     => trim((string) ($row['ma_lo'] ?? '')),
            'pMa_bp'     => trim((string) ($row['ma_bp'] ?? '')),
            'pMa_hd'     => trim((string) ($row['ma_hd'] ?? '')),
            'pMa_phi'    => trim((string) ($row['ma_phi'] ?? '')),
            'pMa_spct'   => trim((string) ($row['ma_spct'] ?? '')),
        ]));

        if (0 !== $ret) {
            throw new \RuntimeException('Lỗi lưu chi tiết CA3 dòng '.($index + 1)." (pRet={$ret}).");
        }

        return true;
    }

    /**
     * Lưu báo có CA3 (tạo/sửa) header + chi tiết + process + post GL — task 530.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool,stt_rec:string,ret:int}
     */
    public function saveHeader(array $data, ?string $sttRec = null, ?string $maCty = null, string $user = ''): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $ngayCt = trim((string) ($data['ngay_ct'] ?? ''));
        if ('' === $ngayCt) {
            throw new \InvalidArgumentException('Thiếu `ngay_ct`.');
        }

        $isEdit = null !== $sttRec && '' !== $sttRec;
        if (!$isEdit) {
            $stt = AsGetSttRec::call(['pMa_cty' => $companyCode, 'pMa_Ct' => self::MA_CT]);
            $first = $stt->first();
            $sttRec = (string) (is_array($first) ? ($first['pStt_rec'] ?? '') : ($first->pStt_rec ?? ''));
            if ('' === $sttRec) {
                throw new \RuntimeException('Không sinh được stt_rec cho CA3.');
            }
        }

        $header = [
            'pMa_cty'     => $companyCode,
            'pStt_rec'    => $sttRec,
            'pMa_ct'      => self::MA_CT,
            'pSo_ct'      => trim((string) ($data['so_ct'] ?? '')),
            'pNgay_ct'    => $ngayCt,
            'pNgay_lct'   => trim((string) ($data['ngay_lct'] ?? $ngayCt)),
            'pMa_kh'      => trim((string) ($data['ma_kh'] ?? '')),
            'pDia_chi'    => trim((string) ($data['dia_chi'] ?? '')),
            'pNguoi_gd'   => trim((string) ($data['nguoi_gd'] ?? '')),
            'pDien_giai'  => trim((string) ($data['dien_giai'] ?? '')),
            'pTk_no'      => trim((string) ($data['tk_no'] ?? '11211')),
            'pMa_nt'      => trim((string) ($data['ma_nt'] ?? 'VND')) ?: 'VND',
            'pTy_gia'     => (float) ($data['ty_gia'] ?? 1),
            'pT_tien_nt'  => (float) ($data['t_tien_nt'] ?? $data['t_tien'] ?? 0),
            'pT_tien'     => (float) ($data['t_tien'] ?? 0),
            'pTrang_thai' => '',
            'pPost2gl'    => '',
            'pLUser'      => $user,
        ];

        DB::transaction(function () use ($header, $sttRec, $isEdit, $data, $companyCode): void {
            if ($isEdit) {
                AsProcessCT::call(['pMa_cty' => $companyCode, 'pMa_Ct' => self::MA_CT, 'pStt_rec' => $sttRec, 'pMode' => '2']);
                $this->deleteDetails($sttRec, $companyCode);
                $ret = $this->retOf(AsCAUpdPH1::call($header));
                if (0 !== $ret) {
                    throw new \RuntimeException("Lỗi cập nhật header CA3 (pRet={$ret}).");
                }
            } else {
                $ret = $this->retOf(AsCAInsPH1::call($header));
                if (0 !== $ret) {
                    throw new \RuntimeException("Lỗi tạo header CA3 (pRet={$ret}).");
                }
            }

            $details = $data['details'] ?? [];
            if (\is_array($details)) {
                foreach (array_values($details) as $i => $row) {
                    $this->insertDetail($sttRec, $i, \is_array($row) ? $row : [], $companyCode);
                }
            }

            AsProcessCT::call(['pMa_cty' => $companyCode, 'pMa_Ct' => self::MA_CT, 'pStt_rec' => $sttRec, 'pMode' => '1']);
            AsPostCaPh1_glct::call(['pMa_cty' => $companyCode, 'pStt_rec' => $sttRec]);
        });

        return ['ok' => true, 'stt_rec' => $sttRec, 'ret' => 0];
    }

    /**
     * Xoá phiếu CA3: process unlock + xoá CT + xoá PH (AsCADelPH1) — task 530.
     */
    public function delete(string $sttRec, ?string $maCty = null, string $user = ''): bool
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        DB::transaction(function () use ($companyCode, $sttRec, $user): void {
            AsProcessCT::call(['pMa_cty' => $companyCode, 'pMa_Ct' => self::MA_CT, 'pStt_rec' => $sttRec, 'pMode' => '2']);
            $this->deleteDetails($sttRec, $companyCode);
            $ret = $this->retOf(AsCADelPH1::call(['pMa_cty' => $companyCode, 'pStt_rec' => $sttRec, 'pLUser' => $user]));
            if (0 !== $ret) {
                throw new \RuntimeException("Không thể xoá header CA3 (pRet={$ret}).");
            }
        });

        return true;
    }

    private function retOf(mixed $res): int
    {
        $first = \is_object($res) && method_exists($res, 'first') ? $res->first() : $res;
        if (\is_array($first)) {
            return (int) ($first['pRet'] ?? 0);
        }

        return (int) (is_object($first) ? ($first->pRet ?? 0) : 0);
    }
}
