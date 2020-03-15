<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ProductOptionTypes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $size = App\ProductOptionType::create([
            'name' => 'Size',
            'reference' => 'size',
            'active' => true
        ]);

        $size->values()->create([
            'name' => 'Extra Large',
            'reference' => 'xl',
            'active' => true
        ]);

        $size->values()->create([
            'name' => 'Large',
            'reference' => 'l',
            'active' => true
        ]);

        $size->values()->create([
            'name' => 'Medium',
            'reference' => 'm',
            'active' => true
        ]);

        $size->values()->create([
            'name' => 'Small',
            'reference' => 's',
            'active' => true
        ]);

        $size->values()->create([
            'name' => 'Extra Small',
            'reference' => 'xs',
            'active' => true
        ]);

        $colour = App\ProductOptionType::create([
            'name' => 'Colour',
            'reference' => 'col',
            'active' => true
        ]);

        $colour->values()->create([
            'name' => 'Black',
            'reference' => 'bk',
            'active' => true
        ]);

        $colour->values()->create([
            'name' => 'Blue',
            'reference' => 'bl',
            'active' => true
        ]);

        $colour->values()->create([
            'name' => 'Brown',
            'reference' => 'bn',
            'active' => true
        ]);

        $colour->values()->create([
            'name' => 'Red',
            'reference' => 'rd',
            'active' => true
        ]);

        $colour->values()->create([
            'name' => 'Green',
            'reference' => 'gr',
            'active' => true
        ]);

        $colour->values()->create([
            'name' => 'Yellow',
            'reference' => 'ye',
            'active' => true
        ]);

        $colour->values()->create([
            'name' => 'Orange',
            'reference' => 'or',
            'active' => true
        ]);

        $colour->values()->create([
            'name' => 'Purple',
            'reference' => 'pu',
            'active' => true
        ]);

        $frame = App\ProductOptionType::create([
            'name' => 'Frame',
            'reference' => 'frame',
            'active' => true
        ]);

        $frame->values()->create([
            'name' => 'None',
            'reference' => 'none',
            'active' => true
        ]);

        $frame->values()->create([
            'name' => 'Card',
            'reference' => 'card',
        ]);

        $frame->values()->create([
            'name' => 'Glass',
            'reference' => 'glass',
            'active' => true,
        ]);

        App\ProductAttributeType::create([
            'name' => 'Artist',
            'reference' => 'artist',
            'active' => true
        ]);

        App\ProductAttributeType::create([
            'name' => 'Date',
            'reference' => 'date',
            'active' => true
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
