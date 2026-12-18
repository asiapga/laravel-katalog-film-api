<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateFilmRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $prefix = $this->isMethod('put') ? 'required' : 'sometimes';

        return [
            'title' => [$prefix, 'string', 'min:1', 'max:255'],
            'genre' => [$prefix, 'string', 'min:2', 'max:100'],
            'duration' => [$prefix, 'integer', 'min:1', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul film wajib diisi.',
            'title.max' => 'Judul film maksimal 255 karakter.',
            'genre.required' => 'Genre film wajib diisi.',
            'genre.min' => 'Genre film minimal 2 karakter.',
            'genre.max' => 'Genre film maksimal 100 karakter.',
            'duration.required' => 'Durasi film wajib diisi.',
            'duration.integer' => 'Durasi harus berupa angka.',
            'duration.min' => 'Durasi minimal 1 menit.',
            'duration.max' => 'Durasi maksimal 1000 menit.',
        ];
    }
}
