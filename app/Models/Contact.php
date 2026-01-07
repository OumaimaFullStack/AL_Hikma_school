<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Contact extends Model
{
    use HasFactory;
    
    protected $table='contacts';
    protected $fillable=['nom','email','message'];
     protected $casts = [
        'images' => 'array',
    ];
    
    
}
