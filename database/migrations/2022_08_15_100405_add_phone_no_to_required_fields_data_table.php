<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPhoneNoToRequiredFieldsDataTable extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('required_fields_data', function (Blueprint $table) {
			$table->string('phone_number')->default('1')->after('email');
			$table->string('hosted_by')->default('1')->after('phone_number');
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('required_fields_data', function (Blueprint $table) {
			$table->dropColumn('phone_number', 'hosted_by');
		});
	}
}
