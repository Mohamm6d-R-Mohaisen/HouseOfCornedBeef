<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $operations = view('admin.categories.sub.operations', ['instance' => $this])->render();
        $is_home = view('admin.categories.sub.is_home', ['instance' => $this])->render();

        return [
            'id'            => $this->id,
            'title'         => $this->title,
            'subtitle'      => $this->subtitle,
            'created_at'    => $this->created_at  ?? '-',
            'operations'    => $operations,
            'is_home'    => $is_home,
        ];
    }
}
