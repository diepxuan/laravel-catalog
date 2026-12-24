<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Si\Vch;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 097 — SI: Sao lưu / phục hồi dữ liệu (SiBackupData), menu 90.30.11.
 *
 * Route: `si.vch.sibackupdata`.
 *
 * SP ghi (KHÔNG gọi từ màn hình):
 *   asSiAutoBackupData          (pLocalDB, pDbName, pSysName)
 *   asSiScheduleAutoBackupData  (pLocalDB, pDbName, pSysName, pFreq_interval,
 *                                pActive_start_time)
 *
 * Màn hình chỉ hiển thị thông tin cấu hình hiện tại (DB đang dùng + SP sẵn có).
 */
class Sibackupdata extends Component
{
    public ?string $pLocalDB = '';

    public ?string $pDbName = '';

    public ?string $pSysName = '';

    public ?string $errorMessage = null;

    public function mount(): void
    {
        $this->pDbName = (string) config('database.connections.sqlsrv.database', '');
        $this->pSysName = PHP_OS_FAMILY;
        $this->pLocalDB = '';
    }

    public function render(): View
    {
        return view('catalog::si.vch.sibackupdata', [
            'autoBackupSp' => 'asSiAutoBackupData',
            'scheduleSp' => 'asSiScheduleAutoBackupData',
            'params' => [
                'asSiAutoBackupData' => ['pLocalDB', 'pDbName', 'pSysName'],
                'asSiScheduleAutoBackupData' => [
                    'pLocalDB', 'pDbName', 'pSysName', 'pFreq_interval', 'pActive_start_time',
                ],
            ],
        ])->layout('catalog::layouts.app');
    }
}
