<?php

namespace MrJohnMain\Nina\Tests\Unit\Library;

use MrJohnMain\Nina\Library\OpeningHours;
use MrJohnMain\Nina\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Reading opening hours written by hand into a week
 */
class OpeningHoursTest extends TestCase
{
    public static function hours(): array
    {
        return [
            'am and pm' => ['9am to 5pm', [[540, 1020]]],
            'no am or pm, as people say it' => ['9 to 5', [[540, 1020]]],
            'a 24 hour clock' => ['9:30-17:00', [[570, 1020]]],
            'dots' => ['9.30am – 5.30pm', [[570, 1050]]],
            'pm on the close only' => ['11 to 3pm', [[660, 900]]],
            'pm on the close that would open after it' => ['9 to 5pm', [[540, 1020]]],
            'am on the open only' => ['9am to 5', [[540, 1020]]],
            'pm on the open only' => ['1pm to 5', [[780, 1020]]],
            'past midnight' => ['6pm to 2am', [[1080, 1560]]],
            'past midnight without am' => ['6pm to 2', [[1080, 1560]]],
            'noon and midnight' => ['noon to midnight', [[720, 1440]]],
            'from midnight' => ['midnight to 6am', [[0, 360]]],
            'a.m. and p.m.' => ['10 a.m. to 4 p.m.', [[600, 960]]],
            'lunch' => ['12 to 2', [[720, 840]]],
            'two ranges' => ['11-3, 6-10pm', [[660, 900], [1080, 1320]]],
            'two ranges with and' => ['9am to 12pm and 1pm to 5pm', [[540, 720], [780, 1020]]],
            'closed' => ['Closed', []],
            'closed with a reason' => ['Closed for training', []],
            'all day' => ['24 hours', [[0, 1440]]],
        ];
    }

    #[DataProvider('hours')]
    public function test_hours_are_read(string $text, array $expected): void
    {
        $this->assertSame($expected, OpeningHours::hours($text));
    }

    public static function unreadableHours(): array
    {
        return [
            'words' => ['by appointment'],
            'no hour 25' => ['25 to 3'],
            'no minute 60' => ['9:60 to 5'],
            'no 13pm' => ['13pm to 2pm'],
            'half a range' => ['from 9'],
            'nothing' => [''],
        ];
    }

    #[DataProvider('unreadableHours')]
    public function test_unreadable_hours_are_null(string $text): void
    {
        $this->assertNull(OpeningHours::hours($text));
    }

    public static function days(): array
    {
        return [
            'a range' => ['Monday to Friday', [0, 1, 2, 3, 4]],
            'short names with a dash' => ['Mon-Fri', [0, 1, 2, 3, 4]],
            'a range round the weekend' => ['Fri to Mon', [4, 5, 6, 0]],
            'a list' => ['Mon, Wed & Fri', [0, 2, 4]],
            'plurals' => ['Tuesdays and Thursdays', [1, 3]],
            'weekends' => ['Weekends', [5, 6]],
            'weekdays' => ['Weekdays', [0, 1, 2, 3, 4]],
            'every day' => ['Every day', [0, 1, 2, 3, 4, 5, 6]],
            'one day' => ['Sunday', [6]],
            'a range and a day' => ['Mon to Wed, Sat', [0, 1, 2, 5]],
        ];
    }

    #[DataProvider('days')]
    public function test_days_are_read(string $text, array $expected): void
    {
        $this->assertSame($expected, OpeningHours::days($text));
    }

    public function test_something_that_is_not_a_day_is_null(): void
    {
        $this->assertNull(OpeningHours::days('Bank holidays'));
    }

    public function test_a_week_is_read_line_by_line(): void
    {
        $week = OpeningHours::week("Monday to Friday: 9 to 5\nSaturday: 10am to 1pm\nSunday: Closed");

        $this->assertSame([[[540, 1020]], [[540, 1020]], [[540, 1020]], [[540, 1020]], [[540, 1020]], [[600, 780]], []], $week);
    }

    public function test_a_later_line_replaces_an_earlier_one_for_the_same_day(): void
    {
        $this->assertSame([[600, 1200]], OpeningHours::week("Weekdays: 9 to 5\nFriday: 10am to 8pm")[4]);
    }

    public function test_lines_that_cannot_be_read_are_left_out_of_the_week(): void
    {
        $this->assertSame([[540, 1020]], OpeningHours::week("Monday: 9 to 5\nBank holidays vary\nHolidays: by appointment")[0]);
    }

    public function test_days_not_mentioned_are_closed(): void
    {
        $this->assertSame([], OpeningHours::week('Monday: 9 to 5')[3]);
    }

    public function test_a_week_with_nothing_readable_is_null(): void
    {
        $this->assertNull(OpeningHours::week("Ring for an appointment\nBank holidays: vary"));
    }

    public function test_lines_are_split_at_the_first_colon(): void
    {
        $this->assertSame([['Weekdays', '9:30 to 5'], ['Ring first']], OpeningHours::lines("Weekdays: 9:30 to 5\r\n\r\n  Ring first  "));
    }
}
