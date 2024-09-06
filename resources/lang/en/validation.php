<?php

return [
    'required' => 'The :attribute field is required.',
    'image' => 'The :attribute must be an image.',
    'mimes' => 'The :attribute must be a file of type: :values.',
    'max' => [
        'file' => 'The :attribute must not be greater than :max megabytes.',
    ],
    'custom' => [
        'title' => [
            'required' => 'The title field is required.',
        ],
        'image' => [
            'required' => 'The image field is required.',
            'image' => 'The file must be an image.',
            'mimes' => 'The image must be a file of type: jpeg, png, jpg, gif, svg, webp.',
            'max' => 'The image must not be greater than 500MB.',
        ],
    ],
    'attributes' => [
        'title' => 'title',
        'image' => 'image',
    ],
];
