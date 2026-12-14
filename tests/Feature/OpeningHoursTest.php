<?php

namespace MrJohnMain\Nina\Tests\Feature;

use MrJohnMain\Nina\Models\Information;
use MrJohnMain\Nina\Tests\FeatureTestCase;

/**
 * nina::common.embed.opening-hours lays out the opening-hours information as a table
 */
class OpeningHoursTest extends FeatureTestCase
{
    private function hours(string $content): string
    {
        Information::create(['name' => 'Opening Hours', 'reference' => 'opening-hours', 'content' => $content, 'active' => true]);

        return view('nina::common.embed.opening-hours')->render();
    }

    public function test_each_line_is_a_row_of_days_and_hours(): void
    {
        $html = $this->hours("Tuesday to Saturday: 11am to 3pm\nSunday and Monday: Closed");

        $this->assertStringContainsString('<th scope="row">Tuesday to Saturday</th><td>11am to 3pm</td>', $html);
        $this->assertStringContainsString('<th scope="row">Sunday and Monday</th><td>Closed</td>', $html);
    }

    public function test_only_the_first_colon_divides_a_line(): void
    {
        $this->assertStringContainsString('<td>9:30 to 5</td>', $this->hours('Weekdays: 9:30 to 5'));
    }

    public function test_a_line_without_a_colon_spans_the_row(): void
    {
        $this->assertStringContainsString('<td colspan="2">Bank holidays vary</td>', $this->hours("Monday: 9 to 5\nBank holidays vary"));
    }

    public function test_blank_lines_and_windows_line_endings_are_ignored(): void
    {
        $this->assertSame(2, substr_count($this->hours("Monday: 9 to 5\r\n\r\nTuesday: Closed\r\n"), '<tr>'));
    }

    public function test_hours_are_escaped(): void
    {
        $this->assertStringContainsString('&lt;b&gt;', $this->hours('Monday: <b>9</b>'));
    }

    public function test_nothing_is_shown_without_hours(): void
    {
        $this->assertSame('', trim(view('nina::common.embed.opening-hours')->render()));
    }
}
