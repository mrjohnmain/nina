<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateArticleTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->nullable()->unsigned()->index();
            $table->string('name');
            $table->string('reference');
            $table->text('content')->nullable();
            $table->boolean('registered')->default(false);
            $table->boolean('active')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['published_at', 'active']);
            $table->index(['published_at', 'registered', 'active']);
            $table->index(['name', 'active']);
            $table->index(['name', 'registered', 'active']);
        });

        Schema::create('files', function (Blueprint $table) {
            $table->increments('id');
            $table->morphs('fileable');
            $table->string('type');
            $table->string('name')->nullable();
            $table->string('filename')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('article_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('article_id')->nullable()->unsigned()->index();
            $table->integer('category_id')->nullable()->unsigned()->index();
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->boolean('articles')->default(false)->after('posts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('articles');
        Schema::dropIfExists('files');
        Schema::dropIfExists('article_categories');

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('articles');
        });
    }
}
