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

        $path = ($local_path && file_exists(base_path($local_path))) ? $local_path : '/public/vendor/mrjohnmain/nina/images/logo/qr.png';

        if(file_exists(base_path($path))) {
            $this->qr->merge($path);
        }

        return $this;
    }

    public function setStyle($style) {
        $this->qr->style($style); // square, dot, and round
        return $this;
    }

    public function setEye($eye) {
        $this->qr->eye($eye); // circle and square
        return $this;
    }

    public function setMargin($margin) {
        $this->qr->margin($margin); //1-4
        return $this;
    }

    public function setSize($size) {
        $this->qr->size($size); //1-4
        return $this;
    }

    public function setGradient() {
        $from = [255, 0, 0];
        $to = [0, 0, 255];
        
        $this->qr->gradient($from[0], $from[1], $from[2], $to[0], $to[1], $to[2], 'diagonal');
        return $this;
    }

    public function setUrl($url) {
        $this->url = $url;
        return $this;
    }

    public function generate($base64 = false) {

        $url = $this->url ?: request()->headers->get('referer');

        $render = $this->qr->generate(
            $url,
        );

        if($base64) {
            $render = base64_encode($render);
        }

        return response($render)
            ->header('Content-type', 'image/png');
    }
}