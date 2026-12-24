<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Co\Vch;

use Diepxuan\Catalog\Queries\Fa\Vch\FacalcgiaQuery;
use Illuminate\Support\Collection;

/**
 * Đọc **metadata tính toán / phân bổ** module CO — cùng bảng `sysCalcInfo`.
 *
 * 2 menu CO (`17.15.05`, `17.15.11`) dùng chung `asGetCalcInfo`.
 * Kế thừa `Fa\Vch\FacalcgiaQuery` — cùng logic; override MENU_ID.
 */
final class CocalcgiaQuery extends FacalcgiaQuery
{
    public const MENU_ID = '17.15.05';

    /**
     * Danh sách metadata theo menuid.
     *
     * @return Collection<int, object>
     */
    public function list(?string $menuId = null, ?string $maCty = null): Collection
    {
        return parent::list($menuId ?? self::MENU_ID, $maCty);
    }

    /**
     * Tên cột của dòng đầu.
     *
     * @return list<string>
     */
    public function columns(Collection $rows): array
    {
        return parent::columns($rows);
    }
}
