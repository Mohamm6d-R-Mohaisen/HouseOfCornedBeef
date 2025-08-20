<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class ContactResource extends JsonResource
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
            'name'          => $this->name,
            'email'         => $this->email,
            'number'         => $this->number,
            'message'       => $this->message,
            'created_at'    => $this->created_at->format('d-m-Y'),
        ];
    }
}