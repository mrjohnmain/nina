<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use MrJohnMain\Nina\Http\Requests\Version\Release;
use MrJohnMain\Nina\Library\UpgradeState;
use MrJohnMain\Nina\Library\VersionManager;
use Throwable;

class VersionController extends Controller
{
    /**
     * Show the installed NINA version and available upstream releases.
     */
    public function release(Request $request, VersionManager $versions)
    {
        $status = null;
        $statusError = null;

        try {
            $status = $versions->status();
        } catch (Throwable $exception) {
            $statusError = $exception->getMessage();
            Log::error('Unable to load NINA version information.', ['exception' => $exception]);
        }

        return view('nina::admin.version.release')
            ->with('title', 'NINA Version Manager')
            ->with('status', $status)
            ->with('statusError', $statusError)
            ->with('upgrade', (new UpgradeState())->current())
            ->with('runner', $versions->runner());
    }

    /**
     * Ask for the NINA Composer dependency to be upgraded to a selected release tag.
     */
    public function doRelease(Release $request, VersionManager $versions)
    {
        try {
            $versions->requestUpgrade($request->validated()['tag'], $request->user()->id);

            return $this->sendSuccess('The upgrade has been queued.');
        } catch (Throwable $exception) {
            Log::error('NINA version upgrade could not be queued.', ['exception' => $exception]);

            return $this->sendFailure($exception->getMessage(), 500);
        }
    }

    /**
     * How the requested upgrade is getting on.
     */
    public function upgradeStatus(UpgradeState $state)
    {
        return response()->json($state->current() ?? ['status' => null]);
    }
}
