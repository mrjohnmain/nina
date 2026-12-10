<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class VatRates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('vat_rates')) {
            return;
        }

        MrJohnMain\Nina\Models\VatRate::create([
            'name' => '0%',
            'value' => 0
        ]);

        MrJohnMain\Nina\Models\VatRate::create([
            'name' => '5%',
            'value' => 5
        ]);

        MrJohnMain\Nina\Models\VatRate::create([
            'name' => '17.5%',
            'value' => 17.5
        ]);

        MrJohnMain\Nina\Models\VatRate::create([
            'name' => '20%',
            'value' => 20
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
