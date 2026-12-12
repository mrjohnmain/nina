<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use MrJohnMain\Nina\Library\Component;
use MrJohnMain\Nina\Library\Permission;
use MrJohnMain\Nina\Models\User;

class UserController extends ResourceController
{
    protected const SEARCHED = ['name', 'email'];

    protected const LEVELS = ['Standard', 'Author', 'Admin', 'Super', 'Mega'];

    protected const ADMIN_LEVEL = 2;

    protected function columns() {
        return [
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'email', 'label' => 'Email'],
            ['key' => 'level', 'label' => 'Level', 'value' => 'text_level'],
            ['key' => 'created_at', 'label' => 'Joined', 'type' => 'date'],
            ['key' => 'active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function filters() {
        return parent::filters() + ['staff' => ['Staff', fn($query) => $query->where('level', '>', 0)]];
    }

    protected function sections($user) {
        $highest = min(request()->user()->level, count(self::LEVELS) - 1);

        return [
            ['title' => 'Details', 'fields' => [
                $this->field('name', 'Name', 'text', $user->name, ['required' => true]),
                $this->field('email', 'Email', 'email', $user->email, ['required' => true]),
                $this->field('alias', 'Alias', 'text', $user->getRawOriginal('alias'), ['half' => true, 'help' => 'Shown in place of their name.']),
                $this->field('role', 'Role', 'text', $user->role, ['half' => true]),
                ...$this->addressFields($user, 'billing', ['telephone_home' => 'Home telephone', 'telephone_mobile' => 'Mobile telephone']),
            ]],
            $user->exists ? ['title' => 'Password', 'fields' => [
                $this->field('password', 'New password', 'password', '', ['half' => true, 'help' => 'Leave this empty to keep the one they have.']),
                $this->field('password_confirmation', 'New password again', 'password', '', ['half' => true]),
            ]] : null,
            ...$this->addresses($user),
            $this->siteFields($user),
            ['title' => 'Access', 'aside' => true, 'fields' => [
                $this->field('active', 'Active', 'switch', $user->exists ? (bool) $user->active : true, ['help' => 'They cannot log in otherwise.']),
                $this->field('level', 'Level', 'select', (int) $user->level, ['options' => $this->options(array_slice(self::LEVELS, 0, $highest + 1)), 'required' => true]),
                $this->field('notifications', 'Email them notifications', 'switch', (bool) $user->notifications, ['when' => ['field' => 'level', 'in' => range(self::ADMIN_LEVEL, count(self::LEVELS) - 1)]]),
            ]],
            ...$this->permissions($user),
            Component::enabled('category') ? $this->categories($user) : null,
        ];
    }

    protected function addressFields($user, $type, array $fields) {
        $address = $user->getAddress($type);

        return collect($fields)->map(fn($label, $name) => $this->field([$name, $type], $label, 'text', $address->$name, ['half' => !str_starts_with($name, 'line')]))->values()->all();
    }

    /** Only a shop has anywhere to deliver to */
    protected function addresses($user) {
        $lines = ['line_1' => 'Address line 1', 'line_2' => 'Address line 2', 'town' => 'Town', 'county' => 'County', 'postcode' => 'Postcode'];

        if(!Component::enabled('commerce')) {
            return [['title' => 'Address', 'fields' => $this->addressFields($user, 'billing', $lines)]];
        }

        $only_for_another_address = ['when' => ['field' => 'use_address_billing', 'in' => [false]]];

        return [
            ['title' => 'Billing address', 'fields' => $this->addressFields($user, 'billing', $lines)],
            ['title' => 'Delivery address', 'fields' => [
                $this->field('use_address_billing', 'Deliver to the billing address', 'switch', !$user->addresses()->delivery()->exists()),
                ...array_map(fn($field) => $field + $only_for_another_address, $this->addressFields($user, 'delivery', $lines)),
            ]],
        ];
    }

    /** Those in the site's nina.json, which can be in groups */
    protected function permissions($user) {
        $config = Permission::load();
        $groups = array_filter(['Permissions' => (array) ($config->permissions ?? [])] + array_map(fn($group) => (array) $group, (array) ($config->permission_groups ?? [])));

        return collect($groups)->map(fn($permissions, $title) => [
            'title' => $title,
            'aside' => true,
            'fields' => collect($permissions)->map(fn($name, $key) => $this->field(['permissions', $key], $name, 'switch', (bool) $user->hasPermission($key)))->values()->all(),
        ])->values()->all();
    }

    /**
     * Form input that is safe to write to a user
     * @param \Illuminate\Http\Request $request Request
     * @return array
     */
    protected function input($request)
    {
        $input = $request->except(User::PROTECTED_FROM_FORMS);

        unset($input['password']);

        if($request->password) {
            $input['password'] = \Hash::make($request->password);
        }

        return $input;
    }

    /**
     * Check if can edit
     * @param \MrJohnMain\Nina\Models\User $user User
     * @return boolean
     */
    protected function canEdit($user)
    {
        return $user->level <= \Auth::user()->level;
    }

    /**
     * Check if can delete
     * @param \MrJohnMain\Nina\Models\User $user User
     * @return boolean
     */
    protected function canDelete($user)
    {
        return $this->canEdit($user);
    }

    /**
     * Generate model class name
     * @return string
     */
    protected function getClassName() {
        return config('auth.providers.users.model', '\MrJohnMain\Nina\Models\\' . $this->getBaseName());
    }
}
