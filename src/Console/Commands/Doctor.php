<?php

namespace MrJohnMain\Nina\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use MrJohnMain\Nina\Helpers\User;
use MrJohnMain\Nina\Library\Billing;
use MrJohnMain\Nina\Library\Component;
use MrJohnMain\Nina\Library\Migrations;
use MrJohnMain\Nina\Library\SiteFile;
use MrJohnMain\Nina\Library\StripePayments;
use MrJohnMain\Nina\Localisation\Currency;

/**
 * Checks what most often goes wrong with a site, and says how to put each thing right.
 */
class Doctor extends Command
{
    private const MINIMUM_PHP = '8.4.0';

    private const FIRST_STAFF_LEVEL = 1;

    private const FIRST_ADMIN_LEVEL = 2;

    protected $signature = 'nina:doctor';

    protected $description = 'Check this site is set up properly';

    private int $failures = 0;

    private int $warnings = 0;

    public function handle(): int
    {
        $this->checkApplication();
        $this->checkFiles();

        if ($this->checkDatabaseConnects()) {
            $this->checkMigrations();
            $this->checkAccounts();
            $this->checkComponents();
        }

        $this->newLine();
        $this->line("{$this->failures} problems, {$this->warnings} warnings.");

        return $this->failures ? self::FAILURE : self::SUCCESS;
    }

    private function pass(string $message): void
    {
        $this->line('<info>ok</info>      '.$message);
    }

    private function warning(string $message, string $fix): void
    {
        $this->warnings++;
        $this->line('<comment>warning</comment> '.$message);
        $this->line('        '.$fix);
    }

    private function problem(string $message, string $fix): void
    {
        $this->failures++;
        $this->line('<error>problem</error> '.$message);
        $this->line('        '.$fix);
    }

    private function checkApplication(): void
    {
        version_compare(PHP_VERSION, self::MINIMUM_PHP, '>=')
            ? $this->pass('PHP '.PHP_VERSION)
            : $this->problem('PHP '.PHP_VERSION.' is too old.', 'NINA needs PHP '.self::MINIMUM_PHP.' or newer.');

        filled(config('app.key'))
            ? $this->pass('APP_KEY is set')
            : $this->problem('APP_KEY is not set.', 'Run php artisan key:generate.');

        if (! app()->isProduction()) {
            return;
        }

        config('app.debug')
            ? $this->problem('APP_DEBUG is on in production, so errors show visitors your code.', 'Set APP_DEBUG=false.')
            : $this->pass('APP_DEBUG is off');

        preg_match('/localhost|127\.0\.0\.1/', (string) config('app.url'))
            ? $this->problem('APP_URL is a local address, and requests for any other host are refused.', 'Set APP_URL to the site\'s address.')
            : $this->pass('APP_URL is '.config('app.url'));

        in_array(config('mail.default'), ['log', 'array'])
            ? $this->warning('Mail is only being logged, so nobody gets password resets.', 'Set MAIL_MAILER.')
            : $this->pass('Mail goes through '.config('mail.default'));

        if (config('nina.errors.email')) {
            config('nina.errors.to')
                ? $this->pass('Errors are emailed to '.config('nina.errors.to'))
                : $this->warning('Nobody is emailed about errors.', 'Set ADMIN_EMAIL.');
        }
    }

    private function checkFiles(): void
    {
        foreach ([storage_path(), storage_path('framework/views'), storage_path('framework/cache'), base_path('bootstrap/cache')] as $directory) {
            is_dir($directory) && is_writable($directory)
                ? $this->pass(substr($directory, strlen(base_path()) + 1).' is writable')
                : $this->problem(substr($directory, strlen(base_path()) + 1).' cannot be written to.', 'Give this account and the web server\'s write access.');
        }

        $this->checkOwnership();
        $this->checkSiteFile();

        File::exists(public_path('build/manifest.json'))
            ? $this->pass('Assets have been built')
            : $this->problem('Assets have not been built, so every page fails.', 'Run ./compile.');

        trim(File::get(base_path('bootstrap/app.php'))) === trim(File::get(__DIR__.'/../../../stubs/site/bootstrap/app.php'))
            ? $this->pass('bootstrap/app.php is NINA\'s one line')
            : $this->warning('bootstrap/app.php holds its own code.', 'See "A site with a customised bootstrap/app.php" in the upgrade guide.');
    }

    private function checkSiteFile(): void
    {
        $problems = SiteFile::problems();

        foreach ($problems as $problem) {
            $this->problem($problem, 'See "nina.json" in the documentation.');
        }

        if (! $problems) {
            $this->pass('nina.json has nothing wrong with it');
        }

        if (is_dir(resource_path('views/vendor/nina/admin')) || is_file(resource_path('views/vendor/nina/layouts/admin.blade.php'))) {
            $this->warning('The site has copies of admin views, which are ignored.', 'Delete them from resources/views/vendor/nina, and use nina.json to add to the admin area.');
        }
    }

    /** Blade cannot refresh a compiled view another account owns, which fails the page. */
    private function checkOwnership(): void
    {
        if (! function_exists('posix_geteuid')) {
            return;
        }

        $foreign = collect(File::files(storage_path('framework/views')))
            ->filter(fn ($file) => $file->getOwner() !== posix_geteuid() && ! is_writable($file->getPathname()));

        $foreign->isEmpty()
            ? $this->pass('Compiled views can be refreshed by this account')
            : $this->warning($foreign->count().' compiled views belong to another account, so pages can fail after a view changes.', 'Run php artisan view:clear, and use one account for the shell and the web server if you can.');
    }

    private function checkDatabaseConnects(): bool
    {
        try {
            DB::connection()->getPdo();
            $this->pass('The database connects ('.config('database.default').')');

            return true;
        }
        catch(\Throwable $exception) {
            $this->problem('The database does not connect: '.$exception->getMessage(), 'Check the DB_ settings in .env.');

            return false;
        }
    }

    private function checkMigrations(): void
    {
        $migrator = app('migrator');

        if (! $migrator->repositoryExists()) {
            $this->problem('The database has no migrations table.', 'Run php artisan migrate.');

            return;
        }

        if (Migrations::onOldHistory()) {
            $this->problem('The database is on NINA\'s old migrations.', 'Run php ../nina/bin/nina-upgrade --apply.');

            return;
        }

        $ran = $migrator->getRepository()->getRan();
        $files = array_keys($migrator->getMigrationFiles(array_merge($migrator->paths(), [database_path('migrations')])));
        $pending = array_diff($files, $ran);

        $pending
            ? $this->problem(count($pending).' migrations have not run.', 'Run php artisan migrate.')
            : $this->pass('Every migration has run');

        $data = collect([dirname(__DIR__, 3).'/database/migrations/data', database_path('data'), database_path('migrations/data')])
            ->filter(fn ($path) => is_dir($path))
            ->all();
        $pendingData = array_diff(array_keys($migrator->getMigrationFiles($data)), $ran);

        $pendingData
            ? $this->warning(count($pendingData).' data migrations have not run.', 'See them with php artisan migrate:data --status, then run php artisan migrate:data.')
            : $this->pass('Every data migration has run');
    }

    private function checkAccounts(): void
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        $staff = DB::table('users')->where('level', '>=', self::FIRST_STAFF_LEVEL)->whereNotNull('password')->get(['email', 'password']);
        $weak = $staff->filter(fn ($account) => Hash::check('qwerty', $account->password));

        $weak->isEmpty()
            ? $this->pass('No staff account has the password qwerty')
            : $this->problem('These accounts have the password qwerty: '.$weak->pluck('email')->implode(', '), 'Change them now.');

        DB::table('users')->where('level', '>=', self::FIRST_ADMIN_LEVEL)->exists()
            ? $this->pass('There is an administrator')
            : $this->warning('There is no administrator.', 'Run php artisan nina:install you@example.com.');
    }

    private function checkComponents(): void
    {
        if (Component::use('billing') && ! app(Billing::class)->available()) {
            $this->warning('The billing component is on, but Stripe is not set up, so paid plans are not offered.', 'Set STRIPE_KEY, STRIPE_SECRET and STRIPE_WEBHOOK_SECRET, and stripe_price on the paid plan.');
        }

        if (Component::use('commerce')) {
            if (! app(StripePayments::class)->available()) {
                $this->warning('The commerce component is on, but Stripe is not set up, so nobody can pay.', 'Set STRIPE_KEY, STRIPE_SECRET and STRIPE_WEBHOOK_SECRET.');
            }

            if (in_array(Currency::code(), Currency::UNSUPPORTED)) {
                $this->problem('Payments cannot be taken in '.Currency::code().'.', 'Change COMMERCE_CURRENCY.');
            }

            if (! Component::use('product')) {
                $this->problem('The commerce component is on without products, so there is nothing to sell.', 'Run php artisan nina:component product --enable.');
            }
        }

        if (config('nina.tasks.connection') === 'background' && ! Schema::hasTable('jobs')) {
            $this->problem('Background tasks are on, but there is no jobs table.', 'Run php artisan make:queue-table, then php artisan migrate.');
        }

        if (config('nina.registration.captcha') && blank(config('captcha.secret'))) {
            $this->warning('Registration asks for a captcha, but there are no keys.', 'Set NOCAPTCHA_SECRET and NOCAPTCHA_SITEKEY.');
        }
    }
}
