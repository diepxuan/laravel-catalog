<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-11
 */

namespace Diepxuan\Catalog\Http\Resources\V1\Gl\Dict;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một tài khoản kế toán `GlDmTk`.
 *
 * `tk` và `tk_me` là CHUỖI số hiệu tài khoản — không ép int, không mất số 0
 * đầu (vd `007`). `bac_tk` mới là số.
 */
final class GldmtkResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'tk'      => $this->str('tk'),
            'ten_tk'  => $this->str('ten_tk'),
            'ma_nt'   => $this->str('ma_nt'),
            'tk_me'   => $this->str('tk_me'),
            'bac_tk'  => (int) ($this->raw('bac_tk') ?? 0),

            // Cờ nghiệp vụ
            'chi_tiet' => $this->bool('chi_tiet'),
            'tk_sc'    => $this->bool('tk_sc'),
            'tk_cn'    => $this->bool('tk_cn'),
            'ksd'      => $this->bool('ksd'),

            // Phương pháp tính tỉ giá ghi sổ
            'pp_tinh_tggs_no' => $this->str('pp_tinh_tggs_no'),
            'pp_tinh_tggs_co' => $this->str('pp_tinh_tggs_co'),
            'kieu_sd'         => $this->str('kieu_sd'),

            // Ngân hàng / ngành nghề
            'so_tk'   => $this->str('so_tk'),
            'ma_ngh'  => $this->str('ma_ngh'),
            'ten_ngh' => $this->str('ten_ngh'),
            'tinh_tp' => $this->str('tinh_tp'),
        ];
    }

    private function str(string $key): ?string
    {
        $value = $this->raw($key);

        return null === $value ? null : (string) $value;
    }

    private function bool(string $key): bool
    {
        $value = $this->raw($key);

        if (null === $value) {
            return false;
        }

        return !\in_array((string) $value, ['0', '', 'false'], true);
    }

    private function raw(string $key): mixed
    {
        $row = $this->resource;

        if (\is_array($row)) {
            return $row[$key] ?? $row[strtoupper($key)] ?? null;
        }

        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }
}
