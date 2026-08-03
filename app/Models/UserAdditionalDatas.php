<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAdditionalDatas extends Model
{
    use HasFactory;
    protected $fillable = [
		'store_name',
		'store_url',
		'store_country',
		'store_email',
		'store_plan',
	];
}
