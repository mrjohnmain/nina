<?php
namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Models\Url;

class UrlController extends Controller {

    /**
     * Show action
     *
     * @param Request $request Request
     * @param string $code Code
     * @return Response
     */
    public function show(Request $request, $code) {
        $url = Url::findByCode($code);

        if(!$url) {
            abort(404);
        }

        $url->log();

        return redirect($url->url);
    }
}
