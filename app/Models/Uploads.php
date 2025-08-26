<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Uploads extends Model
{
    protected $table = 'uploads';
    protected $primaryKey = 'id';
    protected $fillable = [
        'title',
        'description',
        'selling_price',
        'discount',
        'attachment',
        'status',
        'archive',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'];
}
