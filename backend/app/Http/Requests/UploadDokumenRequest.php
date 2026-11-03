<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadDokumenRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_dokumen' => ['required', 'string', 'max:150'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_dokumen.required' => 'Nama dokumen wajib diisi.',
            'nama_dokumen.max' => 'Nama dokumen maksimal 150 karakter.',
            'file.required' => 'File dokumen wajib diunggah.',
            'file.file' => 'File dokumen yang diunggah tidak valid.',
            'file.mimes' => 'Format file dokumen hanya boleh berupa PDF, JPG, JPEG, atau PNG.',
            'file.max' => 'Ukuran file dokumen maksimal 2 MB.',
        ];
    }
}
