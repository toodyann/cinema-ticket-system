<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MovieResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'genre' => $this->genre,
            'synopsis' => $this->synopsis,
            'upcoming_screenings_count' => $this->whenCounted('upcomingScreenings'),
            'screenings' => $this->whenLoaded('upcomingScreenings', fn () => $this->upcomingScreenings->map(
                fn ($screening) => [
                    'id' => $screening->id,
                    'starts_at' => $screening->starts_at->toIso8601String(),
                    'price_cents' => $screening->price_cents,
                    'hall' => $screening->hall->name,
                    'seats' => $screening->hall->seats->map(fn ($seat) => [
                        'id' => $seat->id,
                        'row' => $seat->row_label,
                        'number' => $seat->number,
                    ]),
                ],
            )),
        ];
    }
}
