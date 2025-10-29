<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'customer_id',
        'animal_type_id',
        'gender',
        'birth_date',
        'photo',
    ];

    
}
