<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExpiringTokenColumnsToUsersTable extends Migration
{
	/**
	* Run the migrations.
	*
	* @return void
	*/
	public function up()
	{
		Schema::table('users', function (Blueprint $table) {
			$table->text('shopify_refresh_token')->nullable();
			$table->timestamp('shopify_access_token_expires_at')->nullable();
			$table->timestamp('shopify_refresh_token_expires_at')->nullable();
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
			$table->dropColumn([
				'shopify_refresh_token',
				'shopify_access_token_expires_at',
				'shopify_refresh_token_expires_at',
			]);
		});
	}
}
