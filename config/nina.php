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
        'post' => env('MODULE_POST', false)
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

    /*
    |--------------------------------------------------------------------------
    | Site text references
    |--------------------------------------------------------------------------
    */
    'site-text' => [
        'home' => 'Home Page',
        'category-index' => 'Category Listing',
        'product-index' => 'Product Listing',
        'product-show' => 'Product Display',
        'faq-index' => 'FAQ Listing',
        'basket-index' => 'Basket',
        'checkout-index' => 'Checkout',
        'checkout-complete' => 'Checkout Complete',
        'help-index' => 'Help Listing',
        'help-show' => 'Help Ticket',
        'help-create' => 'Help Create',
        'verify-email' => 'Verify Email',
        'login' => 'Login',
        'register' => 'Register',
        'password-set' => 'Set Password',
        'password-reset' => 'Reset Password',
        'password-email' => 'Email Password',
        'password-confirm' => 'Confirm Password',
        'email-verify' => 'Email Verify',
    ],

];
