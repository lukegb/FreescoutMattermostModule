<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMattermostsettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mattermost', function (Blueprint $table) {
            $table->integer('mailbox_id');
            $table->boolean('enabled');
            $table->string('webhook_url');
	    $table->string('channel');
            $table->boolean('include_body');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('mattermost');
    }
}
