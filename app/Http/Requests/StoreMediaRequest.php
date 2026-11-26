<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'    => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'type'     => 'required|in:lagu,film',
            'artist'   => 'required_if:type,lagu|nullable|string|max:255',
            'director' => 'required_if:type,film|nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'type.in'              => 'Tipe media harus bernilai lagu atau film.',
            'artist.required_if'   => 'Nama artist wajib diisi jika tipe media adalah lagu.',
            'director.required_if' => 'Nama sutradara (director) wajib diisi jika tipe media adalah film.',
        ];
    }
}