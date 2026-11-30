<?php

namespace App\Http\Requests;

use App\DTOs\MovieFilter;
use Illuminate\Foundation\Http\FormRequest;

class ListMoviesRequest extends FormRequest
{
    public function rules(): array
    {
        return ['genre' => ['nullable', 'string', 'max:40']];
    }

    public function filters(): MovieFilter
    {
        return new MovieFilter($this->validated('genre'));
    }
}
