<?php

namespace App\Models;

use Spatie\Translatable\HasTranslations;

class Product extends BaseModel
{
    use HasTranslations;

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
