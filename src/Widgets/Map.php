<?php

namespace MrJohnMain\Nina\Widgets;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Library\Information;
use MrJohnMain\Nina\Models\Base;
use MrJohnMain\Nina\Interfaces\Widget;

/**
 * A map with a pin, needing no API key. Coordinates use OpenStreetMap, and an address Google Maps,
 * as OpenStreetMap's embed cannot look an address up. With no reference it shows the address in the
 * admin area's information: Widget::map(), Widget::map('51.5034,-0.1276') or Widget::map('10 Downing Street, London')
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Map implements Widget {

    /** How far either side of a pin the map shows, in degrees, which is a few streets */
    protected const SPAN = 0.006;

    protected const COORDINATES = '/^\s*(-?\d{1,2}(?:\.\d+)?)\s*,\s*(-?\d{1,3}(?:\.\d+)?)\s*$/';

    protected $place;

    public function __construct(?Base $model = null) {
    }

    /**
     * Nothing is sent to the server
     * @return false
     */
    public function process(Request $request) {
        return false;
    }

    public function render() {
        return view('nina::widget.map')
                    ->with('place', $this->place)
                    ->with('embed', $this->embedUrl())
                    ->with('link', $this->linkUrl())
                    ->render();
    }

    /**
     * Latitude and longitude, if the place is given as them and they are on the Earth
     * @return array|null
     */
    public function coordinates() {
        if(!preg_match(self::COORDINATES, $this->place, $parts) || abs($parts[1]) > 90 || abs($parts[2]) > 180) {
            return null;
        }

        return [(float) $parts[1], (float) $parts[2]];
    }

    public function embedUrl() {
        if($coordinates = $this->coordinates()) {
            [$latitude, $longitude] = $coordinates;

            return 'https://www.openstreetmap.org/export/embed.html?' . http_build_query([
                'bbox' => implode(',', [$longitude - self::SPAN, $latitude - self::SPAN / 2, $longitude + self::SPAN, $latitude + self::SPAN / 2]),
                'layer' => 'mapnik',
                'marker' => $latitude . ',' . $longitude,
            ]);
        }

        return 'https://maps.google.com/maps?' . http_build_query(['q' => $this->place, 'z' => 15, 'output' => 'embed']);
    }

    public function linkUrl() {
        if($coordinates = $this->coordinates()) {
            [$latitude, $longitude] = $coordinates;

            return 'https://www.openstreetmap.org/?' . http_build_query(['mlat' => $latitude, 'mlon' => $longitude]) . '#map=17/' . $latitude . '/' . $longitude;
        }

        return 'https://www.google.com/maps/search/?' . http_build_query(['api' => 1, 'query' => $this->place]);
    }

    /**
     * @param string [$reference=null] Coordinates, or an address, or nothing for the address information
     * @return Widget|false
     */
    public static function load($reference = null) {
        $map = new self();
        // An address written over several lines reads as one
        $map->place = trim(preg_replace('/\s*\R\s*/', ', ', strip_tags((string) ($reference ?: Information::get('address', '')))));

        return $map->place === '' ? false : $map;
    }
}
