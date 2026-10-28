<?php

return [
    'required' => 'The :attribute field is required.',
    'string' => 'The :attribute field must be a string.',
    'email' => 'The :attribute field must be a valid email address.',
    'unique' => 'The :attribute has already been taken.',
    'image' => 'The :attribute field must be an image.',
    'mimes' => 'The :attribute field must be a file of type: :values.',
    'uploaded' => 'The :attribute failed to upload.',
    'integer' => 'The :attribute field must be an integer.',
    'min' => [
        'string' => 'The :attribute field must be at least :min characters.',
        'file' => 'The :attribute field must be at least :min kilobytes.',
        'numeric' => 'The :attribute field must be at least :min .',
    ],
    'max' => [
        'string' => 'The :attribute field must be not greater than :max characters.',
        'file' => 'The :attribute field must be not greater than :max kilobytes.',
        'numeric' => 'The :attribute field must be not greater than :max .',
    ],
    'gte' => [
        'numeric' => 'The :attribute field must be greater than or equal to :value.',
    ],
    'attributes' => [
        'username' => 'username',
        'email' => 'email',
        'password' => 'password',
        'image' => 'profile picture',
        'q' => 'search',
        'elo_min' => 'minimum ELO',
        'elo_max' => 'maximum ELO',
        'locale' => 'language',
    ],
];
