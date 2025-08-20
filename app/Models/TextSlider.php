<?php

namespace App\Models;

use App\Http\Resources\Admin\TextSliderResource;
use Illuminate\Database\Eloquent\Model;

class TextSlider extends Model
{
    public $resource = TextSliderResource::class;

    protected $fillable = [
        'title',
        'image',
    ];
}
