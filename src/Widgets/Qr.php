<?php

namespace MrJohnMain\Nina\Widgets;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Base;
use MrJohnMain\Nina\Interfaces\Widget;
use MrJohnMain\Nina\Services\Qr as QrService;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Qr implements Widget {

    /**
     * Constructor
     * @param Base $form The form
     */
    public function __construct(?Base $model = null) {
    }

    /**
     * Process any submission logic
     * @param Request $request Request
     * @return \MrJohnMain\Nina\Models\FormResponse|false
     */
    public function process(Request $request) {

        //if(config('app.env') != 'local') {
            if(!request()->validate(['g-recaptcha-response' => 'required|captcha'])) {
                return false;
            }
        //}

        $qr = new QrService();

        if($request->logo) {
            $qr->setLogo();
        }

        if($request->style) {
            $qr->setStyle($request->style);
        }

        if($request->eye) {
            $qr->setEye($request->eye);
        }

        if($request->gradient) {
            $qr->setGradient();
        }

        if($request->url) {
            $qr->setUrl($request->url);
        }

        return $qr->generate(true);
    }

    /**
     * Check if we have an uploaded file
     * @return string
     */
    public function render() {
        return view('nina::widget.qr')
                    ->render();
    }

    /**
     * Load by reference or ID
     * @param string [$reference=null] Reference
     * @return Widget
     */
    public static function load($reference = null) {
        return new self();
    }
}