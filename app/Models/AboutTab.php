<?php

namespace App\Models;

use App\Http\Resources\Admin\AboutResource;
use Illuminate\Database\Eloquent\Model;

class AboutTab extends Model
{
    protected $fillable = [
        'about_id',
        'tab_title',
        'tab_content',
        'is_active',
    ];

    public function about()
    {
        return $this->belongsTo(About::class);
    }
}
