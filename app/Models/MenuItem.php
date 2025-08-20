<?php

namespace App\Models;

use App\Http\Resources\Admin\MenuItemResource;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    public $resource = MenuItemResource::class;

    protected $fillable = [
        'menu_id', 
        'title', 
        'description', 
        'price', 
        'image', 
        'order',
        'is_home'
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
