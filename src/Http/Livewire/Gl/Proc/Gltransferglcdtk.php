<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Proc;

use Diepxuan\Catalog\Http\Livewire\System\Balance\Transfer as BaseTransfer;

/**
 * Task 475 — GL: Chuyển số dư tài khoản sang năm sau (GLTransferGLCDTK), menu 02.10.20.
 *
 * Route: `gl.proc.gltransferglcdtk`.
 *
 * Alias của `System\Balance\Transfer` (component đã có sẵn — "Chuyển Số Dư
 * Sang Năm Sau", dùng SP ghi `asGLChuyenSdTk`).
 *
 * Dữ liệu: năm hiện tại -> năm sau, theo `currentYear` và công ty.
 */
class Gltransferglcdtk extends BaseTransfer
{
}
