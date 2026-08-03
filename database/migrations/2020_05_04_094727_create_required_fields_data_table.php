<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRequiredFieldsDataTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('required_fields_data', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('store_id');
            $table->string('email')->default('1');
            $table->string('event_cat')->default('1');
            $table->string('location')->default('1');
            $table->string('state')->default('1');
            $table->string('website_url')->default('1');
            $table->string('image')->default('1');
            $table->string('event_desc')->default('1');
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
        Schema::dropIfExists('required_fields_data');
    }
}
