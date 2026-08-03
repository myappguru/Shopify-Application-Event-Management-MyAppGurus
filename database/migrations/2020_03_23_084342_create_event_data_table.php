<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEventDataTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('event_data', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('store_id');
            $table->text('event_title')->nullable();
            $table->string('customer_email')->nullable();
            $table->string('event_image')->nullable();
            $table->string('event_category')->nullable();
            $table->string('event_start_date')->nullable();
            $table->string('event_end_date')->nullable();
            $table->string('event_time')->nullable();
            $table->string('event_state')->nullable();
            $table->string('event_location')->nullable();
            $table->string('event_website_url')->nullable();
            $table->text('event_description')->nullable();
            $table->string('event_approve')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('event_data');
    }
}
