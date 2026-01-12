<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TableDefinition extends Model
{
    protected $fillable = ['table_name', 'columns', 'indexes', 'constraints'];
    
    protected $casts = [
        'columns' => 'array',
        'indexes' => 'array',
        'constraints' => 'array',
    ];
}