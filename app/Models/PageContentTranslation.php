<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageContentTranslation extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'value',
    ];
}
