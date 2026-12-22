<?php

namespace MrJohnMain\Nina\Library;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Removes a person's data when their account is closed. A test fails when a table
 * holding personal data appears here in neither list, so that none is forgotten.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Erasure {

    /**
     * Each table's columns that identify the person
     */
    protected const TABLES = [
        'addresses' => ['user_id'],
        'appointment_bookings' => ['email'],
        'dashboard_layouts' => ['user_id'],
        'form_response_recipients' => ['user_id'],
        'help_comments' => ['user_id'],
        'help' => ['user_id'],
        'log_access' => ['user_id', 'email'],
        'log_activity' => ['user_id'],
        'log_categories' => ['user_id'],
        'log_commands' => ['user_id'],
        'log_urls' => ['user_id'],
        'log_views' => ['user_id'],
        'log_visits' => ['user_id'],
        'newsletter_subscribers' => ['email'],
        'password_reset_tokens' => ['email'],
        'permissions' => ['user_id'],
        'registration_tokens' => ['email'],
        'usage_events' => ['user_id'],
        'user_categories' => ['user_id'],
    ];

    /**
     * Tables left alone, and why. A site can still clear these itself if it has
     * no reason to keep them.
     */
    public const KEPT = [
        'users' => 'The caller deletes the account itself',
        'form_fields' => 'Its email column says whether a field holds an address, and is not one',
        'text' => 'Content an author published, which belongs to the site',
        'baskets' => 'Commerce: part of the order record',
        'orders' => 'Commerce: may need to be kept for tax purposes',
        'payments' => 'Commerce: may need to be kept for tax purposes',
        'subscriptions' => 'Billing: Cashier owns these, and needs them to cancel with Stripe',
        'password_reset_tokens' => 'Not used by NINA, which uses password_resets',
        'articles' => 'Content an author published, which belongs to the site',
        'calendars' => 'Content an author published, which belongs to the site',
        'files' => 'Content an author published, which belongs to the site',
        'forms' => 'Content an author published, which belongs to the site',
        'galleries' => 'Content an author published, which belongs to the site',
        'images' => 'Content an author published, which belongs to the site',
        'media' => 'Content an author published, which belongs to the site',
        'pages' => 'Content an author published, which belongs to the site',
        'polls' => 'Content an author published, which belongs to the site',
        'posts' => 'Content an author published, which belongs to the site',
        'products' => 'Content an author published, which belongs to the site',
        'shops' => 'Content an author published, which belongs to the site',
        'videos' => 'Content an author published, which belongs to the site',
    ];

    /**
     * Tables a site has added
     * @var array
     */
    protected static $registered = [];

    /**
     * Add a site's own table
     * @param string $table Table
     * @param array [$columns=['user_id']] Columns that identify the person
     * @return void
     */
    public static function register($table, array $columns = ['user_id']) {
        self::$registered[$table] = $columns;
    }

    /**
     * Every table to clear, with the columns that identify the person
     * @return array
     */
    public static function tables() {
        return array_merge(self::TABLES, array_fill_keys(config('nina.account.erase-tables', []), ['user_id']), self::$registered);
    }

    /**
     * Remove what a user's account has left behind, apart from the account
     * @param \MrJohnMain\Nina\Models\User $user User
     * @return void
     */
    public static function forUser($user) {
        DB::transaction(function() use ($user) {
            // Replies to their tickets are part of those tickets, whoever wrote them
            if(Schema::hasTable('help')) {
                DB::table('help_comments')->whereIn('help_id', DB::table('help')->where('user_id', $user->id)->select('id'))->delete();
            }

            foreach(self::tables() as $table => $columns) {
                if(Schema::hasTable($table)) {
                    DB::table($table)->where(function($query) use ($columns, $user) {
                        foreach($columns as $column) {
                            // Addresses are matched whatever their case, as people type them differently
                            $column === 'email' ? $query->orWhereRaw('lower(' . $column . ') = ?', [strtolower($user->email)]) : $query->orWhere($column, $user->id);
                        }
                    })->delete();
                }
            }

            $user->parameters()->delete();
            $user->notifications()->delete();
        });
    }
}
