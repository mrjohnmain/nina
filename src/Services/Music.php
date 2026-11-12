<?php

namespace MrJohnMain\Nina\Services;

use InvalidArgumentException;

/**
 * Small music-theory helpers for calculating notes in a major scale and chord.
 */
class Music
{
    private const NOTES = ['C', 'C#', 'D', 'D#', 'E', 'F', 'F#', 'G', 'G#', 'A', 'A#', 'B'];
    private const MAJOR_SCALE_OFFSETS = [0, 2, 4, 5, 7, 9, 11];
    private const FLAT_NOTES = ['C', 'Db', 'D', 'Eb', 'E', 'F', 'Gb', 'G', 'Ab', 'A', 'Bb', 'B'];

    /** Backwards-compatible public note and major-scale tone lists. */
    public static array $notes = self::NOTES;
    public static array $tones = [2, 2, 1, 2, 2, 2, 1];

    /** Return the root, major third and perfect fifth of a major chord. */
    public static function major(string $chord): array
    {
        return [
            self::normaliseNote($chord),
            self::intervalOffset($chord, 3),
            self::intervalOffset($chord, 5),
        ];
    }

    /**
     * Return the note at a one-based major-scale degree from the root.
     *
     * When $flattened is true, enharmonic notes are displayed using flats
     * (for example, D-sharp is returned as E-flat). It does not lower the
     * requested scale degree by a semitone.
     */
    public static function intervalOffset(string $note, int $interval, bool $flattened = false): string
    {
        $note = self::normaliseNote($note);

        if ($interval < 1) {
            throw new InvalidArgumentException('The interval must be a positive, one-based scale degree.');
        }

        $root = array_search($note, self::NOTES, true);
        $scaleIndex = ($interval - 1) % 7;
        $octaves = intdiv($interval - 1, 7);
        $semitones = self::MAJOR_SCALE_OFFSETS[$scaleIndex] + (12 * $octaves);
        $noteIndex = ($root + $semitones) % 12;

        return ($flattened ? self::FLAT_NOTES : self::NOTES)[$noteIndex];
    }

    /**
     * Return all seven notes in a major scale, starting with the root.
     *
     * $flattened controls enharmonic spelling, not the scale's pitches.
     */
    public static function scale(string $root, bool $flattened = false): array
    {
        $notes = [];

        for ($degree = 1; $degree <= 7; $degree++) {
            $notes[] = self::intervalOffset($root, $degree, $flattened);
        }

        return $notes;
    }

    /** Alias for intervalOffset, retained as a concise public API. */
    public static function interval(string $starting_note, int $interval, bool $flattened = false): string
    {
        return self::intervalOffset($starting_note, $interval, $flattened);
    }

    /** Convert whole tones and semitones to a semitone count. */
    public static function toneToInterval(int $tones = 0, int $semitones = 0): int
    {
        return ($tones * 2) + $semitones;
    }

    private static function normaliseNote(string $note): string
    {
        $note = strtoupper(trim($note));
        $note = str_replace(['DB', 'EB', 'GB', 'AB', 'BB'], ['C#', 'D#', 'F#', 'G#', 'A#'], $note);

        if (! in_array($note, self::NOTES, true)) {
            throw new InvalidArgumentException('Unknown musical note: '.$note);
        }

        return $note;
    }
}
