<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $mediaId = $this->route('media')->id ?? null;

        return [
            'title'    => 'sometimes|required|string|max:255|unique:media,title,' . $mediaId,
            'genre'    => 'sometimes|required|string|max:255',
            'score'    => 'sometimes|required|numeric|min:0|max:10',
            'type'     => 'sometimes|required|in:anime,manga',
            'episodes' => 'nullable|integer|min:1',
            'chapters' => 'nullable|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul media tidak boleh kosong.',
            'title.unique'   => 'Judul media sudah digunakan oleh data lain.',
            'type.in'        => 'Tipe media harus bernilai anime atau manga.',
        ];
    }
}