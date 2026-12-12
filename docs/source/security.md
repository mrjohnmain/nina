# Security

## What is on by default

| Protection | How it works |
| --- | --- |
| Host checks | Requests for anything but the `APP_URL` domain and its subdomains are refused outside local, which stops forged hosts reaching password reset links |
| CSRF | On for every form, with tokens added to jQuery's requests |
| Rich text | Scripts and event handlers are removed when saved |
| Security headers | `nina.security.headers` on each response |
| Sign-in links | First-password links are signed, and expire |
| Rate limits | Logging in, checkout, voucher codes, widgets and new image sizes |
| Payments | Card details only go to Stripe. Webhooks are ignored unless their signature can be checked |
| Orders | Seen only by their owner, administrators, or through the signed link in an email |
| Deactivation | A deactivated user is logged out on their next request |
| State changes | Logging out and other actions are POST only |
| Honeypot | On every built form |
| Sensitive fields | `User::PROTECTED_FROM_FORMS` columns are never taken from a form |

## Settings to check

### Trusted hosts

```php
'security' => ['trusted-hosts' => ['^other-domain\.com$']],
```

### Behind a load balancer

Without this, every visitor appears to come from the balancer, and they all share one set of rate
limits.

```php
'security' => ['trusted-proxies' => ['10.0.0.1']],
```

### CSRF exceptions

Only for paths that check something else instead, such as a signature.

```php
'security' => ['csrf-except' => ['incoming/webhook']],
```

## Content Security Policy

Off by default, as a site's own inline scripts need a nonce to run.

1. Set `NINA_CSP=report-only`.
2. Open every kind of page, and watch the browser's console.
3. Add a nonce to any script it reports. `nina-upgrade` also lists them.
4. Add outside sources to `nina.security.csp-additions`.
5. Set `NINA_CSP=enforce`.

```blade
<script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">
```

```php
'security' => ['csp-additions' => ['script-src' => ['https://example.com']]],
```

## Accounts to check

`php artisan nina:doctor` looks for staff with the password `qwerty`, which old installs created. It
also checks there is an administrator. `nina-upgrade` adds accounts with no password, as before
NINA 2 a guest who knew the ID and email of one could claim it.

## Personal data

- `php artisan nina:prune-logs` removes old logs. Set `nina.log.retention-days` to match your privacy
  policy, as the default keeps them for ever.
- [Closing an account](users.html) clears what is linked to it.
- The cookie consent banner is on by default.

## Releases

`NINA_UPGRADE_RUNNER=scheduled` is recommended. Otherwise the web server's account needs write access
to `vendor` and the deploy key, which turns any file-write bug into running code. See
[Operations](operations.html).
