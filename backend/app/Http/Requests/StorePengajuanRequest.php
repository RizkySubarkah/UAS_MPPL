<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePengajuanRequest extends FormRequest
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
            'id_jenis_surat' => [
                'required',
                'integer',
                Rule::exists('jenis_surat', 'id_jenis_surat')->where(function ($query) {
                    $query->where('aktif', true);
                }),
            ],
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
            'id_jenis_surat.required' => 'Jenis surat wajib dipilih.',
            'id_jenis_surat.integer' => 'ID jenis surat harus berupa angka.',
            'id_jenis_surat.exists' => 'Jenis surat tidak ditemukan atau berstatus nonaktif.',
        ];
    }
}
