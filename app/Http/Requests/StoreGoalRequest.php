<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGoalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'target_amount' => ['required', 'numeric', 'min:0.01'],
            'deadline' => ['nullable', 'date'],
            'type' => ['required', Rule::in(['personal', 'shared'])],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            if ($this->input('type') !== 'shared') {
                return;
            }

            $user = $this->user();
            if (! $user->partner_id) {
                $v->errors()->add('type', __('Hubungkan pasangan dulu di menu Pasangan.'));

                return;
            }

            $partner = $user->relationLoaded('partner') ? $user->partner : $user->partner()->first();
            if (! $partner || (int) $partner->partner_id !== (int) $user->id) {
                $v->errors()->add('type', __('Koneksi pasangan belum lengkap. Cek menu Pasangan.'));
            }
        });
    }
}
