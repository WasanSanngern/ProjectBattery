<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DeviceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'uid' => $this->uid,
            'battery_brand' => $this->battery_brand,
            'capacity' => $this->capacity,
            'voltage' => $this->voltage,
            'car_license_plate' => $this->car_license_plate,
            'created_at' => $this->created_at,
            'created_at_formatted' => $this->created_at_formatted,
            'warranty_expires_at' => $this->warranty_expires_at,
        ];
    }
}
