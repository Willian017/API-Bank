<?php

namespace App\Http\Requests\Api\User;

use App\Enum\TypeUser;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class UpdateRequest extends FormRequest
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
            'name' => ['string'],
            'email' => ['email', Rule::unique('users', 'email')->ignore($this->user)],
            'type' => [ new Enum(TypeUser::class)],
            'balance' => ['nullable', 'numeric', 'min:0', 'decimal:0,2']
        ];
    }
}
