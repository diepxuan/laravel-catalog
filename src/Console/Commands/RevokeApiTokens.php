<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-07
 */

namespace Diepxuan\Catalog\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Thu hồi token API cũ.
 *
 * Vì sao cần: trước task 442, `POST /api/v1/auth/token` cấp token **không qua
 * 2FA**. Sau khi vá, token cũ vẫn sống tới hết hạn (30 ngày) và bỏ qua 2FA.
 * Chạy command này để buộc mọi client đăng nhập lại theo luồng mới.
 *
 * Cách dùng:
 *   php artisan api:revoke-tokens --dry-run        # đếm, không xoá
 *   php artisan api:revoke-tokens                  # thu hồi tất cả
 *   php artisan api:revoke-tokens --user=9         # chỉ user id 9
 *   php artisan api:revoke-tokens --expired-only   # chỉ token đã hết hạn
 *
 * Sau khi thu hồi, app nhận **401** ở request kế tiếp và tự logout.
 */
final class RevokeApiTokens extends Command
{
    protected $signature = 'api:revoke-tokens
        {--user= : Chỉ thu hồi token của user id này}
        {--expired-only : Chỉ thu hồi token đã hết hạn}
        {--dry-run : Chỉ đếm, không xoá}';

    protected $description = 'Thu hồi (xoá) token API — dùng sau khi bật bắt buộc 2FA';

    public function handle(): int
    {
        $query = DB::table('personal_access_tokens');

        if (null !== ($userId = $this->option('user'))) {
            if (!ctype_digit((string) $userId)) {
                $this->error("--user phải là số nguyên, nhận: {$userId}");

                return self::FAILURE;
            }

            $query->where('tokenable_id', (int) $userId);
        }

        if ($this->option('expired-only')) {
            $query->where('expires_at', '<', now());
        }

        $count = (clone $query)->count();

        if (0 === $count) {
            $this->info('Không có token nào khớp điều kiện.');

            return self::SUCCESS;
        }

        if ($this->option('dry-run')) {
            $this->warn("[DRY-RUN] Sẽ thu hồi {$count} token. Không xoá gì.");

            return self::SUCCESS;
        }

        $deleted = $query->delete();

        $this->info("Đã thu hồi {$deleted} token.");
        $this->line('Client sẽ nhận 401 ở request kế tiếp và tự logout.');

        return self::SUCCESS;
    }
}
