<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Interfaces\VuePage;

/**
 * Someone's own details, which are saved in the same way as on the rest of the site.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class ProfileController extends \MrJohnMain\Nina\Http\Controllers\UserController implements VuePage
{
    use \MrJohnMain\Nina\Traits\Controller\DescribesFields;
    use \MrJohnMain\Nina\Traits\Controller\ShowsDetails;

    /**
     * Show the form
     *
     * @return \Inertia\Response
     */
    public function edit(Request $request)
    {
        $user = $request->user();

        return $this->details('Your details', ['blocks' => [$this->formBlock('Your details', route('admin.profile.update'), [
            $this->field('name', 'Name', 'text', $user->name, ['required' => true]),
            $this->field('email', 'Email', 'email', $user->email, ['required' => true]),
            $this->field('password', 'New password', 'password', '', ['half' => true, 'help' => 'Leave this empty to keep the one you have.']),
            $this->field('password_confirmation', 'New password again', 'password', '', ['half' => true]),
            $this->field('current_password', 'Current password', 'password', '', ['help' => 'Needed to change your email or password.']),
        ], ['method' => 'put'])]]);
    }
}
