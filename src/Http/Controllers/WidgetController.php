<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use MrJohnMain\Nina\Library\Widget;

class WidgetController extends Controller
{
    /**
     * Store a response
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function store(Request $request, $type, $reference = null)
    {
        if($response = Widget::process($request, $type, $reference)) {
            if($response instanceof Response) {
                return $response;
            }

            return $this->sendSuccess($response);
        }

        abort(404);
    }

    /**
     * Count a use a widget's script reports, such as a roll of the dice, which never reaches the server otherwise
     *
     * @return \Illuminate\Http\Response
     */
    public function usage(Request $request, $type)
    {
        // Only widgets that exist, so that nothing else can be counted
        abort_unless(Widget::className($type), 404);

        $input = $request->validate([
            'action' => ['required', 'string', function($attribute, $value, $fail) use ($type) {
                if(!\MrJohnMain\Nina\Library\WidgetUsage::reportable($type, $value)) {
                    $fail('That is not something this widget does.');
                }
            }],
            'reference' => ['nullable', 'string', 'regex:' . \MrJohnMain\Nina\Library\WidgetUsage::REFERENCE_PATTERN],
        ]);

        // The page is the one the request came from, not whatever the script says
        \MrJohnMain\Nina\Library\WidgetUsage::record($type, $input['action'], $input['reference'] ?? null, \MrJohnMain\Nina\Library\WidgetUsage::referringPage());

        return response()->noContent();
    }
}
