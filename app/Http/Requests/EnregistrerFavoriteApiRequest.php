<?php

namespace App\Http\Requests;

use App\Models\Favorite;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class EnregistrerFavoriteApiRequest extends FormRequest
{
    public function authorize(): bool
    {
        if ($this->isMethod('post')) {
            return Gate::allows('create', Favorite::class);
        }

        return Gate::allows('update', $this->route('favorite'));
    }

    public function rules(): array
    {
        $presence = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'game_id' => [
                $presence,
                'integer',
                'exists:games,id',
                Rule::unique('favorites')->where('user_id', $this->user()->id)->ignore($this->route('favorite')),
            ],
            'note' => ['sometimes', 'nullable', 'string', 'max:1000'],
        ];
    }
}
