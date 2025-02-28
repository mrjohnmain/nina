<?php

namespace MrJohnMain\Nina\Services;

use Carbon\Carbon;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Qr {

    protected $qr;
    protected $url;

    public function __construct() {
        $this->qr = QrCode::format('png')
                            ->size(config('nina.qr.size', 200))
                            ->margin(config('nina.qr.margin', 1))
                            ->style(config('nina.qr.style', 'square'))
                            ->eye(config('nina.qr.eye', 'square'));
    }

    public function setLogo() {
        $local_path = config('nina.qr.logo');

        $path = file_exists(base_path($local_path)) ? $local_path : '/public/vendor/mrjohnmain/nina/images/logo/qr.jpg';

        $this->qr->merge($path);
    }

    public function setStyle($style) {
        $this->qr->style = $style;
    }

    public function setEye($style) {
        $this->qr->style = $style;
    }

    public function setMargin($margin) {
        $this->qr->margin = $margin;
    }

    public function setGradient() {
        $from = [255, 0, 0];
        $to = [0, 0, 255];
        
        $this->qr->gradient($from[0], $from[1], $from[2], $to[0], $to[1], $to[2], 'diagonal');
    }

    public function setUrl($url) {
        $this->url = $url;
    }

    public function generate() {

        $url = $this->url ?: request()->headers->get('referer');

        $render = $this->qr->generate(
            $url,
        );

        return response($render)
            ->header('Content-type', 'image/png');
    }
}