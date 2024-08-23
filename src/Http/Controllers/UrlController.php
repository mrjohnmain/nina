<?php
namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Library\Url;
use MrJohnMain\Nina\Http\Requests\Url as UrlRequest;

class UrlController extends BaseController {

    /**
     * Generate code
     *
     * @return Response
     */
    public function generate(UrlRequest $request) {
        if($url = Url::generate($request->url, $request->code))
            return $this->sendResponse($url->code);

        abort(404);
    }

    /**
     * Validate code
     *
     * @return Response
     */
    public function code(Request $request)
    {
        $valid = false;

        if($request->filled('code')) {
            $valid = (Url::where('code', $request->code)->count() == 0);
        }

        return response()->json($valid);
    }

    /**
     * Show action
     *
     * @param Request $request Request
     * @param string $code Code
     * @return Response
     */
    public function show(Request $request, $code) {

        $url = \App\Model\Url::findByCode($code)

        if(!$url) {
            abort(404);
        }

        $url->log();
        return redirect($url->url);
    

    }
}