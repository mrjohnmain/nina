<?php

namespace MrJohnMain\Nina\Services;

use Carbon\Carbon;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Music {

    final static $notes = ['C', 'C#', 'D', 'D#', 'E', 'F', 'F#', 'G', 'G#', 'A', 'A#', 'B'];
    final static $tones = [2, 2, 1, 2, 2, 2, 1];

    /**
     * Get notes of a major chord
     * @param string $chord The chord name
     * @return array
     */
    public static function major(string $chord) {
        //1st, 3rd, 5th
        $root_index = array_search($chord);
        $third = self::intervalOffset($chord, 3);
        $fifth = self::intervalOffset($chord, 5);

        return [$chord, $third, $fifth];
    }

    /**
     * Get notes of a major chord
     * @param string $chord The chord name
     * @return array
     */
    public static function intervalOffset(string $note, $interval, $flattened = false) {
        //1st, 3rd, 5th
        $root_index = array_search($chord, self::$notes);


        $third = $root_index + self::toneToInterval($chord, 3);
        $fifth = $root_index + self::toneToInterval($chord, 5);
        $third = $root_index + self::toneToInterval()

        return [$chord, $third, $fifth];
    }

    /**
     * Get notes of a major chord
     * @param string $name The chord name
     * @return array
     */
    public static function interval(string $starting_note, int $interval) {
        
        
    }

    /**
     * Get notes of a major chord
     * @param integer $tones Numer of tones
     * @param integer $semitones Numer of semitones
     * @return integer
     */
    public static function toneToInterval(int $tones = 0, int $semitones = 0) {
        return ($tones * 2) + $semitones;
    }

}