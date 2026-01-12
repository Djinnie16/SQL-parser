<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TableData extends Model
{
    protected $fillable = ['table_name', 'row_data'];
    
    protected $casts = [
        'row_data' => 'array',
    ];
}