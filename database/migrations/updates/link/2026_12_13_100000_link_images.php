<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Links can have images, such as for nina::common.embed.link.tiles, which are kept by the link's identifier
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('links', 'identifier')) {
            Schema::table('links', fn (Blueprint $table) => $table->string('identifier')->nullable()->index()->after('id'));
        }

        foreach (DB::table('links')->whereNull('identifier')->pluck('id') as $id) {
            DB::table('links')->where('id', $id)->update(['identifier' => now()->format('YmdHis') . '-link-' . $id]);
        }
    }

    public function down(): void
    {
        Schema::table('links', function (Blueprint $table) {
            $table->dropIndex(['identifier']);
            $table->dropColumn('identifier');
        });
    }
};
