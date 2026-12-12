<?php

namespace MrJohnMain\Nina\Tests\Feature\Commerce;

use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use MrJohnMain\Nina\Tests\CommerceTestCase;

/**
 * Moves a database from before the checkout was finished onto the new columns.
 */
class CommerceMigrationTest extends CommerceTestCase
{
    private const UPDATES = __DIR__.'/../../../database/migrations/updates/';

    protected function connectionsToTransact(): array
    {
        return [];
    }

    protected function setUp(): void
    {
        RefreshDatabaseState::$migrated = false;

        parent::setUp();
    }

    protected function tearDown(): void
    {
        RefreshDatabaseState::$migrated = false;

        parent::tearDown();
    }

    private function commerce(): object
    {
        return require self::UPDATES.'commerce/2026_12_12_100100_complete_commerce.php';
    }

    public function test_existing_records_keep_their_meaning(): void
    {
        $migration = $this->commerce();
        $migration->down();
        DB::table('currencies')->insert([['name' => 'Pound', 'symbol' => '£'], ['name' => 'Pound again', 'symbol' => '£']]);
        DB::table('payments')->insert([['currency_id' => 1, 'reference' => 'a', 'cost' => 12, 'refunded_at' => now()], ['currency_id' => 1, 'reference' => 'b', 'cost' => 5, 'refunded_at' => null]]);

        $migration->up();

        $this->assertSame(['GBP', null], DB::table('currencies')->orderBy('id')->pluck('code')->all());
        $this->assertEquals([12, 0], DB::table('payments')->orderBy('id')->pluck('refunded')->all());
    }

    public function test_an_option_already_chosen_is_kept_both_ways(): void
    {
        $migration = $this->commerce();
        $migration->down();
        DB::table('basket_items')->insert([['product_id' => 1, 'product_option_id' => 7, 'vat_rate_id' => 1], ['product_id' => 2, 'product_option_id' => null, 'vat_rate_id' => 1]]);

        $migration->up();
        $this->assertSame([7], DB::table('basket_item_options')->pluck('product_option_id')->all());

        $migration->down();
        $this->assertSame([7, null], DB::table('basket_items')->orderBy('id')->pluck('product_option_id')->all());
    }

    public function test_costs_can_have_pence(): void
    {
        $this->assertEquals(12.34, $this->product(['cost' => 12.34])->fresh()->cost);
        $this->assertContains(Schema::getColumnType('products', 'cost'), ['decimal', 'numeric']);
    }
}
