<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ProductAttributeHighlight extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_attribute_types', function (Blueprint $table) {
            $table->boolean('highlight')->default(false)->after('content')->index();
        });
        Schema::table('product_option_types', function (Blueprint $table) {
            $table->boolean('highlight')->default(false)->after('content')->index();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_attribute_types', function (Blueprint $table) {
            $table->dropColumn('highlight');
        });

        Schema::table('product_option_types', function (Blueprint $table) {
            $table->dropColumn('highlight');
        });
    }
}
