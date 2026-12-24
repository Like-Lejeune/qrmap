<?php
// Messages de validation en français (espace gestionnaire, formulaires).
// Les règles absentes de ce fichier s'affichent en anglais (langue de secours).

return [
    'accepted'  => 'Le champ :attribute doit être accepté.',
    'array'     => 'Le champ :attribute doit être une liste.',
    'boolean'   => 'Le champ :attribute doit être vrai ou faux.',
    'between'   => [
        'numeric' => 'Le champ :attribute doit être compris entre :min et :max.',
        'string'  => 'Le champ :attribute doit contenir entre :min et :max caractères.',
        'file'    => 'Le fichier :attribute doit peser entre :min et :max kilo-octets.',
        'array'   => 'Le champ :attribute doit contenir entre :min et :max éléments.',
    ],
    'confirmed' => 'La confirmation du champ :attribute ne correspond pas.',
    'date'      => 'Le champ :attribute doit être une date valide.',
    'email'     => 'Le champ :attribute doit être une adresse e-mail valide.',
    'exists'    => 'La valeur du champ :attribute est invalide.',
    'file'      => 'Le champ :attribute doit être un fichier.',
    'image'     => 'Le champ :attribute doit être une image.',
    'in'        => 'La valeur du champ :attribute est invalide.',
    'integer'   => 'Le champ :attribute doit être un nombre entier.',
    'json'      => 'Le champ :attribute doit être un JSON valide.',
    'max'       => [
        'numeric' => 'Le champ :attribute ne doit pas dépasser :max.',
        'string'  => 'Le champ :attribute ne doit pas dépasser :max caractères.',
        'file'    => 'Le fichier :attribute ne doit pas dépasser :max kilo-octets.',
        'array'   => 'Le champ :attribute ne doit pas contenir plus de :max éléments.',
    ],
    'mimes'     => 'Le fichier :attribute doit être de type : :values.',
    'min'       => [
        'numeric' => 'Le champ :attribute doit être au moins :min.',
        'string'  => 'Le champ :attribute doit contenir au moins :min caractères.',
        'file'    => 'Le fichier :attribute doit peser au moins :min kilo-octets.',
        'array'   => 'Le champ :attribute doit contenir au moins :min éléments.',
    ],
    'numeric'   => 'Le champ :attribute doit être un nombre.',
    'regex'     => 'Le format du champ :attribute est invalide.',
    'required'  => 'Le champ :attribute est obligatoire.',
    'string'    => 'Le champ :attribute doit être un texte.',
    'unique'    => 'Cette valeur de :attribute est déjà utilisée.',
    'url'       => 'Le champ :attribute doit être une adresse web valide.',

    'attributes' => [
        'email'      => 'e-mail',
        'password'   => 'mot de passe',
        'first_name' => 'prénom',
        'last_name'  => 'nom',
        'name'       => 'nom',
        'label'      => 'libellé',
        'level'      => 'niveau',
        'address'    => 'adresse',
        'room_id'    => 'pièce',
        'category'   => 'catégorie',
        'phone'      => 'téléphone',
        'message'    => 'message',
    ],
];
