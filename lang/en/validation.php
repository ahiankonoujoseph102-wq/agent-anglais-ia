<?php

/*
| Validation messages in English (site in English). Only the useful rules.
*/

return [
    'accepted' => 'The :attribute field must be accepted.',
    'array' => 'The :attribute field must be a list.',
    'boolean' => 'The :attribute field must be true or false.',
    'confirmed' => 'The :attribute confirmation does not match.',
    'date' => 'The :attribute field is not a valid date.',
    'email' => 'The :attribute field must be a valid email address.',
    'exists' => 'The selected :attribute is invalid.',
    'in' => 'The selected :attribute is invalid.',
    'integer' => 'The :attribute field must be a whole number.',
    'max' => [
        'array' => 'The :attribute field must not have more than :max items.',
        'file' => 'The :attribute must not be larger than :max kilobytes.',
        'numeric' => 'The :attribute field must not be greater than :max.',
        'string' => 'The :attribute field must not be longer than :max characters.',
    ],
    'min' => [
        'array' => 'The :attribute field must have at least :min items.',
        'numeric' => 'The :attribute field must be at least :min.',
        'string' => 'The :attribute field must be at least :min characters.',
    ],
    'numeric' => 'The :attribute field must be a number.',
    'password' => [
        'letters' => 'The :attribute must contain at least one letter.',
        'mixed' => 'The :attribute must contain at least one uppercase and one lowercase letter.',
        'numbers' => 'The :attribute must contain at least one number.',
        'symbols' => 'The :attribute must contain at least one symbol.',
        'uncompromised' => 'This :attribute has appeared in a data leak. Please choose another one.',
    ],
    'regex' => 'The :attribute format is invalid.',
    'required' => 'The :attribute field is required.',
    'string' => 'The :attribute field must be text.',
    'unique' => 'This :attribute is already in use.',
    'image' => 'The :attribute must be an image.',
    'mimes' => 'The :attribute must be a file of type: :values.',
    'uploaded' => 'The :attribute could not be uploaded.',

    'custom' => [],

    'attributes' => [
        'name' => 'name',
        'phone' => 'phone number',
        'email' => 'email address',
        'password' => 'password',
        'password_confirmation' => 'password confirmation',
        'q' => 'search',
    ],
];
