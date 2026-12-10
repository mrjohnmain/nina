<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContentTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->nullable()->unsigned()->index();
            $table->string('name');
            $table->string('reference');
            $table->text('content');
            $table->timestamp('published_at')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['published_at', 'active']);
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->nullable()->unsigned()->index();
            $table->string('name');
            $table->string('reference');
            $table->text('content');
            $table->boolean('active')->default(false);
            $table->integer('sequence')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['sequence', 'active']);
        });

        Schema::create('post_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('post_id')->nullable()->unsigned()->index();
            $table->integer('category_id')->nullable()->unsigned()->index();
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->boolean('products')->default(false)->after('content');
            $table->boolean('posts')->default(false)->after('products');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('posts');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('post_categories');

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('products');
            $table->dropColumn('posts');
        });
    }
}
