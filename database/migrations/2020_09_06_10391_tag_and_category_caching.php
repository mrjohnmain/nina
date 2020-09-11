<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class TagAndCategoryCaching extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tags', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('reference')->index();
            $table->integer('product_count')->default(0);
            $table->integer('post_count')->default(0);
            $table->integer('article_count')->default(0);
            $table->integer('live_product_count')->default(0);
            $table->integer('live_post_count')->default(0);
            $table->integer('live_article_count')->default(0);
            $table->integer('registered_article_count')->default(0);
            $table->boolean('has_live_products')->default(false)->index();
            $table->boolean('has_live_posts')->default(false)->index();
            $table->boolean('has_live_articles')->default(false)->index();
            $table->boolean('has_registered_articles')->default(false)->index();
            $table->timestamps();
        });

        Schema::table('article_tags', function (Blueprint $table) {
            $table->integer('tag_id')->nullable()->unsigned()->index()->after('article_id');
            $table->dropColumn('name');
        });

        Schema::table('product_tags', function (Blueprint $table) {
            $table->integer('tag_id')->nullable()->unsigned()->index()->after('product_id');
            $table->dropColumn('name');
        });

        Schema::table('post_tags', function (Blueprint $table) {
            $table->integer('tag_id')->nullable()->unsigned()->index()->after('post_id');
            $table->dropColumn('name');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->integer('live_product_count')->default(0)->after('article_count');
            $table->integer('live_post_count')->default(0)->after('live_product_count');
            $table->integer('live_article_count')->default(0)->after('live_post_count');
            $table->integer('registered_article_count')->default(0)->after('live_article_count');
            $table->boolean('has_live_products')->default(false)->after('registered_article_count')->index();
            $table->boolean('has_live_posts')->default(false)->after('has_live_products')->index();
            $table->boolean('has_live_articles')->default(false)->after('has_live_posts')->index();
            $table->boolean('has_registered_articles')->default(false)->after('has_live_articles')->index();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('cache_tags');
    }
}
