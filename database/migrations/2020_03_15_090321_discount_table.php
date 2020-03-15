<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DiscountTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('reference');
            $table->string('name');
            $table->decimal('value', 5, 2)->default(0);
            $table->boolean('percentage')->default(false);
            $table->timestamp('start_at')->nullable();
            $table->timestamp('end_at')->nullable();
            $table->timestamp('used_at')->nullable();
            $table->integer('max_uses')->default(0);
            $table->integer('uses')->default(0);
            $table->boolean('active')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->integer('voucher_id')->unsigned()->nullable()->index()->after('currency_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vouchers');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('voucher_id');
        });
    }
}
