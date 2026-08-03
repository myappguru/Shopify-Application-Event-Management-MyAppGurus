<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventTicketProduct extends Model
{
	protected $fillable = [
		'store_id',
		'event_id',
		'product_id',
		'product_url',
		];  
}
