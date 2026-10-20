<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ModifierJoueurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $joueur = $this->route('joueur');

        return [
            'username' => ['required', 'string', 'min:3', 'max:50', Rule::unique('users', 'username')->ignore($joueur)],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($joueur)],
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => "Le nom d'utilisateur est obligatoire.",
            'username.min' => "Le nom d'utilisateur doit contenir de 3 à 50 caractères.",
            'username.max' => "Le nom d'utilisateur doit contenir de 3 à 50 caractères.",
            'username.unique' => "Ce nom d'utilisateur est déjà pris.",
            'email.required' => 'Le courriel est obligatoire.',
            'email.email' => 'Le courriel doit être valide.',
            'email.max' => 'Le courriel doit contenir au plus 100 caractères.',
            'email.unique' => 'Ce courriel est déjà utilisé.',
        ];
    }
}