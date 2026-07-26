<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
   protected $fillable =[
    'name',
    'description',
    'price',
    'category',
    'product_type',
    'image_path',
    'stock',
    'is_new_arrival'
   ];
}