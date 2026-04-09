<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'name'           => $this->name,
            'description'    => $this->description,
            'price'          => (float) $this->price,
            'stock'          => $this->stock,
            'status'         => (bool) $this->status,
            'category'       => new CategoryResource($this->whenLoaded('category')),
            'product_images' => $this->whenLoaded('productImages'),
            'created_by'     => $this->whenLoaded('user'),
            'created_at'     => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
