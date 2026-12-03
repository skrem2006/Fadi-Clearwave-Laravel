<?php

namespace App\Models;

use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Model;

class PageContent extends Model implements TranslatableContract
{
    use Translatable;

    public array $translatedAttributes = ['value'];

    protected $fillable = [
        'content_key',
    ];
}
