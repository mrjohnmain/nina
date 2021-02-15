<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FormResponsesRename extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::rename('responses', 'form_responses');
        Schema::rename('response_values', 'form_response_values');

        Schema::table('form_response_values', function ($table) {
            $table->renameColumn('response_id', 'form_response_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::rename('form_responses', 'responses');
        Schema::rename('form_response_values', 'response_values');

        Schema::table('response_values', function ($table) {
            $table->renameColumn('form_response_id', 'response_id');
        });
    }
}
