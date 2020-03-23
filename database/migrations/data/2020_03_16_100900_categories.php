<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Categories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $painting = App\Category::create([
            'name' => 'Painting',
            'active' => true
        ]);

        $jewellery = App\Category::create([
            'name' => 'Jewellery',
            'active' => true
        ]);

        $stitchcraft = App\Category::create([
            'name' => 'Stitchcraft',
            'active' => true
        ]);

        $wood = App\Category::create([
            'name' => 'Wood',
            'active' => true
        ]);

        $oil = $painting->children()->create([
            'name' => 'Oil',
            'active' => true
        ]);

        $watercolour = $painting->children()->create([
            'name' => 'Watercolour',
            'active' => true
        ]);

        $landscape = $oil->children()->create([
            'name' => 'Landscape',
            'active' => true
        ]);

        $portrait = $oil->children()->create([
            'name' => 'Portrait',
            'active' => true
        ]);

        $landscape = $watercolour->children()->create([
            'name' => 'Landscape',
            'active' => true
        ]);

        $portrait = $watercolour->children()->create([
            'name' => 'Portrait',
            'active' => true
        ]);

        $colour = App\ProductOptionType::create([
            'name' => 'Colour',
            'reference' => 'col',
            'active' => true
        ]);

        $earrings = $jewellery->children()->create([
            'name' => 'Earrings',
            'active' => true
        ]);

        $necklaces = $jewellery->children()->create([
            'name' => 'Necklaces',
            'active' => true
        ]);

        $bracelets = $jewellery->children()->create([
            'name' => 'Bracelets',
            'active' => true
        ]);

        $knitting = $stitchcraft->children()->create([
            'name' => 'Knitting',
            'active' => true
        ]);

        $crochet = $stitchcraft->children()->create([
            'name' => 'Crochet',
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
