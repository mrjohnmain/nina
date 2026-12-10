<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddressTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->unsigned()->index();
            $table->string('line_1')->nullable();
            $table->string('line_2')->nullable();
            $table->string('town')->nullable();
            $table->string('county')->nullable();
            $table->string('postcode')->nullable();
            $table->string('email')->nullable();
            $table->string('telephone_home')->nullable();
            $table->string('telephone_mobile')->nullable();
            $table->boolean('billing')->default(false);
            $table->boolean('delivery')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->integer('address_id')->unsigned()->nullable()->index()->after('voucher_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('addresses');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('address_id');
        });
    }
}
