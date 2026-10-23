<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStatusPengajuanRequest extends FormRequest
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
            'status' => ['required', 'string', 'in:Diproses,Disetujui,Ditolak'],
            'catatan' => ['nullable', 'string', 'required_if:status,Ditolak'],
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
            'status.required' => 'Status pengajuan wajib diisi.',
            'status.in' => 'Status pengajuan harus salah satu dari: Diproses, Disetujui, Ditolak.',
            'catatan.required_if' => 'Catatan penolakan wajib diisi jika status pengajuan Ditolak.',
        ];
    }
}
