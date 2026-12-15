<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * What the basket, checkout and payments need beyond the original tables.
 */
return new class extends Migration
{
    private const COLUMNS = [
        'baskets' => ['token', 'voucher_id'],
        'basket_items' => ['basket_id'],
        'orders' => ['name', 'email', 'telephone', 'billing_address', 'delivery_address', 'delivery_method', 'subtotal', 'discount', 'delivery', 'vat', 'stock_held'],
        'order_items' => ['order_id', 'shop_id', 'product_combination_id', 'vat_rate', 'vat', 'discount'],
        'payments' => ['provider', 'provider_session', 'provider_reference', 'refunded'],
        'currencies' => ['code'],
    ];

    private const INDEXES = [
        'baskets' => ['token', 'voucher_id'],
        'basket_items' => ['basket_id'],
        'order_items' => ['order_id', 'shop_id', 'product_combination_id'],
        'orders' => ['reference'],
        'payments' => ['provider_session', 'provider_reference'],
        'currencies' => ['code'],
    ];

    /** Those with an exchange rate, which had too few places for most currencies. */
    private const EXCHANGED = ['currencies', 'orders', 'order_items', 'payments'];

    /** Those that had one option, and the tables which let them have several. */
    private const CHOSEN = ['basket_items' => ['basket_item_options', 'basket_item_id'], 'order_items' => ['order_item_options', 'order_item_id']];

    public function up(): void
    {
        Schema::table('baskets', function (Blueprint $table) {
            $table->string('token', 64)->nullable();
            $table->unsignedInteger('voucher_id')->nullable();
        });

        Schema::table('basket_items', function (Blueprint $table) {
            $table->unsignedInteger('basket_id')->nullable();
            $table->unsignedInteger('vat_rate_id')->nullable()->change();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('cost', 10, 2)->default(0)->change();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('telephone')->nullable();
            $table->text('billing_address')->nullable();
            $table->text('delivery_address')->nullable();
            $table->string('delivery_method')->nullable();
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('delivery', 10, 2)->default(0);
            $table->decimal('vat', 10, 2)->default(0);
            $table->boolean('stock_held')->default(false);
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->decimal('cost', 10, 2)->default(0)->change();
            $table->unsignedInteger('vat_rate_id')->nullable()->change();
            $table->unsignedInteger('order_id')->nullable();
            // Where it was sold, which a product can later leave
            $table->unsignedInteger('shop_id')->nullable();
            // Where its stock came from, if not from its options, so that it goes back there
            $table->unsignedInteger('product_combination_id')->nullable();
            $table->decimal('vat_rate', 5, 2)->default(0);
            $table->decimal('vat', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->decimal('cost', 10, 2)->default(0)->change();
            $table->string('provider')->nullable();
            $table->string('provider_session')->nullable();
            $table->string('provider_reference')->nullable();
            $table->decimal('refunded', 10, 2)->default(0);
        });

        Schema::table('currencies', fn (Blueprint $table) => $table->string('code', 3)->nullable());

        foreach (self::INDEXES as $name => $columns) {
            Schema::table($name, fn (Blueprint $table) => array_map(fn ($column) => $table->index([$column], $name.'_'.$column.'_index'), $columns));
        }

        foreach (self::EXCHANGED as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->decimal('exchange_rate', 16, 6)->default(1)->change());
        }

        foreach (self::CHOSEN as $name => [$options, $key]) {
            Schema::create($options, function (Blueprint $table) use ($key) {
                $table->increments('id');
                $table->unsignedInteger($key);
                $table->unsignedInteger('product_option_id')->index();

                $table->unique([$key, 'product_option_id']);
            });

            DB::table($options)->insertUsing([$key, 'product_option_id'], DB::table($name)->whereNotNull('product_option_id')->select('id', 'product_option_id'));

            Schema::table($name, function (Blueprint $table) use ($name) {
                $table->dropIndex($name.'_product_option_id_index');
                $table->dropColumn('product_option_id');
            });
        }

        // Others have no code until someone sets their rate, as they would be sold at par with the pound
        DB::table('currencies')->where('id', DB::table('currencies')->where('symbol', '£')->min('id'))->update(['code' => 'GBP']);

        // Refunds used to be all or nothing
        DB::table('payments')->whereNotNull('refunded_at')->update(['refunded' => DB::raw('cost')]);
    }

    /**
     * Costs and rates keep their decimal places, as going back would lose them. Only one of a
     * line's options can be kept.
     */
    public function down(): void
    {
        foreach (self::CHOSEN as $name => [$options, $key]) {
            Schema::table($name, fn (Blueprint $table) => $table->unsignedInteger('product_option_id')->nullable()->index($name.'_product_option_id_index'));

            DB::table($name)->update(['product_option_id' => DB::table($options)->whereColumn($key, $name.'.id')->selectRaw('min(product_option_id)')]);

            Schema::drop($options);
        }

        // Only those still there, as a later migration may have dropped one it also adds for older sites
        foreach (self::INDEXES as $name => $columns) {
            $present = array_filter($columns, fn ($column) => Schema::hasIndex($name, [$column]));

            Schema::table($name, fn (Blueprint $table) => array_map(fn ($column) => $table->dropIndex($name.'_'.$column.'_index'), $present));
        }

        foreach (self::COLUMNS as $name => $columns) {
            Schema::table($name, fn (Blueprint $table) => $table->dropColumn($columns));
        }
    }
};
