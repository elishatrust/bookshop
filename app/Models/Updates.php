<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Updates extends Model
{
    protected $table = 'updates';
    protected $primaryKey = 'id';
    protected $fillable = [
        'title',
        'description',
        'attachment',
        'status',
        'archive',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'];
}
