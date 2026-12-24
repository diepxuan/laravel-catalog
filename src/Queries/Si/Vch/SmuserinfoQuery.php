<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Si\Vch;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Đọc **QUẢN LÝ NGƯỜI DÙNG** `SMUserInfo` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Si\Vch\Smuserinfo` (+ 2 alias) và API
 * `Api\V1\Si\Vch\SmuserinfoController` (+ 2 alias) đều đọc bảng `SysUserInfo`.
 *
 * ## 2 menu — cùng DLL
 *
 * | Menu | Route |
 * |---|---|
 * | `90.20.02` | `si.vch.smuserinfo902002` (Quản lý người sử dụng) |
 * | `90.20.08` | `si.vch.smuserinfo902008` (Đổi mật khẩu) |
 *
 * ## Dữ liệu thật
 *
 * `SysUserInfo` **5 dòng**, `SysUserRight` **18 dòng** (cty 001).
 *
 * ## Chỉ đọc
 *
 * Web chỉ hiển thị bảng + ô tìm kiếm (`search`), không nút thêm/sửa/xoá.
 * Ghi user dùng SP/DAO riêng — chưa audit, mở ở task riêng.
 *
 * Nguồn dữ liệu: bảng `SysUserInfo`.
 */
final class SmuserinfoQuery
{
    /**
     * Danh sách user.
     *
     * @param array<string, mixed> $q Bộ lọc (search)
     *
     * @return Collection<int, object>
     */
    public function list(array $q = []): Collection
    {
        $rows = collect(DB::connection('sqlsrv')->table('SysUserInfo')->orderBy('username')->get());

        if (isset($q['search']) && '' !== trim((string) $q['search'])) {
            $s = mb_strtolower(trim((string) $q['search']));
            $rows = $rows->filter(static fn ($it): bool => str_contains(mb_strtolower((string) ($it->username ?? '')), $s)
                || str_contains(mb_strtolower((string) ($it->fullname ?? '')), $s))->values();
        }

        return $rows;
    }

    /**
     * Tên cột của dòng đầu.
     *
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
}
