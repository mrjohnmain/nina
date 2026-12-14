<?php

namespace MrJohnMain\Nina\Tests\Unit\Library;

use MrJohnMain\Nina\Library\Util;
use MrJohnMain\Nina\Tests\TestCase;

class UtilTest extends TestCase
{
    public function test_it_converts_supported_inline_markup(): void
    {
        $this->assertSame('<strong>Important</strong>', Util::parse('**Important**', false));
        $this->assertSame('<i>Emphasis</i>', Util::parse("''Emphasis''", false));
        $this->assertSame('<span style="font-size: 150%;">Large</span>', Util::parse('++Large++', false));
        $this->assertSame('<span style="text-decoration: underline;">Underlined</span>', Util::parse('__Underlined__', false));
        $this->assertSame('<hr />', Util::parse('---', false));
    }

    public function test_plain_text_keeps_its_line_breaks(): void
    {
        $this->assertSame("The Bothy<br />\nBanff", Util::parse("The Bothy\nBanff"));
    }

    public function test_the_slim_version_of_plain_text_has_no_line_breaks(): void
    {
        $this->assertSame('OneTwo', Util::parse('One<br />Two', false));
    }

    public function test_indented_plain_text_keeps_its_line_breaks(): void
    {
        $this->assertStringContainsString('<br />', Util::parse("Intro\n|One\nAfter"));
    }

    public function test_rich_text_gets_no_line_breaks_between_its_tags(): void
    {
        $html = "<p>Prices</p>\n<table>\n<tbody>\n<tr><td>Service</td><td>£30</td></tr>\n</tbody>\n</table>";

        $this->assertSame($html, Util::parse($html));
    }

    public function test_rich_text_keeps_the_line_breaks_it_was_written_with(): void
    {
        $html = '<p>The Bothy<br />Banff</p>';

        $this->assertSame($html, Util::parse($html, false));
        $this->assertSame($html, Util::parse($html));
    }

    public function test_it_converts_indented_lines(): void
    {
        $this->assertSame('<ul><li class="indent_one">One</li></ul>', Util::parse('|One', false));
        $this->assertSame('<ul><li class="indent_two">Two</li></ul>', Util::parse('||Two', false));
        $this->assertSame('<ul><li class="indent_three">Three</li></ul>', Util::parse('|||Three', false));
    }

    public function test_it_links_urls_and_can_use_a_custom_link_label(): void
    {
        $this->assertSame(
            '<a class="1" href="https://example.com/path" target="_blank" title="Go to https://example.com/path">https://example.com/path</a>',
            Util::parseUrl('https://example.com/path')
        );
        $this->assertSame(
            '<a class="2" href="https://example.com">Visit</a>',
            Util::parseUrl('https://example.com', 'Visit', false)
        );
    }

    public function test_it_formats_uk_telephone_numbers_and_rejects_invalid_lengths(): void
    {
        $this->assertSame('+447700900123', Util::formatTelephone('07700 900123'));
        $this->assertSame('+447700900123', Util::formatTelephone('+44 7700 900123'));
        $this->assertSame('+441234567890', Util::formatTelephone('1234567890'));
        $this->assertFalse(Util::formatTelephone('12345'));
    }

    public function test_random_string_has_requested_even_length_and_character_sets(): void
    {
        $value = Util::randomString(12);
        $this->assertSame(12, strlen($value));
        $this->assertMatchesRegularExpression('/^(?:[A-Z][0-9]){6}$/', $value);
    }
}
