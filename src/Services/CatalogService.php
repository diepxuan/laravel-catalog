<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-07-11 14:35:01
 */

namespace Diepxuan\Catalog\Services;

use Diepxuan\Catalog\Config\TimerConfig;
use Diepxuan\Catalog\Models\Simba\SysCompany;
use Diepxuan\Catalog\Models\Simba\SysLanguage;
use Diepxuan\Catalog\Models\Simba\SysUserInfo;
use Diepxuan\Catalog\Models\User;
use Diepxuan\Simba\StoredProcedures\AsGLGetDMTK;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class CatalogService
{
    protected ?SysLanguage $sysLanguage = null;

    /**
     * User đang đăng nhập — kiểu do `config('auth.providers.users.model')` quyết
     * định (hiện là `App\Models\User`, KHÔNG phải `Catalog\Models\User`).
     *
     * Khai báo `Authenticatable` thay vì `Catalog\Models\User` để không vỡ khi
     * config/auth trỏ model khác — đây chính là lỗi từng làm API `/me` trả
     * company = null (TypeError bị nuốt im lặng).
     */
    protected ?Authenticatable $user = null;
    protected ?SysUserInfo $simbaUser = null;
    protected bool $simbaUserResolved = false; // true = đã resolve (hit hoặc skip), tránh work lại
    protected ?SysCompany $company = null;
    protected string $maNt;
    protected string $id;
    protected array $glDmTks = [];

    public function __construct()
    {
        $this->id = uniqid('report_');
        // \Log::info("ReportService instance đã được khởi tạo với ID: {$this->id}");
        // \Debugbar::info('ReportService instance đã được khởi tạo với ID: ' . $this->id);
    }

    public function user(): ?Authenticatable
    {
        // Re-resolve nếu user thay đổi (login mới, logout) - reset cache
        // để tránh stale data khi switch user trong cùng request lifecycle.
        if ($this->user !== null && Auth::user()?->getKey() !== $this->user->getKey()) {
            $this->user              = null;
            $this->simbaUser         = null;
            $this->simbaUserResolved = false;
            $this->company           = null;
            $this->sysLanguage       = null;
            $this->glDmTks           = [];
        }

        return $this->user ?? $this->user = Auth::user();
    }

    /**
     * Get Simba user.
     *
     * Returns null khi:
     * - Guest (chưa login).
     * - Đã login nhưng chưa có UserLink row (expected flow).
     * - Simba SQL Server / ODBC lỗi (skip silent - caller tự handle).
     *
     * QUAN TRỌNG: không phải user nào cũng có Simba link. Dev/SSO-only
     * flow hoàn toàn hợp lệ khi không có UserLink.
     *
     * Đã resolve 1 lần sẽ cache (hit hoặc skip), không check lại mỗi call.
     * Không log để tránh spam (mỗi request có thể gọi simbaUser() nhiều lần).
     * Caller có thể check hasSimba() trước khi render UI Simba-bound.
     */
    public function simbaUser(): ?SysUserInfo
    {
        $this->resolveSimbaUser();

        return $this->simbaUser;
    }

    /**
     * True nếu user hiện tại có thể load Simba profile (SysUserInfo != null).
     * Hữu ích cho UI: ẩn menu Simba-bound khi chưa có link.
     */
    public function hasSimba(): bool
    {
        $this->resolveSimbaUser();

        return $this->simbaUser !== null;
    }

    /**
     * Lazy resolver. Đảm bảo logic load chỉ chạy 1 lần trong vòng đời
     * service instance. Kết quả cache dưới dạng 2-cờ:
     * - simbaUserResolved: đã chạy xong
     * - simbaUser: null (skip) hoặc SysUserInfo (hit)
     *
     * @return void
     */
    private function resolveSimbaUser(): void
    {
        if ($this->simbaUserResolved) {
            return;
        }

        $laravelUser = $this->user();
        if (! $laravelUser) {
            // Guest: không log, đây là flow hợp lệ.
            $this->simbaUserResolved = true;

            return;
        }

        // Model trong config/auth có thể không dùng trait HasSimbaLink
        // (vd App\Models\User cũ) -> phải kiểm tra thay vì giả định.
        if (!method_exists($laravelUser, 'simbaLink') || ! $laravelUser->simbaLink) {
            // Đã login nhưng chưa bind Simba - skip silent. Đây là expected
            // flow cho user dev/SSO-only, không phải lỗi. Không log để tránh
            // spam (mỗi request có thể kéo theo nhiều lần gọi simbaUser()).
            $this->simbaUserResolved = true;

            return;
        }

        try {
            $this->simbaUser = $laravelUser->getSimbaUser();
            $this->simbaUserResolved = true;
        } catch (\Throwable $e) {
            // SQL/ODBC lỗi - skip silent để tránh crash UI. Dev có thể
            // bật debug log nếu cần tra: LOG_LEVEL=debug.
            \Log::debug('CatalogService::resolveSimbaUser failed', [
                'user_id' => $laravelUser->getKey(),
                'error'   => $e->getMessage(),
            ]);
            $this->simbaUserResolved = true;
        }
    }

    public function language()
    {
        return $this->sysLanguage ?? $this->sysLanguage = SysLanguage::current()->first();
    }

    /**
     * Returns null when user has no Simba company binding.
     */
    public function company(): ?SysCompany
    {
        if ($this->company) {
            return $this->company;
        }

        $companies = $this->companies();
        if ($companies->isEmpty()) {
            return $this->company = null;
        }

        $ma_cty = $this->selectedCompanyCode();
        $this->company = $ma_cty
            ? $companies->firstWhere('ma_cty', $ma_cty)
            : $companies->first();

        if ($this->company) {
            // Luôn ghi lại dưới dạng CHUỖI — bảo toàn leading zero ('001').
            // Trước đây ghi `$this->company->ma_cty` khi model cast int nên
            // session bị nhiễm int 1, các lần sau đọc lại vẫn sai.
            session(['selected_company' => (string) $this->company->ma_cty]);
        }

        return $this->company;
    }

    /**
     * Mã công ty đang chọn trong session, chuẩn hoá về CHUỖI.
     *
     * `ma_cty` là NVARCHAR(3) nên '001' phải giữ nguyên chuỗi. Session cũ có
     * thể đang chứa int 1 (di sản của lỗi cast khóa chính trước đây) — hàm
     * này migrate tại chỗ: đọc int 1 thì trả '001' và ghi đè lại session.
     */
    protected function selectedCompanyCode(): ?string
    {
        $raw = session('selected_company');

        if (null === $raw || '' === $raw) {
            return null;
        }

        $code = (string) $raw;

        // Session nhiễm int (1) -> khôi phục leading zero theo độ dài cột
        // NVARCHAR(3): '1' thành '001'.
        if (is_int($raw) || ctype_digit($code)) {
            $code = str_pad($code, 3, '0', STR_PAD_LEFT);
        }

        // Ghi đè session nếu giá trị đã đổi -> tự khỏi sau 1 lần đọc.
        if ($code !== $raw) {
            session(['selected_company' => $code]);
        }

        return $code;
    }

    /**
     * Returns empty collection when user has no Simba link (dev / SSO-only flows).
     */
    public function companies(): Collection
    {
        $simbaUser = $this->simbaUser();

        return $simbaUser ? $simbaUser->companies : collect();
    }

    public function year(?int $year = null): int
    {
        if (!is_numeric($year) || $year < 2_006 || $year > 2_100) {
            // API: header `X-Year` quyết định (qua RequestContext).
            // Web: session `year`.
            if (app()->bound(\Diepxuan\Catalog\Support\RequestContext::class)
                && null !== ($fromHeader = app(\Diepxuan\Catalog\Support\RequestContext::class)->yearFromHeader())) {
                return $fromHeader;
            }

            $year = session('year', now()->year) ?? now()->year;
        }

        // Session chỉ dùng cho web — API stateless, không ghi session.
        if (!request()->is('api/*')) {
            session(['year' => $year]);
        }

        return $year;
    }

    /**
     * Legacy timer method for backward compatibility.
     *
     * @param null|array|string $time Timer settings
     *
     * @return array{id: string, from: string, to: string}
     */
    public function timer(array|string|null $time = null): array
    {
        $time = match (true) {
            \is_array($time) => $time,
            null === $time   => [],
            default          => ['id' => $time],
        };

        return TimerConfig::timer($time ?: null);
    }

    /**
     * Get timer from date.
     */
    public function timerFrom(): string
    {
        return $this->timer()['from'];
    }

    /**
     * Get timer to date.
     */
    public function timerTo(): string
    {
        return $this->timer()['to'];
    }

    public function ma_Nt()
    {
        return $this->maNt ?? $this->maNt = ($this->company()->siSetup->ma_nt0 ?? 'VND');
    }

    public function glDmTks(?string $pTk = null, ?string $pStruct = null): Collection
    {
        $company = $this->company();
        if (! $company) {
            return collect();
        }

        $maCty = $company->id;
        $key   = implode('|', [$maCty, $pStruct ?? '']);

        $this->glDmTks[$key] ??= AsGLGetDMTK::call([
            'pMa_cty' => $maCty,
            'pTk'     => null,
            'pStruct' => $pStruct,
        ]);

        return $this->glDmTks[$key]
            ->filter(static fn ($item) => null === $pTk || (string) $item->tk === $pTk)
            ->values();
    }
}
