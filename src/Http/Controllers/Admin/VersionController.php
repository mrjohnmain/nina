<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Library\Git;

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
    public function doRelease(Request $request)
    {
        if(Git::update()) {
            return $this->sendSuccess('Platform updated to latest version');
        }

        return $this->sendFailure('Update failed');
    }

    /**
     * Commit
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function doCommit(Request $request)
    {
        return redirect()->route('admin.version.release')
                            ->with('message', 'Commit Completed Successfully');
    }
}
