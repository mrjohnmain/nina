<?php

return [

    'short-name' => env('APP_SHORT_NAME', env('APP_NAME', 'NINA Site')),

    'media-for-images' => false,

    'auth' => [
        // How long the emailed link for setting a first password lasts
        // Where people go after logging in or registering
        'home' => '/',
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
        // Addresses of load balancers. Without this, every visitor appears to come from the
        // balancer, and all of them share one set of rate limits
        'trusted-proxies' => [],
        // Paths that cannot send a CSRF token, and check something else instead
        'csrf-except' => [],
        'headers' => [
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=()',
        ],
    ],

    'tasks' => [
        // sync does the work during the request. background needs a queue worker
        'connection' => env('NINA_TASK_CONNECTION', 'sync'),
        'queue' => 'background',
        // For those on a plan with 'priority', if a worker listens to this first
        'priority-queue' => 'background-priority',
        'timeout' => 300,
        // Each task type, and the class with a handle($task, $user) method that does the work
        'handlers' => [],
    ],

    'account' => [
        'closed-message' => 'Your account has been deleted.',
        // A site's own tables to clear when an account closes, each with a user_id column
        'erase-tables' => [],
    ],

    'plans' => [
        // Each with a name, price, limits and, for the paid one, stripe_price
    ],

    'billing' => [
        'free-plan' => 'free',
        'paid-plan' => 'pro',
        // Lets an admin give one person a different limit, through a parameter of this name
        'limit-overrides' => [],
    ],

    'commerce' => [
        // ISO code of the main currency, which every cost is entered in. Others are added in the admin area
        'currency' => env('COMMERCE_CURRENCY', 'GBP'),
        // Whether the costs entered for products and delivery already include VAT. Customers
        // always see prices with it
        'prices-include-vat' => true,
        // Stops more being sold than a product, or its option, has left
        'track-stock' => true,
        // How few are left before the admin area's sales page calls it low
        'low-stock' => 5,
        // Lets people buy without an account
        'guest-checkout' => true,
        // The most of one thing that one order can have
        'max-quantity' => 99,
        // How long someone has to pay, during which their stock is held. Stripe allows 30 minutes to a day
        'payment-minutes' => 60,
        // Where orders can go, as ISO code => name. Only the United Kingdom if empty
        'countries' => [],
        // Each with a name, a cost and, optionally, free-from and the countries it goes to. Nothing is charged or asked if empty
        'delivery' => [],
        // Percentage of VAT on delivery
        'delivery-vat' => 0,
        // What is sent when, to the customer or, for admin, whoever is notified. Null sends nothing
        'notifications' => [
            'processing' => \MrJohnMain\Nina\Notifications\Order\Processing::class,
            'confirmation' => \MrJohnMain\Nina\Notifications\Order\Confirmation::class,
            'shipped' => \MrJohnMain\Nina\Notifications\Order\Shipped::class,
            'cancelled' => \MrJohnMain\Nina\Notifications\Order\Cancelled::class,
            'refunded' => \MrJohnMain\Nina\Notifications\Order\Refunded::class,
            'admin' => \MrJohnMain\Nina\Notifications\Admin\Order::class,
        ],
    ],

    'head' => [
        'locale' => 'en_GB',
        'image' => 'images/logo/small.jpg',
        'theme-colour' => '#ffffff',
    ],

    'guide' => [
        // Each page's address and title, with its view at guide/{address}
        'pages' => [],
    ],

    'youtube' => [
        'api-key' => env('YOUTUBE_API_KEY'),
    ],

    'calendar' => [
        // Used by Google calendars without a key of their own, and by Widget::calendar('id@group.calendar.google.com')
        'google-api-key' => env('GOOGLE_CALENDAR_API_KEY'),
        // The longest span one request for events may cover, so that repeating appointments stay quick to list
        'max-range-days' => 400,
    ],

    'widgets' => [
        // How many records Widget::feed() lists
        'feed-items' => 5,
        // The most places one booking can take
        'booking-places' => 10,
        // How many upcoming dates of a repeating appointment can be booked
        'booking-dates' => 8,
        // Ask for a captcha on bookings and newsletter sign-ups, outside the local environment
        'captcha' => false,
        // The scripts and styles the first widget on a page brings with it, or false where the layout always loads them
        'assets' => 'resources/js/nina-app.js',
        // Count how often each widget is shown and used, at /admin/widget-usage. Nothing about who is kept
        'log-usage' => env('NINA_WIDGET_USAGE', true),
        // What a site's own widget scripts may report with logUse(), by widget, such as ['newsletter' => ['open']]
        'usage-actions' => [],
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
        // Where people go after registering
        'redirect' => '/',
    ],

    'log' => [
        // How many days to keep log rows when nina:prune-logs runs. Null keeps them for ever
        'retention-days' => null,
        // A site's own log tables to clear on the same schedule
        'tables' => [],
    ],

    'errors' => [
        // Who is emailed about unhandled exceptions. Nobody, if empty
        'to' => env('ADMIN_EMAIL'),
        // Off by default on a local site and in tests
        'email' => env('NINA_ERROR_EMAILS', ! in_array(env('APP_ENV', 'production'), ['local', 'testing'])),
        // How long before the same error is emailed again
        'repeat-minutes' => 1440,
        // The most emails in an hour, however many different errors there are
        'max-per-hour' => 20,
        // A store to count them in. If null, each account has its own file cache, as one cannot write
        // another's files, and the database may be what has failed
        'cache' => null,
    ],

    'visits' => [
        // How many days to keep them, when nina:prune-logs runs. The default is enough for the dashboard to
        // compare a year with the one before. Null keeps them for ever. Say which in the site's privacy policy
        'retention-days' => 760,
        // Sites that people are sent to and come back from, which is not arriving again
        'returning-from' => ['checkout.stripe.com', 'billing.stripe.com', 'accounts.google.com', 'appleid.apple.com', 'login.microsoftonline.com'],
        // Addresses that are never recorded, as they are not for visitors, or would let whoever read them into
        // an account. Any with a token in is left out anyway
        'except' => ['admin', 'admin/*', 'ajax/*', 'password/*', 'email/*', 'stripe/*', 'health', 'up'],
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
        'guide' => env('COMPONENT_GUIDE', false),
        'account' => env('COMPONENT_ACCOUNT', false),
        'billing' => env('COMPONENT_BILLING', false),
        'visits' => env('COMPONENT_VISITS', false),
        'newsletter' => env('COMPONENT_NEWSLETTER', false),
        'poll' => env('COMPONENT_POLL', false),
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
        'newsletter' => 'Newsletter',
        'poll' => 'Polls',
        'commerce' => 'Sales',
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
        'shop' => 'Shops',
        'voucher' => 'Vouchers',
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
                'link' => base_path('files/image/upload/link'),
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
                'link' => base_path('files/image/link'),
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
                'link' => base_path('files/image/archive/link'),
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
                'link' => base_path('files/image/convert/link'),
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
