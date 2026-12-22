<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * Password reset tokens go in the table Laravel expects
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('password_resets')) {
            return;
        }

        // A site built from Laravel's skeleton has its table already, and tokens are not worth keeping
        if (Schema::hasTable('password_reset_tokens')) {
            Schema::drop('password_resets');
        } else {
            Schema::rename('password_resets', 'password_reset_tokens');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('password_reset_tokens') && ! Schema::hasTable('password_resets')) {
            Schema::rename('password_reset_tokens', 'password_resets');
        }
    }
};
