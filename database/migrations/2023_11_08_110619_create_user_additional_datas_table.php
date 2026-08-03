<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserAdditionalDatasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_additional_datas', function (Blueprint $table) {
            $table->id();
			$table->string('store_name')->nullable();
			$table->string('store_url')->nullable();
			$table->string('store_country')->nullable();
			$table->string('store_email')->nullable();
			$table->string('store_plan')->nullable();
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
        Schema::dropIfExists('user_additional_datas');
    }
}
