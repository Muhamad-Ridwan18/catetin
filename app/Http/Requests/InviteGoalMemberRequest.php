<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class InviteGoalMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'email',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (! User::query()->whereRaw('LOWER(email) = ?', [strtolower((string) $value)])->exists()) {
                        $fail(__('No registered user with this email.'));
                    }
                    if (strtolower((string) $value) === strtolower($this->user()->email)) {
                        $fail(__('You cannot invite yourself.'));
                    }
                },
            ],
        ];
    }
}
