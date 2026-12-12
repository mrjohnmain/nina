<?php

if(config('feed.feeds')) {
    Route::feeds('feed');
}

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['middleware' => ['web']], function() {

    Route::get('url/{code}', 'UrlController@show')->name('url.show');

    \MrJohnMain\Nina\Library\Component::routes('billing', function() {
        Route::get('pricing', 'BillingController@pricing')->name('pricing');

        Route::group(['middleware' => ['auth', \Illuminate\Routing\Middleware\ThrottleRequests::class . ':10,1,billing']], function() {
            Route::post('billing/checkout', 'BillingController@checkout')->name('billing.checkout')->middleware(\Illuminate\Auth\Middleware\EnsureEmailIsVerified::class);
            Route::post('billing/portal', 'BillingController@portal')->name('billing.portal');
        });
    });

    \MrJohnMain\Nina\Library\Component::routes('account', function() {
        Route::group(['middleware' => ['auth']], function() {
            Route::get('account', 'AccountController@show')->name('account');
            Route::delete('account', 'AccountController@destroy')->name('account.destroy')->middleware(\Illuminate\Routing\Middleware\ThrottleRequests::class . ':5,1,account-close');
        });
    });

    Route::group(['middleware' => ['auth'], 'prefix' => 'task'], function() {
        Route::get('{id}', 'BackgroundTaskController@show')->name('task.show')->middleware(\Illuminate\Routing\Middleware\ThrottleRequests::class . ':120,1,task');
        Route::get('{id}/result', 'BackgroundTaskController@result')->name('task.result');
    });

    \MrJohnMain\Nina\Library\Component::routes('guide', function() {
        Route::get('guide/{page?}', 'GuideController@show')->name('guide');
    });
    
    Route::group(['middleware' => ['log']], function() {

        Route::get('/', 'HomeController@index')->name('home');

    });

    Route::group(['prefix' => 'password', 'as' => 'password.'], function() {
        Route::group(['middleware' => [\Illuminate\Routing\Middleware\ValidateSignature::class, \Illuminate\Routing\Middleware\ThrottleRequests::class . ':10,1,password-set']], function() {
            Route::get('{id}/set', 'Auth\PasswordController@set')->name('set');
            Route::post('{id}/do-set', 'Auth\PasswordController@doSet')->name('do-set');
        });
    });

    Route::group(['prefix' => 'ajax', 'as' => 'ajax.'], function() {
        Route::post('login', ['as' => 'login', 'uses' => 'Auth\AjaxController@login'])->middleware(\Illuminate\Routing\Middleware\ThrottleRequests::class . ':5,1,ajax-login');
    });

    \MrJohnMain\Nina\Library\Component::routes('faq', function() {

        Route::resource('faq', FaqController::class)->only(['index']);

        Route::group(['prefix' => 'faq'], function() {

            Route::group(['prefix' => 'image', 'middleware' => ['image']], function() {

                \MrJohnMain\Nina\Library\Component::imageRoutes('faq');

            });

        });

    });

    \MrJohnMain\Nina\Library\Component::routes('gallery', function() {

        Route::resource('gallery', GalleryController::class)->only(['index', 'show']);

        Route::group(['prefix' => 'gallery'], function() {

            Route::get('{id}/thumbnail', 'GalleryController@thumbnail')->name('gallery.thumbnail');

            Route::group(['prefix' => 'image', 'middleware' => ['image']], function() {

                \MrJohnMain\Nina\Library\Component::imageRoutes('gallery');

            });

        });

    });

    \MrJohnMain\Nina\Library\Component::routes('media', function() {

        Route::group(['prefix' => 'media', 'middleware' => ['image']], function() {

            Route::get('{id}/thumbnail', 'MediaController@thumbnail')->name('media.thumbnail');

            Route::group(['prefix' => 'image'], function() {

                \MrJohnMain\Nina\Library\Component::imageRoutes('media');

            });

        });

    });

    \MrJohnMain\Nina\Library\Component::routes('page', function() {

        Route::group(['middleware' => ['log']], function() {

            Route::resource('page', PageController::class)->only(['show']);

        });

        Route::group(['prefix' => 'page'], function() {

            Route::group(['prefix' => 'image', 'middleware' => ['image']], function() {

                \MrJohnMain\Nina\Library\Component::imageRoutes('page');

            });

        });

    });

    \MrJohnMain\Nina\Library\Component::routes('post', function() {

        Route::group(['middleware' => ['log']], function() {

            Route::resource('post', PostController::class)->only(['index', 'show']);

        });

        Route::group(['prefix' => 'post'], function() {

            Route::group(['middleware' => ['log']], function() {

                Route::get('category/{references}', 'Record\CategoryController@index')->where('references','^[a-zA-Z0-9-_\/]+$')->name('post.category.index');

                Route::group(['prefix' => 'tag'], function() {

                    Route::get('data', 'Record\TagController@data')->name('post.tag.data');
                    Route::get('{name}', 'Record\TagController@show')->name('post.tag.show');

                });

                Route::group(['prefix' => 'publish-date'], function() {

                    Route::get('{name}', 'Record\PublishDateController@show')->name('post.publish-date.show');

                });

            });

            Route::group(['prefix' => 'image', 'middleware' => ['image']], function() {

                \MrJohnMain\Nina\Library\Component::imageRoutes('post');

            });

        });

    });

    \MrJohnMain\Nina\Library\Component::routes('calendar', function() {

        Route::group(['middleware' => ['log']], function() {

            Route::resource('calendar', CalendarController::class)->only(['index', 'show']);
            Route::resource('calendar.appointment', Calendar\AppointmentController::class)->only(['index', 'show']);

        });

    });

    \MrJohnMain\Nina\Library\Component::routes('form', function() {

        Route::post('widget/{reference}/{id?}', 'WidgetController@store')->name('widget.store')->middleware(\Illuminate\Routing\Middleware\ThrottleRequests::class . ':10,1,widget');

    });

    \MrJohnMain\Nina\Library\Component::routes('category', function() {

        Route::resource('category', CategoryController::class)->only(['index', 'show']);

    });

    \MrJohnMain\Nina\Library\Component::routes('product', function() {

        Route::group(['prefix' => 'product'], function() {

            Route::group(['middleware' => ['log']], function() {

                Route::get('category/{references}', 'Record\CategoryController@index')->where('references','^[a-zA-Z0-9-_\/]+$')->name('product.category.index');

                Route::get('tag/data', 'Record\TagController@data')->name('product.tag.data');
                Route::get('tag/{name}', 'Record\TagController@show')->name('product.tag.show');

                Route::group(['prefix' => 'publish-date'], function() {

                    Route::get('{name}', 'Record\PublishDateController@show')->name('product.publish-date.show');

                });

            });

            Route::group(['middleware' => ['image']], function() {

                Route::get('{id}/full', 'ProductController@full')->name('product.full');
                Route::get('{id}/large', 'ProductController@large')->name('product.large');
                Route::get('{id}/preview', 'ProductController@preview')->name('product.preview');
                Route::get('{id}/thumbnail', 'ProductController@thumbnail')->name('product.thumbnail');

                Route::get('{product_id}/image/{image_id}/full', 'Record\ImageController@full')->name('product.image.full');
                Route::get('{product_id}/image/{image_id}/large', 'Record\ImageController@large')->name('product.image.large');
                Route::get('{product_id}/image/{image_id}/preview', 'Record\ImageController@preview')->name('product.image.preview');
                Route::get('{product_id}/image/{image_id}/thumbnail', 'Record\ImageController@thumbnail')->name('product.image.thumbnail');

                Route::get('{product_id}/option/{product_option_id}/image/{image_id}/full', 'Product\Option\ImageController@full')->name('product.option.image.full');
                Route::get('{product_id}/option/{product_option_id}/image/{image_id}/large', 'Product\Option\ImageController@large')->name('product.option.image.large');
                Route::get('{product_id}/option/{product_option_id}/image/{image_id}/preview', 'Product\Option\ImageController@preview')->name('product.option.image.preview');
                Route::get('{product_id}/option/{product_option_id}/image/{image_id}/thumbnail', 'Product\Option\ImageController@thumbnail')->name('product.option.image.thumbnail');

                Route::get('{parent_id}/{image_id}/width/{width}', 'Record\ImageController@width')->name('product.image.width');
                Route::get('{parent_id}/{image_id}/height/{height}', 'Record\ImageController@height')->name('product.image.height');
                Route::get('{parent_id}/{image_id}/scale/{width}/{height}', 'Record\ImageController@scale')->name('product.image.scale');
                Route::get('{parent_id}/{image_id}/pad/{width}/{height}', 'Record\ImageController@pad')->name('product.image.pad');
                Route::get('{parent_id}/{image_id}/crop/{width}/{height}', 'Record\ImageController@crop')->name('product.image.crop');

            });
        });

        Route::group(['middleware' => ['log']], function() {

            Route::resource('product', ProductController::class)->only(['index', 'show']);

        });

        Route::resource('product.file', Record\FileController::class)->only(['show']);
    });

    \MrJohnMain\Nina\Library\Component::routes('article', function() {

        Route::group(['prefix' => 'article'], function() {

            Route::group(['middleware' => ['log']], function() {

                Route::get('category/{references}', 'Record\CategoryController@index')->where('references','^[a-zA-Z0-9-_\/]+$')->name('article.category.index');

                Route::get('tag/data', 'Record\TagController@data')->name('article.tag.data');
                Route::get('tag/{name}', 'Record\TagController@show')->name('article.tag.show');

                Route::group(['prefix' => 'publish-date'], function() {

                    Route::get('{name}', 'Record\PublishDateController@show')->name('article.publish-date.show');

                });

            });

            Route::group(['middleware' => ['image']], function() {

                Route::get('{id}/thumbnail', 'ArticleController@thumbnail')->name('article.thumbnail');

                Route::get('{article_id}/image/{image_id}/full', 'Record\ImageController@full')->name('article.image.full');
                Route::get('{article_id}/image/{image_id}/large', 'Record\ImageController@large')->name('article.image.large');
                Route::get('{article_id}/image/{image_id}/preview', 'Record\ImageController@preview')->name('article.image.preview');
                Route::get('{article_id}/image/{image_id}/thumbnail', 'Record\ImageController@thumbnail')->name('article.image.thumbnail');

                Route::get('{parent_id}/{image_id}/width/{width}', 'Record\ImageController@width')->name('article.image.width');
                Route::get('{parent_id}/{image_id}/height/{height}', 'Record\ImageController@height')->name('article.image.height');
                Route::get('{parent_id}/{image_id}/scale/{width}/{height}', 'Record\ImageController@scale')->name('article.image.scale');
                Route::get('{parent_id}/{image_id}/pad/{width}/{height}', 'Record\ImageController@pad')->name('article.image.pad');
                Route::get('{parent_id}/{image_id}/crop/{width}/{height}', 'Record\ImageController@crop')->name('article.image.crop');

            });
        });

        Route::group(['middleware' => ['log']], function() {

            Route::resource('article', ArticleController::class)->only(['index', 'show']);

        });

        Route::resource('article.file', Record\FileController::class)->only(['show']);
    });

    \MrJohnMain\Nina\Library\Component::routes('commerce', function() {

        Route::get('basket', 'BasketController@index')->name('basket.index');
        Route::delete('basket', 'BasketController@destroy')->name('basket.destroy');

        Route::post('basket/item', 'Basket\ItemController@store')->name('basket.item.store');
        Route::put('basket/item/{id}', 'Basket\ItemController@update')->name('basket.item.update');
        Route::delete('basket/item/{id}', 'Basket\ItemController@destroy')->name('basket.item.destroy');

        // Limited so that codes cannot be guessed
        Route::post('basket/voucher', 'BasketController@storeVoucher')->name('basket.voucher.store')->middleware(\Illuminate\Routing\Middleware\ThrottleRequests::class . ':10,1,voucher');
        Route::delete('basket/voucher', 'BasketController@destroyVoucher')->name('basket.voucher.destroy');

        Route::post('currency', 'CurrencyController@store')->name('currency.store');

        Route::get('checkout', 'CheckoutController@index')->name('checkout.index');
        Route::post('checkout', 'CheckoutController@store')->name('checkout.store')->middleware(\Illuminate\Routing\Middleware\ThrottleRequests::class . ':10,1,checkout');

        // Stripe sends people back here, and those with no account have only the signature to say who they are
        Route::group(['middleware' => [\Illuminate\Routing\Middleware\ValidateSignature::class]], function() {
            Route::get('checkout/{reference}/complete', 'CheckoutController@complete')->name('checkout.complete');
            Route::get('checkout/{reference}/cancel', 'CheckoutController@cancel')->name('checkout.cancel');
        });

        Route::get('order', 'OrderController@index')->name('order.index')->middleware('auth');
        Route::get('order/{reference}', 'OrderController@show')->name('order.show')->middleware(\Illuminate\Routing\Middleware\ThrottleRequests::class . ':60,1,order');

    });

    Route::group(['middleware' => ['auth']], function() {

        Route::group(['prefix' => 'ajax', 'as' => 'ajax.'], function() {

            Route::get('ping', 'Auth\AjaxController@ping')->name('ping');
        });

        Route::group(['prefix' => 'user'], function() {
            Route::get('edit', 'UserController@edit')->name('user.edit');
            Route::put('update', 'UserController@update')->name('user.update');
        });

        \MrJohnMain\Nina\Library\Component::routes('help', function() {

            Route::post('help/{id}/close', 'HelpController@close')->name('help.close');
            Route::post('help/{id}/reopen', 'HelpController@reopen')->name('help.reopen');
            Route::get('help/{id}/download', 'HelpController@download')->name('help.download');
            Route::resource('help', HelpController::class)->only(['index', 'show', 'create', 'store', 'destroy']);
            Route::get('help/{help_id}/comment/{comment_id}/download', 'Help\CommentController@download')->name('help.comment.download');
            Route::resource('help.comment', Help\CommentController::class)->only(['create', 'store', 'destroy']);

        });

        Route::group(['prefix' => 'admin', 'as' => 'admin.'], function() {

            Route::group(['middleware' => ['author']], function() {

                Route::get('/', 'AdminController@index')->name('index');

                Route::get('site/{key}', 'Admin\SiteController@show')->name('site.show');

                Route::group(['prefix' => 'search'], function() {
                    Route::any('/', 'Admin\SearchController@index')->name('search.index');
                    Route::post('clear', 'Admin\SearchController@clear')->name('search.clear');
                });

                \MrJohnMain\Nina\Library\Component::routes('text', function() {

                    Route::get('text/list', 'Admin\TextController@list')->name('text.list');
                    Route::get('text/data', 'Admin\TextController@data')->name('text.data');
                    Route::resource('text', Admin\TextController::class);
                });

                \MrJohnMain\Nina\Library\Component::routes('link', function() {

                    Route::get('link/list', 'Admin\LinkController@list')->name('link.list');
                    Route::get('link/data', 'Admin\LinkController@data')->name('link.data');
                    Route::resource('link', Admin\LinkController::class);
                });

                \MrJohnMain\Nina\Library\Component::routes('page', function() {

                    Route::get('page/list', 'Admin\PageController@list')->name('page.list');
                    Route::get('page/data', 'Admin\PageController@data')->name('page.data');
                    Route::get('page/full', 'Admin\PageController@fullCreate')->name('page.full.create');
                    Route::get('page/full/{id}', 'Admin\PageController@fullEdit')->name('page.full.edit');
                    Route::resource('page', Admin\PageController::class);

                    Route::get('page/{id}/image/media', 'Admin\Record\ImageController@media')->name('page.image.media');
                    Route::post('page/{id}/image/media', 'Admin\Record\ImageController@storeMedia')->name('page.image.storeMedia');
                    Route::resource('page.image', Admin\Record\ImageController::class, ['only' => ['index', 'store']]);

                    Route::get('page/{id}/media/data', 'Admin\Record\MediaController@data')->name('page.media.data');
                    Route::get('page/{id}/media/list', 'Admin\Record\MediaController@list')->name('page.media.list');
                    Route::resource('page.media', Admin\Record\MediaController::class, ['only' => ['index', 'store', 'show', 'destroy']]);

                    Route::get('page/section-count/{reference}', 'Admin\PageController@sectionCount')->name('page.section-count');

                });

                \MrJohnMain\Nina\Library\Component::routes('post', function() {

                    Route::get('post/quick', 'Admin\PostController@quick')->name('post.quick');
                    Route::get('post/list', 'Admin\PostController@list')->name('post.list');
                    Route::get('post/data', 'Admin\PostController@data')->name('post.data');
                    Route::get('post/full', 'Admin\PostController@fullCreate')->name('post.full.create');
                    Route::get('post/full/{id}', 'Admin\PostController@fullEdit')->name('post.full.edit');
                    Route::resource('post', Admin\PostController::class);

                    Route::get('post/{id}/image/media', 'Admin\Record\ImageController@media')->name('post.image.media');
                    Route::post('post/{id}/image/media', 'Admin\Record\ImageController@storeMedia')->name('post.image.storeMedia');
                    Route::resource('post.image', Admin\Record\ImageController::class, ['only' => ['index', 'store']]);

                    Route::get('post/{id}/media/data', 'Admin\Record\MediaController@data')->name('post.media.data');
                    Route::get('post/{id}/media/list', 'Admin\Record\MediaController@list')->name('post.media.list');
                    Route::resource('post.media', Admin\Record\MediaController::class, ['only' => ['index', 'store', 'show', 'destroy']]);

                });

                \MrJohnMain\Nina\Library\Component::routes('article', function() {

                    Route::get('article/list', 'Admin\ArticleController@list')->name('article.list');
                    Route::get('article/data', 'Admin\ArticleController@data')->name('article.data');
                    Route::get('article/full', 'Admin\ArticleController@fullCreate')->name('article.full.create');
                    Route::get('article/full/{id}', 'Admin\ArticleController@fullEdit')->name('article.full.edit');
                    Route::resource('article', Admin\ArticleController::class);

                    Route::get('article/{id}/image/media', 'Admin\Record\ImageController@media')->name('article.image.media');
                    Route::post('article/{id}/image/media', 'Admin\Record\ImageController@storeMedia')->name('article.image.storeMedia');
                    Route::resource('article.image', Admin\Record\ImageController::class, ['only' => ['index', 'store']]);
                    Route::resource('article.file', Admin\Record\FileController::class, ['only' => ['index', 'store']]);

                    Route::get('article/{id}/media/data', 'Admin\Record\MediaController@data')->name('article.media.data');
                    Route::get('article/{id}/media/list', 'Admin\Record\MediaController@list')->name('article.media.list');
                    Route::resource('article.media', Admin\Record\MediaController::class, ['only' => ['index', 'store', 'show', 'destroy']]);
                });

                \MrJohnMain\Nina\Library\Component::routes('faq', function() {

                    Route::get('faq/{id}/image/media', 'Admin\Record\ImageController@media')->name('faq.image.media');
                    Route::post('faq/{id}/image/media', 'Admin\Record\ImageController@storeMedia')->name('faq.image.storeMedia');
                    Route::resource('faq.image', Admin\Record\ImageController::class, ['only' => ['index', 'store']]);

                    Route::get('faq/{id}/media/data', 'Admin\Record\MediaController@data')->name('faq.media.data');
                    Route::get('faq/{id}/media/list', 'Admin\Record\MediaController@list')->name('faq.media.list');
                    Route::resource('faq.media', Admin\Record\MediaController::class, ['only' => ['index', 'store', 'show', 'destroy']]);

                    Route::get('faq/list', 'Admin\FaqController@list')->name('faq.list');
                    Route::get('faq/data', 'Admin\FaqController@data')->name('faq.data');
                    Route::post('faq/sort', 'Admin\FaqController@doSort')->name('faq.sort');
                    Route::resource('faq', Admin\FaqController::class);

                });

                \MrJohnMain\Nina\Library\Component::routes('gallery', function() {

                    Route::get('gallery/list', 'Admin\GalleryController@list')->name('gallery.list');
                    Route::get('gallery/data', 'Admin\GalleryController@data')->name('gallery.data');

                    Route::resource('gallery', Admin\GalleryController::class);
                    Route::resource('gallery.image', Admin\Record\ImageController::class, ['only' => ['index', 'store']]);

                    Route::get('gallery/{id}/media/data', 'Admin\Record\MediaController@data')->name('gallery.media.data');
                    Route::get('gallery/{id}/media/list', 'Admin\Record\MediaController@list')->name('gallery.media.list');
                    Route::resource('gallery.media', Admin\Record\MediaController::class, ['only' => ['index', 'store', 'show', 'destroy']]);

                });

                \MrJohnMain\Nina\Library\Component::routes('media', function() {

                    Route::get('media/list', 'Admin\MediaController@list')->name('media.list');
                    Route::get('media/data', 'Admin\MediaController@data')->name('media.data');
                    Route::put('media/{id}/name', 'Admin\MediaController@name')->name('media.name');

                    Route::resource('media', Admin\MediaController::class);
                    Route::resource('media.image', Admin\Record\ImageController::class, ['only' => ['index', 'store']]);

                });

                \MrJohnMain\Nina\Library\Component::routes('category', function() {

                    Route::post('category/resync', 'Admin\CategoryController@resync')->name('category.resync');
                    Route::get('category/list', 'Admin\CategoryController@list')->name('category.list');
                    Route::get('category/data', 'Admin\CategoryController@data')->name('category.data');
                    Route::get('category/select/{type}', 'Admin\CategoryController@select')->name('category.select');
                    Route::resource('category', Admin\CategoryController::class);

                });
                
                Route::get('tag/edit', 'Admin\TagController@edit')->name('tag.edit');

                Route::resource('qr', Admin\QrController::class, ['only' => ['index', 'store']]);
                Route::get('qr/simple', 'Admin\QrController@simple')->name('qr.simple');
            });

            Route::group(['middleware' => ['admin']], function() {

                Route::get('user/list', 'Admin\UserController@list')->name('user.list');
                Route::get('user/data', 'Admin\UserController@data')->name('user.data');
                Route::resource('user', Admin\UserController::class);

                Route::get('url/list', 'Admin\UrlController@list')->name('url.list');
                Route::get('url/data', 'Admin\UrlController@data')->name('url.data');
                Route::resource('url', Admin\UrlController::class);

                Route::resource('image-modifier', Admin\ImageModifierController::class)->only(['index', 'store', 'show']);
                Route::group(['record_type' => 'modifier'], function() {
                    Route::resource('image-modifier.image', Admin\Record\ImageController::class, ['only' => ['index', 'store']]);
                });

                \MrJohnMain\Nina\Library\Component::routes('registration', function() {

                    Route::get('registration-token/list', 'Admin\RegistrationTokenController@list')->name('registration-token.list');
                    Route::post('registration-token/{id}/resend', 'Admin\RegistrationTokenController@resend')->name('registration-token.resend');
                    Route::resource('registration-token', Admin\RegistrationTokenController::class);
                });

                \MrJohnMain\Nina\Library\Component::routes('calendar', function() {

                    Route::get('calendar/list', 'Admin\CalendarController@list')->name('calendar.list');
                    Route::get('calendar/data', 'Admin\CalendarController@data')->name('calendar.data');
                    Route::resource('calendar', Admin\CalendarController::class);

                    Route::get('calendar/{id}/appointment/list', 'Admin\Calendar\AppointmentController@list')->name('calendar.appointment.list');
                    Route::resource('calendar.appointment', Admin\Calendar\AppointmentController::class)->except(['index']);

                });

                \MrJohnMain\Nina\Library\Component::routes('form', function() {

                    Route::get('form/list', 'Admin\FormController@list')->name('form.list');
                    Route::get('form/data', 'Admin\FormController@data')->name('form.data');
                    Route::resource('form', Admin\FormController::class);

                    Route::get('form/{id}/field/list', 'Admin\Form\FieldController@list')->name('form.field.list');
                    Route::post('form/{id}/field/sort', 'Admin\Form\FieldController@sort')->name('form.field.sort');
                    Route::resource('form.field', Admin\Form\FieldController::class)->except(['index']);

                    Route::resource('form.blacklist', Admin\Form\BlacklistController::class)->only(['create']);

                    Route::get('form/{id}/response/list', 'Admin\Form\ResponseController@list')->name('form.response.list');
                    Route::get('form/{id}/response/data', 'Admin\Form\ResponseController@data')->name('form.response.data');

                    Route::post('form/{form_id}/response/{response_id}/release', 'Admin\Form\ResponseController@release')->name('form.response.release');
                    Route::post('form/{form_id}/response/{response_id}/resend', 'Admin\Form\ResponseController@resend')->name('form.response.resend');

                    Route::resource('form.response', Admin\Form\ResponseController::class)->only(['index', 'show', 'destroy']);

                    Route::resource('response', Admin\ResponseController::class)->only(['index']);

                });

                \MrJohnMain\Nina\Library\Component::routes('product', function() {

                    Route::get('product/list', 'Admin\ProductController@list')->name('product.list');
                    Route::get('product/data', 'Admin\ProductController@data')->name('product.data');
                    Route::get('product/select', 'Admin\ProductController@select')->name('product.select');

                    Route::get('product-option-type/list', 'Admin\ProductOptionTypeController@list')->name('product-option-type.list');
                    Route::get('product-attribute-type/list', 'Admin\ProductAttributeTypeController@list')->name('product-attribute-type.list');

                    Route::resource('product', Admin\ProductController::class);
                    Route::resource('product-option-type', Admin\ProductOptionTypeController::class);
                    Route::resource('product-option-type-value', Admin\ProductOptionTypeValueController::class, ['only' => ['create']]);
                    Route::resource('product-attribute-type', Admin\ProductAttributeTypeController::class);
                    Route::resource('product.attribute', Admin\Product\AttributeController::class, ['only' => ['create', 'edit']]);
                    Route::resource('product.option', Admin\Product\OptionController::class, ['only' => ['create', 'edit']]);
                    Route::resource('product.option.image', Admin\Product\Option\ImageController::class, ['only' => ['index', 'show', 'store']]);

                    Route::get('product/{id}/image/media', 'Admin\Record\ImageController@media')->name('product.image.media');
                    Route::post('product/{id}/image/media', 'Admin\Record\ImageController@storeMedia')->name('product.image.storeMedia');
                    Route::resource('product.image', Admin\Record\ImageController::class, ['only' => ['index', 'store']]);
                    Route::resource('product.file', Admin\Record\FileController::class, ['only' => ['index', 'store']]);
                });

                \MrJohnMain\Nina\Library\Component::routes('purchase', function() {

                    Route::resource('purchase-url', Admin\PurchaseUrlController::class, ['only' => ['index', 'create', 'edit']]);

                });

                \MrJohnMain\Nina\Library\Component::routes('commerce', function() {

                    Route::get('commerce', 'Admin\CommerceController@index')->name('commerce.index');

                    Route::get('vat-rate/list', 'Admin\VatRateController@list')->name('vat-rate.list');
                    Route::get('vat-rate/data', 'Admin\VatRateController@data')->name('vat-rate.data');
                    Route::resource('vat-rate', Admin\VatRateController::class);

                    Route::get('currency/list', 'Admin\CurrencyController@list')->name('currency.list');
                    Route::get('currency/data', 'Admin\CurrencyController@data')->name('currency.data');
                    Route::resource('currency', Admin\CurrencyController::class);

                    Route::post('order/{id}/ship', 'Admin\OrderController@ship')->name('order.ship');
                    Route::post('order/{id}/charge', 'Admin\OrderController@charge')->name('order.charge');
                    Route::post('order/{id}/cancel', 'Admin\OrderController@cancel')->name('order.cancel');
                    Route::put('order/{id}/parameters', 'Admin\OrderController@parameters')->name('order.parameters');
                    Route::get('order/list', 'Admin\OrderController@list')->name('order.list');
                    Route::get('order/data', 'Admin\OrderController@data')->name('order.data');
                    Route::post('order/{id}/payment/{payment_id}/refund', 'Admin\Order\PaymentController@refund')->name('order.payment.refund');
                    Route::resource('order', Admin\OrderController::class)->only(['index', 'show']);
                    Route::resource('order.payment', Admin\Order\PaymentController::class)->only(['index', 'show']);

                    Route::post('payment/{id}/charge', 'Admin\PaymentController@charge')->name('payment.charge');
                    Route::post('payment/{id}/refund', 'Admin\PaymentController@refund')->name('payment.refund');
                    Route::get('payment/list', 'Admin\PaymentController@list')->name('payment.list');
                    Route::get('payment/data', 'Admin\PaymentController@data')->name('payment.data');
                    Route::resource('payment', Admin\PaymentController::class)->only(['index', 'show']);

                    Route::get('voucher/list', 'Admin\VoucherController@list')->name('voucher.list');
                    Route::get('voucher/data', 'Admin\VoucherController@data')->name('voucher.data');
                    Route::resource('voucher', Admin\VoucherController::class)->except(['show']);

                    Route::get('shop/list', 'Admin\ShopController@list')->name('shop.list');
                    Route::get('shop/data', 'Admin\ShopController@data')->name('shop.data');
                    Route::resource('shop', Admin\ShopController::class)->except(['show']);

                });

                \MrJohnMain\Nina\Library\Component::routes('help', function() {

                    Route::post('help/{id}/close', 'Admin\HelpController@close')->name('help.close');
                    Route::post('help/{id}/reopen', 'Admin\HelpController@reopen')->name('help.reopen');
                    Route::get('help/{id}/download', 'Admin\HelpController@download')->name('help.download');
                    Route::resource('help', Admin\HelpController::class)->only(['index', 'show', 'destroy']);
                    Route::get('help/{help_id}/comment/{comment_id}/download', 'Admin\Help\CommentController@download')->name('help.comment.download');
                    Route::resource('help.comment', Admin\Help\CommentController::class)->except(['index']);
                });

                \MrJohnMain\Nina\Library\Component::routes('log', function() {

                    Route::group(['prefix' => 'log', 'as' => 'log.'], function() {
                        Route::get('index', 'Admin\LogController@index')->name('index');
                        Route::get('access', 'Admin\LogController@access')->name('access');
                        Route::get('activity', 'Admin\LogController@activity')->name('activity');
                        Route::get('url', 'Admin\LogController@url')->name('url');
                        Route::get('view', 'Admin\LogController@view')->name('view');
                    });
                });

            });

            Route::group(['middleware' => ['super']], function() {

                Route::get('setting/list', 'Admin\SettingController@list')->name('setting.list');
                Route::resource('setting', Admin\SettingController::class);

                Route::get('information/list', 'Admin\InformationController@list')->name('information.list');
                Route::get('information/data', 'Admin\InformationController@data')->name('information.data');
                Route::resource('information', Admin\InformationController::class);

            });

            Route::group(['middleware' => ['mega']], function() {

                Route::get('version/release', 'Admin\VersionController@release')->name('version.release');

                Route::post('version/release', 'Admin\VersionController@doRelease')->name('version.do-release')->middleware(\Illuminate\Routing\Middleware\ThrottleRequests::class . ':5,1,nina-upgrade');

                Route::get('version/status', 'Admin\VersionController@upgradeStatus')->name('version.status');

            });

        });
    });
});

Auth::routes(['verify' => config('nina.auth.email-verification', false)]);