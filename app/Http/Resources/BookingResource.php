<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'screening_id' => $this->screening_id,
            'seat_id' => $this->seat_id,
            'price_cents' => $this->price_cents,
        ];
    }
}
