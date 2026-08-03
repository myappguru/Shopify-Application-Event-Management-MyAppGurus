<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPhoneNoToEventDataTable extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('event_data', function (Blueprint $table) {
			$table->string('phone_number')->nullable()->after('customer_email');
			$table->string('hosted_by')->nullable()->after('phone_number');
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('event_data', function (Blueprint $table) {
			$table->dropColumn('phone_number', 'hosted_by');
		});
	}
}
