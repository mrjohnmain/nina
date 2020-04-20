<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Enabled components
    |--------------------------------------------------------------------------
    */
    'components' => [
        'registration' => env('MODULE_REGISTRATION', false),
        'help' => env('MODULE_HELP', false),
        'commerce' => env('MODULE_COMMERCE', false),
        'product' => env('MODULE_PRODUCT', false),
        'faq' => env('MODULE_FAQ', false),
        'text' => env('MODULE_TEXT', false),
        'log' => env('MODULE_LOG', false),
        'page' => env('MODULE_PAGE', false),
        'post' => env('MODULE_POST', false),
        'article' => env('MODULE_ARTICLE', false)
    ],

    /*
    |--------------------------------------------------------------------------
    | Paths for uploaded and generated files
    |--------------------------------------------------------------------------
    */
    'path' => [
        'help' => base_path('files/help'),
        'help_comment' => base_path('files/help/comment'),
        'image' => [
            'upload' => [
                'product' => base_path('files/image/upload/product'),
                'product-option' => base_path('files/image/upload/product-option'),
                'category' => base_path('files/image/upload/category'),
            ],
            'full' => [
                'product' => base_path('files/image/product'),
                'product-option' => base_path('files/image/product-option'),
                'category' => base_path('files/image/category'),
            ],
            'archive' => [
                'product' => base_path('files/image/product/archive'),
                'product-option' => base_path('files/image/archive/product-option'),
                'category' => base_path('files/image/archive/category'),
            ],
            'convert' => [
                'product' => base_path('files/image/convert/product'),
                'product-option' => base_path('files/image/convert/product-option'),
                'category' => base_path('files/image/convert/category'),
            ],
        ],
        'file' => [
            'upload' => [
                'article' => base_path('files/attachment/upload/article'),
            ],
            'live' => [
                'article' => base_path('files/attachment/article'),
            ],
            'archive' => [
                'article' => base_path('files/attachment/article/archive'),
            ],
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Image dimensions
    |--------------------------------------------------------------------------
    */
    'dimensions' => [
        'large' => [
                        'x' => 1000,
                        'y' => 1000
                    ],
        'preview' => [
                        'x' => 600,
                        'y' => 600
                    ],
        'thumbnail' => [
                        'x' => 100,
                        'y' => 100
                    ],
    ],

];
