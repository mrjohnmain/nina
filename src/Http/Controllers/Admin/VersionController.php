<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use MrJohnMain\Nina\Http\Requests\Version\Commit;
use MrJohnMain\Nina\Http\Requests\Version\Release;
use MrJohnMain\Nina\Library\Git;
use MrJohnMain\Nina\Library\VersionManager;
use Throwable;

class VersionController extends Controller
{
    /**
     * Show installed Nina version and available releases.
     */
    public function release(Request $request, VersionManager $versions)
    {
        $status = null;
        $statusError = null;

        try {
            $status = $versions->status();
        } catch (Throwable $exception) {
            $statusError = $exception->getMessage();
            Log::error('Unable to load Nina version information.', ['exception' => $exception]);
        }

        return view('nina::admin.version.release')
            ->with('title', 'Nina Version Manager')
            ->with('status', $status)
            ->with('statusError', $statusError);
    }

    /**
     * Retain the existing local-only commit screen.
     */
    public function commit(Request $request)
    {
        return view('nina::admin.version.commit')
            ->with('title', 'Version Commit Tool');
    }

    /**
     * Upgrade the Nina Composer dependency to a selected release tag.
     */
    public function doRelease(Release $request, VersionManager $versions)
    {
        // Composer, migrations and the frontend build can take longer than the
        // normal PHP request limit. The process itself has explicit timeouts.
        if (function_exists('set_time_limit')) {
            @set_time_limit(0);
        }

        try {
            $message = $versions->upgrade($request->validated()['tag']);

            return $this->sendSuccess($message);
        } catch (Throwable $exception) {
            Log::error('Nina version upgrade failed.', ['exception' => $exception]);

            return $this->sendFailure($exception->getMessage(), 500);
        }
    }

    /**
     * Existing commit functionality is deliberately separate from releases.
     */
    public function doCommit(Commit $request)
    {
        if (Git::commit($request->message)) {
            return $this->sendSuccess('Changes committed');
        }

        return $this->sendFailure('Commit failed');
    }
}
