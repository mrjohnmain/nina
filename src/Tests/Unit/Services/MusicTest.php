<?php

namespace MrJohnMain\Nina\Tests\Unit\Services;

use InvalidArgumentException;
use MrJohnMain\Nina\Services\Music;
use MrJohnMain\Nina\Tests\TestCase;

class MusicTest extends TestCase
{
    public function test_it_builds_major_chords(): void
    {
        $this->assertSame(['C', 'E', 'G'], Music::major('C'));
        $this->assertSame(['A', 'C#', 'E'], Music::major('A'));
        $this->assertSame(['A#', 'D', 'F'], Music::major('Bb'));
    }

    public function test_it_calculates_major_scale_degrees_across_octaves(): void
    {
        $this->assertSame('E', Music::interval('C', 3));
        $this->assertSame('G', Music::intervalOffset('C', 5));
        $this->assertSame('C', Music::intervalOffset('C', 8));
        $this->assertSame('D', Music::intervalOffset('C', 9));
        $this->assertSame('C', Music::intervalOffset('C', 15));
    }

    public function test_flattened_output_changes_enharmonic_spelling_not_pitch(): void
    {
        // The third degree of C major is E natural, regardless of spelling.
        $this->assertSame('E', Music::intervalOffset('C', 3, true));

        // The second degree above C-sharp is D-sharp, which may be written E-flat.
        $this->assertSame('D#', Music::intervalOffset('C#', 2));
        $this->assertSame('Eb', Music::intervalOffset('C#', 2, true));
        $this->assertSame('Eb', Music::interval('C#', 2, true));
    }

    public function test_it_returns_a_seven_note_major_scale(): void
    {
        $this->assertSame(
            ['C', 'D', 'E', 'F', 'G', 'A', 'B'],
            Music::scale('C')
        );

        $this->assertSame(
            ['Bb', 'C', 'D', 'Eb', 'F', 'G', 'A'],
            Music::scale('Bb', true)
        );
    }

    public function test_it_accepts_flat_and_sharp_root_names(): void
    {
        $this->assertSame(['A#', 'D', 'F'], Music::major('Bb'));
        $this->assertSame(['A#', 'D', 'F'], Music::major('A#'));
        $this->assertSame('C#', Music::interval('Db', 1));
    }

    public function test_it_rejects_unknown_notes(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Music::major('H');
    }

    public function test_it_rejects_invalid_intervals(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Music::interval('C', 0);
    }

    public function test_it_rejects_unknown_notes_when_building_a_scale(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Music::scale('H');
    }

    public function test_it_converts_tones_and_semitones(): void
    {
        $this->assertSame(5, Music::toneToInterval(2, 1));
        $this->assertSame(0, Music::toneToInterval());
        $this->assertSame(1, Music::toneToInterval(0, 1));
    }
}
