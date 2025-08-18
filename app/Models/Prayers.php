<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prayers extends Model
{
    protected $table = 'prayer_requests';
    protected $primaryKey = 'id';
    protected $fillable = ['full_name','phone_number','message','created_at','updated_at'];
}
