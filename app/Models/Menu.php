<?php

namespace App\Models;

use App\Http\Resources\Admin\MenuItemResource;
use App\Http\Resources\Admin\MenuResource;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    public $resource = MenuResource::class;

    protected $fillable = [
        'name', 
        'subtitle', 
        'is_home',
    ];

    public function items()
    {
        return $this->hasMany(MenuItem::class)->orderBy('order');
    }
}
