<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use MrJohnMain\Nina\Http\Requests\Version\Release;
use MrJohnMain\Nina\Interfaces\VuePage;
use MrJohnMain\Nina\Library\UpgradeState;
use MrJohnMain\Nina\Library\VersionManager;
use Throwable;

class VersionController extends \MrJohnMain\Nina\Http\Controllers\Controller implements VuePage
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

        $upgrade = (new UpgradeState())->current();

        return Inertia::render('Version', [
            'title' => 'NINA Updates',
            'status' => $status,
            'problem_reading' => $statusError,
            'upgrade' => $upgrade,
            'detached' => $versions->runner() === VersionManager::RUNNER_DETACHED,
            'busy' => in_array($upgrade['status'] ?? null, [UpgradeState::QUEUED, UpgradeState::RUNNING]),
            'can_upgrade' => $status && !empty($status['tags']) && empty($status['remote_error']) && !in_array($upgrade['status'] ?? null, [UpgradeState::QUEUED, UpgradeState::RUNNING, UpgradeState::INTERRUPTED]),
            'urls' => ['release' => route('admin.version.do-release'), 'status' => route('admin.version.status')],
        ]);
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
