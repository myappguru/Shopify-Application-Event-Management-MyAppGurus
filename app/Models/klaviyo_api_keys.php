<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class klaviyo_api_keys extends Model
{
    use HasFactory;
    protected $table = 'klaviyo_add_apis'; 
    protected $fillable = [
      'store_name',
		'klaviyo_api_key',
	];  
}
