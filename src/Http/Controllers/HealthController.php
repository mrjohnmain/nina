<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Routing\Controller;
use MrJohnMain\Nina\Library\Health;

class HealthController extends Controller
{
    public function show()
    {
        $results = Health::results();
        $ok = ! in_array(false, $results, true);

        return response()->json($results + ['ok' => $ok], $ok ? 200 : 503);
    }
}
