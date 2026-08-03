<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventData extends Model
{
	 protected $fillable = [
		'store_id',
		'store_name',
		'event_title',
		'customer_email',
		'phone_number',
		'hosted_by',
		'event_image',
		'event_video',
		'event_category',
		'event_start_date',
		'event_end_date',
		'event_time',
		'event_state',
		'event_location',
		'event_website_url',
		'event_description',
		'qr_code',
		'map',
		'event_approve',
	];   
}
