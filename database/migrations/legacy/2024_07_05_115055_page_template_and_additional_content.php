<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PageTemplateAndAdditionalContent extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pages', function ($table) {
            $table->string('template')->nullable()->after('reference');
            $table->text('content_2')->nullable()->after('content');
            $table->text('content_3')->nullable()->after('content_2');
            $table->text('content_4')->nullable()->after('content_3');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn('template');
            $table->dropColumn('content_2');
            $table->dropColumn('content_3');
            $table->dropColumn('content_4');
        });
    }
}
