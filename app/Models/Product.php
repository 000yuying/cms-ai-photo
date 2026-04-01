<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Translatable\HasTranslations;

class Product extends BaseModel
{
    use HasTranslations;
    use HasFactory;

    protected $fillable = [
        'title',
        'seo_description',
        'image_path',
    ];

    public $translatable = [
        'title',
        'seo_description',
    ];
}
