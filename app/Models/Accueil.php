<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\LaravelPackageTools\Concerns\Package\HasTranslations;

class Accueil extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'slides',
    ];
    protected $casts = [
    'slides' => 'array',
   ];
    

}
