<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\In\Rpt;

/**
 * Báo cáo tồn kho — menu 14.20.11.
 *
 * Alias cua Inrptcd02 de route name khop metadata
 * (`in.rpt.Inrptcd02142011` — sinh hau to vi nhieu menu cung DLL).
 *
 * Nguon: sysReportInfo/sysReportResx mau 01
 */
class Inrptcd02142011 extends Inrptcd02
{
    /** Mau 01 — par0 rong trong sysReportInfo. */
    public ?string $pLoai_bc = '';
}
