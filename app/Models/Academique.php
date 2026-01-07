<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Academique extends Model
{
    
    use HasFactory;
    

    protected $table = 'academiques';

    protected $fillable = ['titre', 'niveau', 'images', 'description'];

    protected $casts = [
        'images' => 'array',
    ];
}
