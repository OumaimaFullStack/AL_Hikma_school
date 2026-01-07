<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
class Galerie extends Model
{
    use HasFactory;
    protected $table='galeries';
    protected $fillable = ['titre', 'type', 'images', 'video_url', 'description'];
    protected $casts = [
        'images' => 'array',
    ];
   
    
}
