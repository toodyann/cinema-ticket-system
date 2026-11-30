<?php

namespace App\DTOs;

final readonly class MovieFilter
{
    public function __construct(public ?string $genre) {}
}
