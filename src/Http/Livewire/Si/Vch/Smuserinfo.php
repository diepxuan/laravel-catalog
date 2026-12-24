<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Si\Vch;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 362 — SI: Quản lý người dùng & phân quyền (SMUserInfo).
 *
 * 2 menu cùng DLL `SMUserInfo` nên route có suffix menuid:
 *   90.20.02 -> si.vch.smuserinfo902002  (Quản lý người sử dụng)
 *   90.20.08 -> si.vch.smuserinfo902008  (Đổi mật khẩu)
 *
 * Dữ liệu: bảng `SysUserInfo` (5 dòng), `SysUserRight` (18 dòng).
 */
class Smuserinfo extends Component
{
    public string $search = '';

    public function render(): View
    {
        $rows = DB::connection('sqlsrv')->table('SysUserInfo')->orderBy('username')->get();

        $items = collect($rows)->map(static fn ($row) => (object) [
            'username' => $row->username ?? '',
            'fullname' => $row->fullname ?? '',
            'isadmin' => (bool) ($row->isadmin ?? false),
            'disabled' => (bool) ($row->disabled ?? false),
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->username), $s)
                || str_contains(mb_strtolower((string) $it->fullname), $s))->values();
        }

        return view('catalog::si.vch.smuserinfo', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
