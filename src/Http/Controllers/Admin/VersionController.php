<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Library\Git;
use MrJohnMain\Nina\Http\Requests\Version\Release;
use MrJohnMain\Nina\Http\Requests\Version\Commit;

class VersionController extends Controller
{
    /**
     * Release
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function release(Request $request)
    {
        return view('nina::admin.version.release')
                    ->with('title', 'Version Release Tool');
    }

    /**
     * Commit
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function commit(Request $request)
    {
        return view('nina::admin.version.commit')
                    ->with('title', 'Version Commit Tool');
    }

    /**
     * Release
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function doRelease(Release $request)
    {
        if(Git::checkout($request->tag)) {
            return $this->sendSuccess('Platform updated to version ' . $request->tag);
        }

        return $this->sendFailure('Update failed');
    }

    /**
     * Commit
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function doCommit(Commit $request)
    {
        if(Git::commit($request->message)) {
            return $this->sendSuccess('Changes committed');
        }

        return $this->sendFailure('Commit failed');
    }
}
