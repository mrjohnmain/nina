<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use MrJohnMain\Nina\Http\Requests\Qr as QrRequest;
use MrJohnMain\Nina\Services\Qr as QrService;

class QrController extends Controller
{
    /**
     * QR index page
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        return view('nina::common.qr')
                        ->with('url', $request->url ?? $request->headers->get('referer'));
    }

    /**
     * QR index page
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function simple(Request $request)
    {
        $qr = new QrService();

        return $qr->setUrl($request->url ?? $request->headers->get('referer') ?? url('/'))->setLogo()->generate();
    }

    public function store(QrRequest $request)
    {
        $qr = new QrService();

        if($request->logo) {
            $qr->setLogo();
        }

        if($request->style) {
            $qr->setStyle($request->style);
        }

        if($request->eye) {
            $data->setEye($request->eye);
        }

        if($request->gradient) {
            $data->setGradient();
        }

        if($request->url) {
            $data->setUrl($request->url);
        }

        return $qr->generate();
    }
}
