<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @lastupdate 2026-12-11
 */

namespace Diepxuan\Catalog\Tests\Unit\Services;

use Diepxuan\Catalog\Services\CatalogService;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

/**
 * Test CHỈ dùng API công khai hiện có của CatalogService.
 *
 * LỊCH SỬ: trước đây test gọi `getTimer()` và `setTimer()` — hai method
 * KHÔNG tồn tại trong CatalogService (đã bị gộp vào `timer()` từ lâu).
 * Vì vậy 9 test luôn error "Call to undefined method" trên `main`.
 *
 * API thật cần test:
 *   - timer(?array|string $time = null): array{id,from,to}
 *   - timerFrom(): string
 *   - timerTo(): string
 *   - TimerConfig::calculateTimeRange() (private logic, test qua timer())
 *
 * Dùng `Tests\TestCase` (boot Laravel app) vì TimerConfig gọi
 * `\CatalogService::year()` và `now()` — cần container + facade alias.
 *
 * @coversDefaultClass \Diepxuan\Catalog\Services\CatalogService
 */
class CatalogServiceTimerTest extends TestCase
{
    protected CatalogService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new CatalogService();

        // Dùng session thật của Laravel (đã boot) — KHÔNG mock thủ công.
        // Mock `Session::get('timeStart')` từng fail vì TimerConfig gọi
        // `session('timeStart')` với tham số default null, không khớp
        // expectation -> NoMatchingExpectationException.
        Session::flush();
        Session::put('year', 2026);
    }

    public function testTimerReturnsExpectedKeys(): void
    {
        $result = $this->service->timer();

        $this->assertArrayHasKey('id', $result);
        $this->assertArrayHasKey('from', $result);
        $this->assertArrayHasKey('to', $result);
    }

    public function testTimerDefaultsToAValidPeriodWhenSessionEmpty(): void
    {
        $result = $this->service->timer();

        // Kỳ mặc định là tháng/quý/năm — luôn khớp t\d{2} | q\d | h\d | y.
        $this->assertMatchesRegularExpression('/^(t\d{2}|q[1-4]|h[12]|y|c)$/', $result['id']);
    }

    public function testTimerWithMonthReturnsRangeInsideThatMonth(): void
    {
        $result = $this->service->timer('t03');

        $this->assertSame('t03', $result['id']);
        $this->assertMatchesRegularExpression('/^2026-03-\d{2}$/', $result['from']);
        $this->assertMatchesRegularExpression('/^2026-03-\d{2}$/', $result['to']);
        $this->assertSame('2026-03-01', $result['from']);
        $this->assertSame('2026-03-31', $result['to']);
    }

    public function testTimerWithQuarterCoversThreeMonths(): void
    {
        $result = $this->service->timer('q1');

        $this->assertSame('q1', $result['id']);
        $this->assertSame('2026-01-01', $result['from']);
        $this->assertSame('2026-03-31', $result['to']);
    }

    public function testTimerWithHalfYearH1(): void
    {
        $result = $this->service->timer('h1');

        $this->assertSame('h1', $result['id']);
        $this->assertSame('2026-01-01', $result['from']);
        $this->assertSame('2026-06-30', $result['to']);
    }

    public function testTimerWithHalfYearH2(): void
    {
        $result = $this->service->timer('h2');

        $this->assertSame('h2', $result['id']);
        $this->assertSame('2026-07-01', $result['from']);
        $this->assertSame('2026-12-31', $result['to']);
    }

    public function testTimerWithYearCoversWholeYear(): void
    {
        $result = $this->service->timer('y');

        $this->assertSame('y', $result['id']);
        $this->assertSame('2026-01-01', $result['from']);
        $this->assertSame('2026-12-31', $result['to']);
    }

    public function testTimerWithArrayAcceptsCustomRange(): void
    {
        Session::shouldReceive('put')->withAnyArgs()->andReturn(null);

        $result = $this->service->timer([
            'id' => 'c',
            'from' => '2026-03-01',
            'to' => '2026-03-31',
        ]);

        $this->assertSame('c', $result['id']);
        $this->assertSame('2026-03-01', $result['from']);
        $this->assertSame('2026-03-31', $result['to']);
    }

    public function testTimerWithUnrecognisedIdKeepsIdButStillReturnsRange(): void
    {
        $result = $this->service->timer('invalid');

        // TimerConfig giữ nguyên id người dùng truyền, nhưng range phải hợp lệ.
        $this->assertSame('invalid', $result['id']);
        $this->assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2}$/', $result['from']);
        $this->assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2}$/', $result['to']);
    }

    public function testTimerFromAndToMatchTimerRange(): void
    {
        $range = $this->service->timer('q2');
        $from = $this->service->timerFrom();
        $to = $this->service->timerTo();

        $this->assertSame($range['from'], $from);
        $this->assertSame($range['to'], $to);
    }
}
