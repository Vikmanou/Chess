<?php

return [
    'required' => 'Le champ :attribute est obligatoire.',
    'string' => 'Le champ :attribute doit être une chaîne de caractères.',
    'email' => 'Le champ :attribute doit être une adresse courriel valide.',
    'unique' => 'La valeur du champ :attribute est déjà utilisée.',
    'image' => 'Le champ :attribute doit être une image.',
    'mimes' => 'Le champ :attribute doit être un fichier de type : :values.',
    'uploaded' => 'Le téléversement du champ :attribute a échoué.',
    'integer' => 'Le champ :attribute doit être un entier.',
    'min' => [
        'string' => 'Le champ :attribute doit contenir au moins :min caractères.',
        'file' => 'Le champ :attribute doit contenir au moins :min Kio.',
        'numeric' => 'Le champ :attribute doit contenir au moins :min .',
    ],
    'max' => [
        'string' => 'Le champ :attribute doit contenir au plus :max caractères.',
        'file' => 'Le champ :attribute doit contenir au plus :max Kio.',
        'numeric' => 'Le champ :attribute doit contenir au plus :max .',
    ],
    'gte' => [
        'numeric' => 'Le champ :attribute doit être supérieur ou égal à :value.',
    ],
    'attributes' => [
        'username' => 'nom d’utilisateur',
        'email' => 'courriel',
        'password' => 'mot de passe',
        'image' => 'photo de profil',
        'q' => 'recherche',
        'elo_min' => 'ELO minimum',
        'elo_max' => 'ELO maximum',
        'locale' => 'langue',
    ],
];
