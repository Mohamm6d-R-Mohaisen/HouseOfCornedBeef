<?php

namespace App\Models;

use App\Http\Resources\Admin\AboutResource;
use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    public $resource = AboutResource::class;

    protected $fillable = [
        'main_image',
        'side_image_1',
        'side_image_2',
        'title',
        'button_text',
        'button_link',
    ];

    public function tabs()
    {
        return $this->hasMany(AboutTab::class)->where('is_active', true);
    }

    public function openingHours()
    {
        return $this->hasMany(OpeningHour::class);
    }
}
