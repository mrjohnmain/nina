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
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('author')->default(false)->after('remember_token');
            $table->boolean('admin')->default(false)->after('author');
            $table->boolean('active')->default(false)->after('admin');
            $table->softDeletes();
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
