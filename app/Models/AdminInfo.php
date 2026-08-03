<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminInfo extends Model
{
    use HasFactory;

    protected $tableName = 'admin_infos'; 

    protected $primaryKey = 'id';

    protected $fillable = [
        'user_id',
        'store_id',
        'store_name',
        'email',
        'store_domain'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
