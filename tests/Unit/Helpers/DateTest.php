<?php

namespace MrJohnMain\Nina\Tests\Unit\Helpers;

use Carbon\Carbon;
use MrJohnMain\Nina\Helpers\Date;
use MrJohnMain\Nina\Tests\TestCase;

class DateTest extends TestCase
{
    public function test_it_formats_date_inputs(): void
    {
        $this->assertSame('05/03/2025', Date::readableDate(Carbon::parse('2025-03-05')));
        $this->assertSame('05/03/2025', Date::readableDate('2025-03-05'));
        $this->assertSame('05/03/2025', Date::readableDate(1741132800));
        $this->assertSame('05/03/2025', Date::readable('2025-03-05'));
    }

    public function test_it_formats_date_time_inputs(): void
    {
        $date = Carbon::parse('2025-03-05 14:07:09');

        $this->assertSame('05/03/2025 14:07', Date::readableDateTime($date));
        $this->assertSame('2025-03-05 14:07:09', Date::dateTimeString($date));
        $this->assertSame('14:07', Date::format($date, 'H:i'));
    }

    public function test_it_returns_empty_strings_for_empty_or_invalid_objects(): void
    {
        $invalid = new class {
            public function format(string $format): never { throw new \RuntimeException('invalid'); }
        };

        $this->assertSame('', Date::readableDate(null));
        $this->assertSame('', Date::readableDateTime(''));
        $this->assertSame('', Date::dateTimeString('2025-03-05'));
        $this->assertSame('', Date::format(null, 'Y'));
        $this->assertSame('', Date::readableDate($invalid));
    }

    public function test_it_calculates_quarters_for_a_calendar_year(): void
    {
        $this->assertSame('Q1 2025', Date::quarterForDate(Carbon::parse('2025-02-01'), 1));
        $this->assertSame('Q2 2025', Date::quarterForDate(Carbon::parse('2025-05-01'), 1));
        $this->assertSame('Q3 2025', Date::quarterForDate(Carbon::parse('2025-08-01'), 1));
        $this->assertSame('Q4 2025', Date::quarterForDate(Carbon::parse('2025-11-01'), 1));
    }

    public function test_it_calculates_fiscal_quarters_that_cross_calendar_years(): void
    {
        $date = Carbon::parse('2025-02-15');

        $this->assertSame('Q2 2024', Date::quarterForDate($date, 10));
        $this->assertSame('2025-01-01', Date::startOfQuarter($date, 10)->toDateString());
        $this->assertSame('2025-03-31', Date::endOfQuarter($date, 10)->toDateString());
    }
}
