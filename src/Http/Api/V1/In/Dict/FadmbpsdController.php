<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\In\Dict;

use Diepxuan\Catalog\Http\Api\V1\Fa\Dict\FadmbpsdController as BaseController;

/**
 * API bộ phận SD cho menu IN (14.90.29) — alias của `Fa\Dict\Fadmbpsd` (task 531).
 * Kế thừa toàn bộ CRUD (index/show/store/update/destroy) từ base FA.
 */
final class FadmbpsdController extends BaseController
{
    protected function module(): string
    {
        return 'IN';
    }
}
