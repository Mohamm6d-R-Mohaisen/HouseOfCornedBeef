<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class MenuResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $operations = view('admin.menus.sub.operations', ['instance' => $this])->render();
        $is_home = view('admin.menus.sub.is_home', ['instance' => $this])->render();

        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'subtitle'      => $this->subtitle ?? '-',
            'created_at'    => $this->created_at->format('d-m-Y'),
            'operations'    => $operations,
            'is_home'    => $is_home,
        ];
    }
}

