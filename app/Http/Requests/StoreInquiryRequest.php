<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'discord_handle' => ['nullable', 'string', 'max:80'],
            'service_type' => ['required', 'in:web_app,roblox_map,hybrid_ecosystem'],
            'budget_range' => ['required', 'string', 'max:80'],
            'timeline' => ['nullable', 'string', 'max:80'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap atau studio wajib diisi.',
            'email.required' => 'Alamat email wajib diisi agar saya bisa menghubungi Anda kembali.',
            'email.email' => 'Format alamat email belum valid.',
            'service_type.required' => 'Silakan pilih jenis proyek yang ingin dibuat.',
            'budget_range.required' => 'Silakan pilih estimasi budget proyek.',
            'message.required' => 'Ceritakan sedikit tentang ide web atau map Roblox yang Anda inginkan.',
            'message.min' => 'Detail proyek minimal 10 karakter agar saya bisa memahami kebutuhan Anda.',
        ];
    }
}
