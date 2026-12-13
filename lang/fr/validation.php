<?php

// Messages d'erreur de validation en français
// :attribute est remplacé par le nom du champ, :max / :min par la valeur de la règle
return [
    'required' => 'Le champ :attribute est obligatoire.',
    'string'   => 'Le champ :attribute doit être un texte.',
    'unique'   => 'Ce :attribute est déjà utilisé.',
    'numeric'  => 'Le champ :attribute doit être un nombre.',
    'integer'  => 'Le champ :attribute doit être un nombre entier.',
    'image'    => 'Le fichier :attribute doit être une image.',
    'exists'   => 'Le :attribute sélectionné est invalide.',
    'email'    => 'Le champ :attribute doit être une adresse e-mail valide.',
    'confirmed'=> 'La confirmation du :attribute ne correspond pas.',

    // Certaines règles ont un message différent selon le type de donnée
    'max' => [
        'string'  => 'Le champ :attribute ne doit pas dépasser :max caractères.',
        'numeric' => 'Le champ :attribute ne doit pas dépasser :max.',
        'file'    => 'Le fichier :attribute ne doit pas dépasser :max Ko.',
    ],
    'min' => [
        'string'  => 'Le champ :attribute doit contenir au moins :min caractères.',
        'numeric' => 'Le champ :attribute doit être au moins égal à :min.',
    ],
    'between' => [
        'numeric' => 'Le champ :attribute doit être compris entre :min et :max.',
    ],

    // Noms des champs affichés à l'utilisateur à la place des noms techniques
    'attributes' => [
        'nom'          => 'nom',
        'description'  => 'description',
        'prix'         => 'prix',
        'stock'        => 'stock',
        'image'        => 'image',
        'categorie_id' => 'catégorie',
        'email'        => 'e-mail',
        'password'     => 'mot de passe',
        'note'         => 'note',
        'commentaire'  => 'commentaire',
    ],
];