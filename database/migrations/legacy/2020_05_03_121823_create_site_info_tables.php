<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSiteInfoTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('information', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('reference');
            $table->text('content')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['reference', 'active']);
        });

        \MrJohnMain\Nina\Models\Information::create(['name' => 'Site Name', 'reference' => 'site-name', 'content' => '', 'active' => true]);
        \MrJohnMain\Nina\Models\Information::create(['name' => 'Site Tag Line', 'reference' => 'site-tag-line', 'content' => '', 'active' => true]);
        \MrJohnMain\Nina\Models\Information::create(['name' => 'Site Description', 'reference' => 'site-description', 'content' => '', 'active' => true]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('information');
    }
}
