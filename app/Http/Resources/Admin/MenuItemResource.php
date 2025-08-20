<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class MenuItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id'            => $this->id,
            'menu_id'       => $this->menu_id,
            'title'         => $this->title,
            'description'   => $this->description ?? '-',
            'price'         => $this->price,
            'image'         => $this->image ? asset($this->image) : null,
            'order'         => $this->order,
            'is_home'       => $this->is_home,
            'created_at'    => $this->created_at->format('d-m-Y'),
        ];
    }
} 