<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequiredFieldsData extends Model
{
    protected $fillable = [
	 		'store_id',
	 		'email',
			'phone_number',
			'hosted_by',
	 		'event_cat',
	 		'location',
	 		'state',
	 		'website_url',
	 		'image',
			'video',
	 		'event_desc',
	    ];  
}
