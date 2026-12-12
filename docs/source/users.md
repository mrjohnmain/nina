# Users and access

## Levels

Each user has a level, and the higher levels include those below.

| Level | Name | Check | Middleware | Can use |
| --- | --- | --- | --- | --- |
| 0 | Standard | `isStandard()` | `auth` | Their own account, help tickets and addresses |
| 1 | Author | `isAuthor()` | `author` | The admin area, with content such as posts and pages |
| 2 | Admin | `isAdmin()` | `admin` | Users, registration tokens, forms, products and commerce |
| 3 | Super | `isSuper()` | `super` | Settings and information |
| 4 | Mega | `isMega()` | `mega` | Installing new releases |

`php artisan nina:install` creates the first administrator at level 4. `$user->text_level` gives the name.

```blade
@if($user->isAdmin())
    <a href="{{ route('admin.index') }}">Admin</a>
@endif
```

`$user` is in every view, and for a guest is an empty model, so these checks are safe.

## Logging in

Laravel's authentication routes are registered with views you can replace, such as
`resources/views/auth/login.blade.php`.

| Setting | What it does |
| --- | --- |
| `nina.auth.home` | Where people go after logging in |
| `nina.auth.password-link-days` | How long a first-password link lasts |

- Deactivating a user (`active`) logs them out on their next request.
- Logging out is POST only, so use class `post-link`.
- Changing your own email or password needs your current password.
- Attempts are rate limited.

## Registration

| `nina.registration.mode` | Who can register |
| --- | --- |
| `invite` | Only people with a registration token, which is the default |
| `open` | Anyone, and invitations keep working |

With `open`, also set:

```php
// config/nina.php
'registration' => [
    'mode' => 'open',
    'captcha' => true,      // Outside local, with NOCAPTCHA_SECRET and NOCAPTCHA_SITEKEY
    'redirect' => '/start',
],
'auth' => [
    'email-verification' => true,
],
```

### Invitations

With the `registration` component on, `/admin/registration-token` creates invitations, which can set
the new user's level and categories. They last for `nina.registration-token.expiry-days`.

### Confirming email addresses

Set `nina.auth.email-verification`, and have the site's user implement `MustVerifyEmail`:

```php
class User extends \MrJohnMain\Nina\Models\User implements \Illuminate\Contracts\Auth\MustVerifyEmail
{
}
```

Changing an email address then needs confirming again, automatically. Protect routes with `verified`.

## Parameters

Extra fields on a record, without a migration, defined in `nina.json`. They appear in the admin forms
automatically for models using `Parameterable`, which include users.

```json
{
    "parameters": {
        "user": {
            "max_designs": { "name": "Max Number of Designs", "type": "number", "required": false }
        }
    }
}
```

The types include `number`, `textarea` and `checkbox`. See `nina::common.parameter` for the rest.

```php
$user->getParameterValue('max_designs');
$user->setParameter('max_designs', 5);
```

## Permissions

Named abilities, separate from levels, ticked for each user in `/admin/user`.

```json
{
    "permissions": {
        "full_access": "Full Access"
    }
}
```

```php
$user->hasPermission('full_access');
\MrJohnMain\Nina\Library\Permission::usersWithPermission('full_access');
```

## Closing accounts

With the `account` component on, `/account` lets someone delete their own account, after entering
their password. It:

1. calls `beforeClosing()` on the site's user, for anything only the site knows about
2. clears what is linked to them, through `Erasure`
3. cancels any subscription
4. deletes the account permanently

Orders and payments are kept, as they may be needed for tax.

```php
// config/nina.php
'account' => [
    'closed-message' => 'Your account has been deleted.',
    'erase-tables' => ['design_reports'],
],
```

Or from a provider, with other columns:

```php
\MrJohnMain\Nina\Library\Erasure::register('messages', ['sender_id', 'recipient_id']);
```

NINA's tests fail if a new table of NINA's holding personal data is neither cleared nor listed with a
reason for keeping it.

## Addresses

`/user/{user}/address` manages billing and delivery addresses. `$user->address_billing` and
`$user->address_delivery` return them.

## Who to notify

`MrJohnMain\Nina\Helpers\User::notifiable()` and `notifiables()` find who should get notifications,
falling back to any administrator.
