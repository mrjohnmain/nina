<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UserAdditions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // A site can have added these itself, and this must not stop later migrations
        Schema::table('users', function (Blueprint $table) {
            // These were later replaced by the level column, so a site with that needs neither
            if(!Schema::hasColumn('users', 'level')) {
                $table->boolean('author')->default(false)->after('remember_token');
                $table->boolean('admin')->default(false)->after('author');
            }

            if(!Schema::hasColumn('users', 'active')) {
                $table->boolean('active')->default(false)->after('remember_token');
            }

            if(!Schema::hasColumn('users', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('author');
            $table->dropColumn('admin');
            $table->dropColumn('active');
            $table->dropColumn('deleted_at');
        });
    }
}
