<?php

namespace Tests\Unit;

use App\Services\HijriDateService;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class HijriDateServiceTest extends TestCase
{
    private HijriDateService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = new HijriDateService;
    }

    public function test_converts_gregorian_to_hijri_for_ramadan_1445(): void
    {
        $this->assertEquals(
            '1 Ramadhan 1445 H',
            $this->service->toHijriDateString(Carbon::parse('2024-03-11'))
        );
    }

    public function test_converts_gregorian_to_hijri_for_ramadan_1446(): void
    {
        $this->assertEquals(
            '1 Ramadhan 1446 H',
            $this->service->toHijriDateString(Carbon::parse('2025-03-01'))
        );
    }

    public function test_converts_gregorian_to_hijri_for_muharram_1445(): void
    {
        $this->assertEquals(
            '1 Muharram 1445 H',
            $this->service->toHijriDateString(Carbon::parse('2023-07-19'))
        );
    }

    public function test_converts_gregorian_to_hijri_for_syawal_1445(): void
    {
        $hijri = $this->service->gregorianToHijri(Carbon::parse('2024-04-10'));

        $this->assertSame(10, $hijri['month']);
        $this->assertSame(1, $hijri['day']);
        $this->assertSame(1445, $hijri['year']);
    }
}
