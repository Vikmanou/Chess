<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ModifierJoueurApiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('update', $this->route('joueur'));
    }

    public function rules(): array
    {
        return [
            'username' => ['sometimes', 'string', 'min:3', 'max:50', Rule::unique('users')->ignore($this->route('joueur'))],
            'email' => ['sometimes', 'email', 'max:100', Rule::unique('users')->ignore($this->route('joueur'))],
        ];
    }
}
