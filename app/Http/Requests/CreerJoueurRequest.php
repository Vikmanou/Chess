<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreerJoueurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'min:3', 'max:50', 'unique:users,username'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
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
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir de 8 à 72 caractères.',
            'password.max' => 'Le mot de passe doit contenir de 8 à 72 caractères.',
            'password.confirmed' => 'Les deux mots de passe doivent être identiques.',
        ];
    }
}