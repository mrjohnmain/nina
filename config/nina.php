<?php

return [

    'short-name' => env('APP_SHORT_NAME', env('APP_NAME', 'NINA Site')),

    'media-for-images' => false,

    'auth' => [
        // How long the emailed link for setting a first password lasts
        'password-link-days' => 7,
        // Registers Laravel's email verification routes
        'email-verification' => false,
    ],

    'security' => [
        // off, report-only or enforce. Try report-only first, and watch the browser console
        // on every kind of page, since a site's own inline scripts need a nonce to run
        'csp' => env('NINA_CSP', 'off'),
        // Added to the default policy, for example ['script-src' => ['https://example.com']]
        'csp-additions' => [],
        // Patterns for hosts other than the APP_URL domain and its subdomains. Requests for
        // anything else are refused, which stops forged hosts reaching password reset links
        'trusted-hosts' => [],
    ],

    'youtube' => [
        'api-key' => env('YOUTUBE_API_KEY'),
    ],

    'feed' => [
        // How many of the latest records each feed lists
        'items' => 50,
    ],

    'routes' => [
        // Leaves routes for disabled components out altogether, rather than redirecting
        // them home, so that their wildcard URLs cannot catch a site's own routes
        'only-enabled-components' => false,
    ],

    'registration' => [
        // invite: a registration token is required. open: anyone can register
        'mode' => 'invite',
        // Asks for a captcha when registering, outside the local environment
        'captcha' => false,
    ],

    'log' => [
        // How many days to keep log rows when nina:prune-logs runs. Null keeps them for ever
        'retention-days' => null,
    ],

    'upgrade' => [
        // detached: the web account starts the job, and needs write access to vendor
        // scheduled: run "artisan nina:upgrade --pending" every minute from the deployment
        // account's crontab, so that the web account needs neither that access nor the SSH key
        'runner' => env('NINA_UPGRADE_RUNNER', 'detached'),
        'composer-binary' => env('COMPOSER_BINARY', 'composer'),
        'ssh-key' => env('NINA_GIT_SSH_KEY', '/etc/ssh/nina_bitbucket'),
    ],

    'content' => [
        // Removes scripts and event handlers from rich text when it is saved
        'sanitise' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Enabled components
    |--------------------------------------------------------------------------
    */
    'components' => [
        'article' => env('COMPONENT_ARTICLE', false),
        'calendar' => env('COMPONENT_CALENDAR', false),
        'commerce' => env('COMPONENT_COMMERCE', false),
        'faq' => env('COMPONENT_FAQ', false),
        'help' => env('COMPONENT_HELP', false),
        'log' => env('COMPONENT_LOG', false),
        'page' => env('COMPONENT_PAGE', false),
        'post' => env('COMPONENT_POST', false),
        'product' => env('COMPONENT_PRODUCT', false),
        'registration' => env('COMPONENT_REGISTRATION', false),
        'text' => env('COMPONENT_TEXT', false),
        'form' => env('COMPONENT_FORM', false),
        'link' => env('COMPONENT_LINK', false),
        'purchase' => env('COMPONENT_PURCHASE', false),
        'gallery' => env('COMPONENT_GALLERY', false),
        'media' => env('COMPONENT_MEDIA', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Names of sections
    |--------------------------------------------------------------------------
    */
    'sections' => [
        'article' => 'Articles',
        'calendar' => 'Calendars',
        'category' => 'Categories',
        'faq' => 'FAQs',
        'form' => 'Forms',
        'gallery' => 'Gallery',
        'media' => 'Media',
        'help' => 'Help',
        'page' => 'Pages',
        'post' => 'Posts',
        'product' => 'Products',
        'registration' => 'Registration',
        'link' => 'Links',
    ],

    'display' => [
        'product' => [
            'listing' => [
                'category' => true,
                'date' => true,
                'tag' => true,
            ],
            'show' => [
                'category' => true,
                'date' => true,
                'tag' => true,
            ],
            'pagination' => [
                'order' => 'default', //or alphabetical, popularity, date or random
                'per-page' => 10
            ]
        ],
        'article' => [
            'listing' => [
                'category' => true,
                'date' => true,
                'tag' => true,
            ],
            'show' => [
                'category' => true,
                'date' => true,
                'tag' => true,
            ],
            'pagination' => [
                'order' => 'date', //or alphabetical, popularity, default or random
                'per-page' => 10
            ]
        ],
        'post' => [
            'listing' => [
                'category' => true,
                'date' => true,
                'tag' => true,
            ],
            'show' => [
                'category' => true,
                'date' => true,
                'tag' => true,
            ],
            'pagination' => [
                'order' => 'date', //or alphabetical, popularity, default or random
                'per-page' => 10
            ]
        ],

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
                'article' => base_path('files/image/upload/article'),
                'page' => base_path('files/image/upload/page'),
                'post' => base_path('files/image/upload/post'),
                'gallery' => base_path('files/image/upload/gallery'),
                'media' => base_path('files/image/upload/media'),
                'modifier' => base_path('files/image/upload/modifier'),
            ],
            'full' => [
                'product' => base_path('files/image/product'),
                'product-option' => base_path('files/image/product-option'),
                'category' => base_path('files/image/category'),
                'article' => base_path('files/image/article'),
                'page' => base_path('files/image/page'),
                'post' => base_path('files/image/post'),
                'gallery' => base_path('files/image/gallery'),
                'media' => base_path('files/image/media'),
            ],
            'archive' => [
                'product' => base_path('files/image/product/archive'),
                'product-option' => base_path('files/image/archive/product-option'),
                'category' => base_path('files/image/archive/category'),
                'article' => base_path('files/image/archive/article'),
                'page' => base_path('files/image/archive/page'),
                'post' => base_path('files/image/archive/post'),
                'gallery' => base_path('files/image/archive/gallery'),
                'media' => base_path('files/image/archive/media'),
            ],
            'convert' => [
                'product' => base_path('files/image/convert/product'),
                'product-option' => base_path('files/image/convert/product-option'),
                'category' => base_path('files/image/convert/category'),
                'article' => base_path('files/image/convert/article'),
                'page' => base_path('files/image/convert/page'),
                'post' => base_path('files/image/convert/post'),
                'gallery' => base_path('files/image/convert/gallery'),
                'media' => base_path('files/image/convert/media'),
                'modifier' => base_path('files/image/upload/modifier/convert'),
            ]
        ],
        'file' => [
            'upload' => [
                'article' => base_path('files/attachment/upload/article'),
                'product' => base_path('files/attachment/upload/product'),
                'media' => base_path('files/attachment/upload/media'),
            ],
            'live' => [
                'article' => base_path('files/attachment/article'),
                'product' => base_path('files/attachment/product'),
                'media' => base_path('files/attachment/media'),
            ],
            'archive' => [
                'article' => base_path('files/attachment/archive/article'),
                'product' => base_path('files/attachment/archive/product'),
                'media' => base_path('files/attachment/archive/media'),
            ],
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Image dimensions
    |--------------------------------------------------------------------------
    */
    'image' => [
        // Largest width or height that can be requested through an image URL
        'max-dimension' => 4000,
        // How many image URLs missing from the cache one visitor can request
        'new-sizes-per-minute' => 300,

        'background' => '#ffffff',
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
        ]
    ],

    'qr' => [
        'logo' => '/public/images/logo/qr.jpg',
        'size' => 200,
        'margin' => 1,
        'gradient' => false,
        'style' => 'square',
        'eye' =>'square',
    ],

    'date-format' => [
        'product' => 'd/m/Y',
        'post' => 'd/m/Y',
        'article' => 'd/m/Y',
    ],

    'registration-token' => [
        'expiry-days' => 7
    ],

    'page' => [

        'templates' => [
            'one' => [
                'name' => 'Single Text Area',
                'sections' => 1
            ],
            'two' => [
                'name' => 'Two Text Areas',
                'sections' => 2
            ],
            'three' => [
                'name' => 'Three Text Areas',
                'sections' => 3
            ],
            'four' => [
                'name' => 'Four Text Areas',
                'sections' => 4
            ],
        ]
    ],

];
