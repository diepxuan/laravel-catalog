<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Si\Vch;

use Diepxuan\Catalog\Http\Livewire\System\CompanySelector as BaseCompanySelector;

/**
 * Task 363 — SI: Chọn công ty làm việc (Company), route `si.vch.company`.
 *
 * Alias của `System\CompanySelector` — cùng logic + view
 * `catalog::system.company-selector`. Route cũ `/hethong/company`
 * (system.company) vẫn giữ nguyên.
 */
class Company extends BaseCompanySelector
{
}
