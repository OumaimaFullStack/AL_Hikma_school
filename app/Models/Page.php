<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Section;
use Spatie\Translatable\HasTranslations;

class Page extends Model
{
    use HasFactory;
   
    protected $table='pages';
    protected $fillable = ['title','slug','content','meta_seo_title','meta_seo_description','is_published','parent_id','order'];
     protected $casts = [
        'is_published' => 'boolean',
    ]; 
    
    public function parent()
    {
        return $this->belongsTo(Page::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Page::class, 'parent_id')
                    ->orderBy('order');
    }
    public function sections()
{
    return $this->hasMany(Section::class)->orderBy('sort_order');
}


}
