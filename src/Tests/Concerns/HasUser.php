<?php
namespace MrJohnMain\Nina\Tests\Concerns;

use MrJohnMain\Nina\Models\User;

trait HasUser
{
    /**
     * Create a test user with optional admin level.
     *
     * @param string|null $admin_level
     * @return User
     */
    protected function createUser(?string $admin_level = null): User
    {
        // Get current user observers.
        $user_event_dispatchers = User::getEventDispatcher();

        // Remove user observers since we can't create a test user with admin level override to authenticate.
        User::unsetEventDispatcher();

        // Create user from factory and get its id.
        $user_id = User::factory(1)->adminLevel($admin_level ?? 1)->create()->value('id');

        $user = User::find($user_id);

        // Restore user observers.
        User::setEventDispatcher($user_event_dispatchers);

        return $user;
    }
}