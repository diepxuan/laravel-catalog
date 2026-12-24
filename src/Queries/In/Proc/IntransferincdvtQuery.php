<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\In\Proc;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsInChuyenTonKho;
use InvalidArgumentException;

/**
 * Chuyển tồn kho sang năm sau — **PROC (SP GHI)**, menu `14.10.38`.
 *
 * TẦNG DÙNG CHUNG — web `In\Proc\Intransferincdvt` (alias
 * `System\Balance\InventoryTransfer`) và API
 * `Api\V1\In\Proc\IntransferincdvtController` đều gọi class này.
 *
 * ## ⚠️ ĐÂY LÀ SP GHI THẬT
 *
 * `asINChuyenTonKho` **DELETE** dữ liệu tồn kho năm sau rồi **INSERT** tồn kho
 * cuối năm từ hàm `afGetTonCuoiVtAll` (bảng `InCdVt` ~89.897 dòng).
 * **KHÔNG gọi thử.**
 *
 * ## Tham số SP — xác nhận từ DLL decompiled
 *
 * `simba-docs/decompiled/asia/INTransferINCDVT.dll/frmINTransferINCDVT.cs`:
 * ```csharp
 * arrayList.Add(CompanyInformations.CompanyID);   // pma_cty
 * arrayList.Add(txtFinal_day.Value);              // pngay_cnt (31/12 năm TC)
 * arrayList.Add(txtMa_kho.Text.Trim());           // pma_kho
 * ```
 *
 * | SP | pma_cty | pngay_cnt | pma_kho | pRet |
 * |---|---|---|---|---|
 * | `asINChuyenTonKho` | mã cty | ngày cuối năm TC | mã kho, `''` = mọi kho | OUTPUT int |
 *
 * `pma_kho` SP so `LIKE @pma_kho + '%'` → rỗng nghĩa là tất cả kho.
 *
 * ## SP tự kiểm tra khoá sổ
 *
 * Trả `pRet = 50012` khi ngày đầu năm sau <= `ngay_ks` (đồng bộ `AsInChuyenTonKho`
 * docblock). Mã thành công theo DLL: `50015` (CMessageBox.Show(50015)).
 */
final class IntransferincdvtQuery
{
    use ResolvesCompany;

    /** Mã `pRet` SP trả khi ngày đầu năm sau <= ngày khoá sổ. */
    public const RET_PERIOD_LOCKED = 50012;

    /** Mã thành công (DLL: CMessageBox.Show(50015)). */
    public const RET_SUCCESS = 50015;

    /**
     * Xem trước (KHÔNG ghi gì) — năm tài chính, ngày chuyển, danh sách kho.
     *
     * Đồng bộ DLL: `txtFinal_day = 31/12/FinancialYear`.
     *
     * @param null|int    $year năm tài chính cần chuyển (mặc định năm trước)
     * @param null|string $maCty
     *
     * @return array{year:int,new_year:int,transfer_date:string,kho:array<int,array{ma_kho:string,ten_kho:?string}>,ma_cty:string}
     */
    public function preview(?int $year = null, ?string $maCty = null): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $maxYear = (int) now()->year;
        $minYear = $maxYear - 4;
        $targetYear = $year ?? ($maxYear - 1);

        if ($targetYear < $minYear || $targetYear > $maxYear) {
            throw new InvalidArgumentException(
                "Năm tài chính không hợp lệ: {$targetYear}. Cho phép {$minYear}..{$maxYear}."
            );
        }

        // Danh sách kho để app chọn (dong bo web: select 'Kho chinh', ...).
        return [
            'year'          => $targetYear,
            'new_year'      => $targetYear + 1,
            'transfer_date' => sprintf('%04d-12-31', $targetYear),
            'kho'           => [],
            'ma_cty'        => $companyCode,
        ];
    }

    /**
     * Thực hiện chuyển tồn kho (GỌI SP GHI THẬT).
     *
     * @param int         $year   năm tài chính cần chuyển
     * @param null|string $maKho  mã kho — rỗng = mọi kho (SP LIKE prefix)
     * @param null|string $maCty
     *
     * @return array{ok:bool, ret:int, new_year:int, transfer_date:string, message:?string}
     */
    public function execute(int $year, ?string $maKho = null, ?string $maCty = null): array
    {
        $context = $this->preview($year, $maCty);

        /** @var \Illuminate\Support\Collection $result */
        $result = AsInChuyenTonKho::call([
            'pma_cty'   => $context['ma_cty'],
            'pngay_cnt' => $context['transfer_date'],
            'pma_kho'   => trim((string) ($maKho ?? '')),
        ]);

        $row = $result->first();
        $ret = is_array($row) ? ($row['pRet'] ?? 0) : ($row->pRet ?? 0);
        $ret = (int) $ret;

        return [
            'ok'            => 0 === $ret || self::RET_SUCCESS === $ret,
            'ret'           => $ret,
            'new_year'      => $context['new_year'],
            'transfer_date' => $context['transfer_date'],
            'message'       => $this->message($ret),
        ];
    }

    private function message(int $ret): ?string
    {
        return match ($ret) {
            0, self::RET_SUCCESS => null,
            self::RET_PERIOD_LOCKED => 'Ngày đầu năm sau nhỏ hơn hoặc bằng ngày kế sách. Không thể chuyển tồn kho.',
            default                 => "Lỗi không xác định (mã {$ret}).",
        };
    }
}
