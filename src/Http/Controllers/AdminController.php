<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use MrJohnMain\Nina\Interfaces\VuePage;
use MrJohnMain\Nina\Library\Component;
use MrJohnMain\Nina\Library\Dashboard;

class AdminController extends Controller implements VuePage
{
    /**
     * Show the application dashboard.
     *
     * @return \Inertia\Response
     */
    public function index(Request $request)
    {
        $dashboard = new Dashboard($request->user(), $request->query('range'));

        return Inertia::render('Dashboard', [
            'title' => 'Dashboard',
            'range' => $dashboard->range,
            'ranges' => collect(Dashboard::RANGES)->map(fn($range, $key) => ['key' => $key, 'name' => $range[0]])->values(),
            'widgets' => fn() => $dashboard->widgets(),
            'library' => fn() => $dashboard->library()->map(fn($widget, $key) => ['key' => $key] + \Illuminate\Support\Arr::only($widget, ['name', 'description', 'group', 'type']))->values(),
            'widths' => Dashboard::WIDTHS,
            'shortcuts' => $dashboard->shortcuts(),
            'notes' => Component::enabled('text') ? \MrJohnMain\Nina\Models\Text::textFromReference('admin') : '',
        ]);
    }

    /**
     * Keep the widgets someone has chosen
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $dashboard = new Dashboard($request->user());

        $chosen = $request->validate([
            'widgets' => 'present|array|max:100',
            'widgets.*.key' => ['required', 'string', Rule::in($dashboard->library()->keys())],
            'widgets.*.width' => ['required', 'string', Rule::in(array_keys(Dashboard::WIDTHS))],
        ]);

        $dashboard->save($chosen['widgets']);

        return redirect()->back(fallback: route('admin.index'));
    }

    /**
     * Go back to the widgets everyone starts with
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request)
    {
        (new Dashboard($request->user()))->reset();

        return redirect()->back(fallback: route('admin.index'));
    }
}
