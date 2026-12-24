<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Si\Vch;

use Illuminate\Support\Collection;

/**
 * Đọc **CẤU HÌNH SAO LƯU / PHỤC HỒI** `SiBackupData` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Si\Vch\Sibackupdata` và API
 * `Api\V1\Si\Vch\SibackupdataController` đều gọi class này.
 *
 * ## ⚠️ KHÔNG có bảng `SiBackupData` — dữ liệu từ config + OS
 *
 * Module backup/restore **không có bảng dữ liệu riêng** (task 097).
 * Màn hình hiển thị:
 *
 * | Nguồn | Giá trị |
 * |---|---|
 * | `database.connections.sqlsrv.database` | `diepxuan` |
 * | `PHP_OS_FAMILY` | `Linux` |
 * | `pLocalDB` | `''` (trống — SP tự lấy theo DB) |
 *
 * ## ⚠️ SP GHI — KHÔNG gọi
 *
 * `asSiAutoBackupData` (pLocalDB, pDbName, pSysName) — backup thật (ghi file .bak)
 * `asSiScheduleAutoBackupData` (thêm pFreq_interval, pActive_start_time)
 *
 * Màn hình **chỉ hiển thị cấu hình + danh sách SP**, chưa gắn nút thực thi.
 *
 * Nguồn dữ liệu: config `database.connections.sqlsrv` + `PHP_OS_FAMILY`.
 */
final class SibackupdataQuery
{
    /**
     * Cấu hình backup hiện tại.
     *
     * @return Collection<int, object>
     */
    public function list(): Collection
    {
        $dbName = (string) config('database.connections.sqlsrv.database', '');
        $sysName = \PHP_OS_FAMILY;

        return collect([
            (object) [
                'db_name'  => $dbName,
                'os_family' => $sysName,
                'local_db' => '',
                'auto_backup_sp' => 'asSiAutoBackupData',
                'schedule_sp' => 'asSiScheduleAutoBackupData',
            ],
        ]);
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
