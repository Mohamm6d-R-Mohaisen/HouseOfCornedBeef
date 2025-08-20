<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class TextSliderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $operations = view('admin.text_sliders.sub.operations', ['instance' => $this])->render();
        $image = view('admin.text_sliders.sub.image', ['instance' => $this])->render();

        return [
            'id'            => $this->id,
            'title'          => $this->title,
            'image'          => $image,
            'created_at'    => $this->created_at->format('d-m-Y'),
            'operations'    => $operations,
        ];
    }
}