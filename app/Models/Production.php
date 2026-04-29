<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    protected $fillable = [
    'item_code', 'item_name', 'batch_number', 'quantity', 'production_date'
];
}
