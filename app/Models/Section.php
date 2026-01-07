<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Section extends Model
{
    use HasFactory;
    protected $table='sections';
    protected $fillable = ['title','content','layout_type','type','images','video_url','sort_order','page_id'];
    protected $casts = [
        'images' => 'array',
    ];
    
    public function page(){
        return $this->belongsTo(Page::class);
    }
}
