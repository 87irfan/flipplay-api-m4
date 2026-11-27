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
            'title'    => 'required|string|max:255|unique:media,title',
            'genre'    => 'required|string|max:255',
            'score'    => 'required|numeric|min:0|max:10',
            'type'     => 'required|in:anime,manga',
            'episodes' => 'required_if:type,anime|nullable|integer|min:1',
            'chapters' => 'required_if:type,manga|nullable|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'Judul media wajib diisi.',
            'title.unique'         => 'Judul media sudah terdaftar di katalog FlipPlay.',
            'type.in'              => 'Tipe media harus bernilai anime atau manga.',
            'episodes.required_if' => 'Jumlah episode wajib diisi jika tipe media adalah anime.',
            'chapters.required_if' => 'Jumlah chapter wajib diisi jika tipe media adalah manga.',
        ];
    }
}