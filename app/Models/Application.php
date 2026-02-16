<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;
    protected $fillable = [
        'customer_full_name', 
        'inn',                
        'product_type',       
        'amount',             
        'status',             
        'employee_comment',
    ];
}