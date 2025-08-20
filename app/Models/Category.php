<?php

namespace App\Models;

use App\Http\Resources\Admin\CategoryResource;
use App\Traits\Model\ScopeTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\ModelTrait;

class Category extends Model
{
    use HasFactory, ModelTrait;
    public $resource = CategoryResource::class;

    protected $fillable = [
        'title',
        'subtitle',
        'image',
        'is_home',
    ];
 
    public function scopeSearch($query, $request)
    { 
        if (!empty($request->search['value'])) {
            $search = '%' . $request->search['value'] . '%';
            return $query->where('title', 'like', $search);
        }
        return $query;
    }
}
