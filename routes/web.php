<?php

\DB::enableQueryLog();

Route::feeds('feed');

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
    
    Route::group(['middleware' => ['log']], function() {

        Route::get('/', 'HomeController@index')->name('home');

    });

    Route::group(['prefix' => 'password', 'as' => 'password.'], function() {
        Route::get('{id}/set', 'Auth\PasswordController@set')->name('set');
        Route::post('{id}/do-set', 'Auth\PasswordController@doSet')->name('do-set');
    });

    Route::group(['prefix' => 'ajax', 'as' => 'ajax.'], function() {
        Route::post('login', ['as' => 'login', 'uses' => 'Auth\AjaxController@login']);
    });

    Route::any('logout', 'Auth\LoginController@logout');

    Route::group(['middleware' => ['component:faq']], function() {

        Route::resource('faq', FaqController::class)->only(['index']);

    });

    Route::group(['prefix' => 'image', 'middleware' => ['image']], function() {

        Route::get('{parent_id}/{image_id}/thumbnail', 'ImageController@thumbnail')->name('image.thumbnail');
        Route::get('{parent_id}/{image_id}/full', 'ImageController@full')->name('image.full');
        Route::get('{parent_id}/{image_id}/large', 'ImageController@large')->name('image.large');
        Route::get('{parent_id}/{image_id}/preview', 'ImageController@preview')->name('image.preview');
        Route::get('{parent_id}/{image_id}/width/{width}', 'ImageController@width')->name('image.width');
        Route::get('{parent_id}/{image_id}/height/{height}', 'ImageController@height')->name('image.height');
        Route::get('{parent_id}/{image_id}/scale/{width}/{height}', 'ImageController@scale')->name('image.scale');
        Route::get('{parent_id}/{image_id}/pad/{width}/{height}', 'ImageController@pad')->name('image.pad');
        Route::get('{parent_id}/{image_id}/crop/{width}/{height}', 'ImageController@crop')->name('image.crop');

    });

    Route::group(['middleware' => ['component:gallery']], function() {

        Route::resource('gallery', GalleryController::class)->only(['index', 'show']);

        Route::group(['prefix' => 'gallery'], function() {

            Route::get('{id}/thumbnail', 'GalleryController@thumbnail')->name('gallery.thumbnail');

            Route::group(['prefix' => 'image', 'middleware' => ['image']], function() {

                Route::get('{parent_id}/{image_id}/thumbnail', 'Gallery\ImageController@thumbnail')->name('gallery.image.thumbnail');
                Route::get('{parent_id}/{image_id}/full', 'Gallery\ImageController@full')->name('gallery.image.full');
                Route::get('{parent_id}/{image_id}/large', 'Gallery\ImageController@large')->name('gallery.image.large');
                Route::get('{parent_id}/{image_id}/preview', 'Gallery\ImageController@preview')->name('gallery.image.preview');
                Route::get('{parent_id}/{image_id}/width/{width}', 'Gallery\ImageController@width')->name('gallery.image.width');
                Route::get('{parent_id}/{image_id}/height/{height}', 'Gallery\ImageController@height')->name('gallery.image.height');
                Route::get('{parent_id}/{image_id}/scale/{width}/{height}', 'Gallery\ImageController@scale')->name('gallery.image.scale');
                Route::get('{parent_id}/{image_id}/pad/{width}/{height}', 'Gallery\ImageController@pad')->name('gallery.image.pad');
                Route::get('{parent_id}/{image_id}/crop/{width}/{height}', 'Gallery\ImageController@crop')->name('gallery.image.crop');

            });

        });

    });

    Route::group(['middleware' => ['component:media']], function() {

        Route::resource('media', MediaController::class);

        Route::group(['prefix' => 'media', 'middleware' => ['image']], function() {

            Route::get('{id}/thumbnail', 'MediaController@thumbnail')->name('media.thumbnail');

            Route::group(['prefix' => 'image'], function() {

                Route::get('{parent_id}/{image_id}/thumbnail', 'Media\ImageController@thumbnail')->name('media.image.thumbnail');
                Route::get('{parent_id}/{image_id}/full', 'Media\ImageController@full')->name('media.image.full');
                Route::get('{parent_id}/{image_id}/large', 'Media\ImageController@large')->name('media.image.large');
                Route::get('{parent_id}/{image_id}/preview', 'Media\ImageController@preview')->name('media.image.preview');
                Route::get('{parent_id}/{image_id}/width/{width}', 'Media\ImageController@width')->name('media.image.width');
                Route::get('{parent_id}/{image_id}/height/{height}', 'Media\ImageController@height')->name('media.image.height');
                Route::get('{parent_id}/{image_id}/scale/{width}/{height}', 'Media\ImageController@scale')->name('media.image.scale');
                Route::get('{parent_id}/{image_id}/pad/{width}/{height}', 'Media\ImageController@pad')->name('media.image.pad');
                Route::get('{parent_id}/{image_id}/crop/{width}/{height}', 'Media\ImageController@crop')->name('media.image.crop');

            });

        });

    });

    Route::group(['middleware' => ['component:page']], function() {

        Route::group(['middleware' => ['log']], function() {

            Route::resource('page', PageController::class)->only(['show']);

        });

        Route::group(['prefix' => 'page'], function() {

            Route::group(['prefix' => 'image', 'middleware' => ['image']], function() {

                Route::get('{parent_id}/{image_id}/thumbnail', 'Page\ImageController@thumbnail')->name('page.image.thumbnail');
                Route::get('{parent_id}/{image_id}/full', 'Page\ImageController@full')->name('page.image.full');
                Route::get('{parent_id}/{image_id}/large', 'Page\ImageController@large')->name('page.image.large');
                Route::get('{parent_id}/{image_id}/preview', 'Page\ImageController@preview')->name('page.image.preview');
                Route::get('{parent_id}/{image_id}/width/{width}', 'Page\ImageController@width')->name('page.image.width');
                Route::get('{parent_id}/{image_id}/height/{height}', 'Page\ImageController@height')->name('page.image.height');
                Route::get('{parent_id}/{image_id}/scale/{width}/{height}', 'Page\ImageController@scale')->name('page.image.scale');
                Route::get('{parent_id}/{image_id}/pad/{width}/{height}', 'Page\ImageController@pad')->name('page.image.pad');
                Route::get('{parent_id}/{image_id}/crop/{width}/{height}', 'Page\ImageController@crop')->name('page.image.crop');

            });

        });

    });

    Route::group(['middleware' => ['component:post']], function() {

        Route::group(['middleware' => ['log']], function() {

            Route::resource('post', PostController::class)->only(['index', 'show']);

        });

        Route::group(['prefix' => 'post'], function() {

            Route::group(['middleware' => ['log']], function() {

                Route::get('category/{references}', 'Post\CategoryController@index')->where('references','^[a-zA-Z0-9-_\/]+$')->name('post.category.index');

                Route::group(['prefix' => 'tag'], function() {

                    Route::get('data', 'Post\TagController@data')->name('post.tag.data');
                    Route::get('{name}', 'Post\TagController@show')->name('post.tag.show');

                });

                Route::group(['prefix' => 'publish-date'], function() {

                    Route::get('{name}', 'Post\PublishDateController@show')->name('post.publish-date.show');

                });

            });

            Route::group(['prefix' => 'image', 'middleware' => ['image']], function() {

                Route::get('{parent_id}/{image_id}/full', 'Post\ImageController@full')->name('post.image.full');
                Route::get('{parent_id}/{image_id}/large', 'Post\ImageController@large')->name('post.image.large');
                Route::get('{parent_id}/{image_id}/preview', 'Post\ImageController@preview')->name('post.image.preview');
                Route::get('{parent_id}/{image_id}/width/{width}', 'Post\ImageController@width')->name('post.image.width');
                Route::get('{parent_id}/{image_id}/height/{height}', 'Post\ImageController@height')->name('post.image.height');
                Route::get('{parent_id}/{image_id}/scale/{width}/{height}', 'Post\ImageController@scale')->name('post.image.scale');
                Route::get('{parent_id}/{image_id}/pad/{width}/{height}', 'Post\ImageController@pad')->name('post.image.pad');
                Route::get('{parent_id}/{image_id}/crop/{width}/{height}', 'Post\ImageController@crop')->name('post.image.crop');

            });

        });

    });

    Route::group(['middleware' => ['component:calendar']], function() {

        Route::group(['middleware' => ['log']], function() {

            Route::resource('calendar', CalendarController::class)->only(['index', 'show']);
            Route::resource('calendar.appointment', Calendar\AppointmentController::class)->only(['index', 'show']);

        });

    });

    Route::group(['middleware' => ['component:form']], function() {

        Route::post('widget/{reference}/{id?}', 'WidgetController@store')->name('widget.store');

    });

    Route::group(['middleware' => ['component:category']], function() {

        Route::resource('category', CategoryController::class)->only(['index', 'show']);

    });

    Route::group(['middleware' => ['component:product']], function() {

        Route::group(['prefix' => 'product'], function() {

            Route::group(['middleware' => ['log']], function() {

                Route::get('category/{references}', 'Product\CategoryController@index')->where('references','^[a-zA-Z0-9-_\/]+$')->name('product.category.index');

                Route::get('tag/data', 'Product\TagController@data')->name('product.tag.data');
                Route::get('tag/{name}', 'Product\TagController@show')->name('product.tag.show');

                Route::group(['prefix' => 'publish-date'], function() {

                    Route::get('{name}', 'Product\PublishDateController@show')->name('product.publish-date.show');

                });

            });

            Route::group(['middleware' => ['image']], function() {

                Route::get('{id}/full', 'ProductController@full')->name('product.full');
                Route::get('{id}/large', 'ProductController@large')->name('product.large');
                Route::get('{id}/preview', 'ProductController@preview')->name('product.preview');
                Route::get('{id}/thumbnail', 'ProductController@thumbnail')->name('product.thumbnail');

                Route::get('{product_id}/image/{image_id}/full', 'Product\ImageController@full')->name('product.image.full');
                Route::get('{product_id}/image/{image_id}/large', 'Product\ImageController@large')->name('product.image.large');
                Route::get('{product_id}/image/{image_id}/preview', 'Product\ImageController@preview')->name('product.image.preview');
                Route::get('{product_id}/image/{image_id}/thumbnail', 'Product\ImageController@thumbnail')->name('product.image.thumbnail');

                Route::get('{product_id}/option/{product_option_id}/image/{image_id}/full', 'Product\Option\ImageController@full')->name('product.option.image.full');
                Route::get('{product_id}/option/{product_option_id}/image/{image_id}/large', 'Product\Option\ImageController@large')->name('product.option.image.large');
                Route::get('{product_id}/option/{product_option_id}/image/{image_id}/preview', 'Product\Option\ImageController@preview')->name('product.option.image.preview');
                Route::get('{product_id}/option/{product_option_id}/image/{image_id}/thumbnail', 'Product\Option\ImageController@thumbnail')->name('product.option.image.thumbnail');

                Route::group(['prefix' => 'image'], function() {

                    Route::get('{parent_id}/{image_id}/full', 'Product\ImageController@full')->name('product.image.full');
                    Route::get('{parent_id}/{image_id}/large', 'Product\ImageController@large')->name('product.image.large');
                    Route::get('{parent_id}/{image_id}/preview', 'Product\ImageController@preview')->name('product.image.preview');
                    Route::get('{parent_id}/{image_id}/width/{width}', 'Product\ImageController@width')->name('product.image.width');
                    Route::get('{parent_id}/{image_id}/height/{height}', 'Product\ImageController@height')->name('product.image.height');
                    Route::get('{parent_id}/{image_id}/scale/{width}/{height}', 'Product\ImageController@scale')->name('product.image.scale');
                    Route::get('{parent_id}/{image_id}/pad/{width}/{height}', 'Product\ImageController@pad')->name('product.image.pad');
                    Route::get('{parent_id}/{image_id}/crop/{width}/{height}', 'Product\ImageController@crop')->name('product.image.crop');

                });
            });
        });

        Route::group(['middleware' => ['log']], function() {

            Route::resource('product', ProductController::class)->only(['index', 'show']);

        });

        Route::resource('product.file', Product\FileController::class)->only(['show']);
    });

    Route::group(['middleware' => ['component:article']], function() {

        Route::group(['prefix' => 'article'], function() {

            Route::group(['middleware' => ['log']], function() {

                Route::get('category/{references}', 'Article\CategoryController@index')->where('references','^[a-zA-Z0-9-_\/]+$')->name('article.category.index');

                Route::get('tag/data', 'Article\TagController@data')->name('article.tag.data');
                Route::get('tag/{name}', 'Article\TagController@show')->name('article.tag.show');

                Route::group(['prefix' => 'publish-date'], function() {

                    Route::get('{name}', 'Article\PublishDateController@show')->name('article.publish-date.show');

                });

            });

            Route::group(['middleware' => ['image']], function() {

                Route::get('{id}/thumbnail', 'ArticleController@thumbnail')->name('article.thumbnail');

                Route::get('{article_id}/image/{image_id}/full', 'Article\ImageController@full')->name('article.image.full');
                Route::get('{article_id}/image/{image_id}/large', 'Article\ImageController@large')->name('article.image.large');
                Route::get('{article_id}/image/{image_id}/preview', 'Article\ImageController@preview')->name('article.image.preview');
                Route::get('{article_id}/image/{image_id}/thumbnail', 'Article\ImageController@thumbnail')->name('article.image.thumbnail');

                Route::group(['prefix' => 'image'], function() {

                    Route::get('{parent_id}/{image_id}/full', 'Article\ImageController@full')->name('article.image.full');
                    Route::get('{parent_id}/{image_id}/large', 'Article\ImageController@large')->name('article.image.large');
                    Route::get('{parent_id}/{image_id}/preview', 'Article\ImageController@preview')->name('article.image.preview');
                    Route::get('{parent_id}/{image_id}/width/{width}', 'Article\ImageController@width')->name('article.image.width');
                    Route::get('{parent_id}/{image_id}/height/{height}', 'Article\ImageController@height')->name('article.image.height');
                    Route::get('{parent_id}/{image_id}/scale/{width}/{height}', 'Article\ImageController@scale')->name('article.image.scale');
                    Route::get('{parent_id}/{image_id}/pad/{width}/{height}', 'Article\ImageController@pad')->name('article.image.pad');
                    Route::get('{parent_id}/{image_id}/crop/{width}/{height}', 'Article\ImageController@crop')->name('article.image.crop');

                });
            });
        });

        Route::group(['middleware' => ['log']], function() {

            Route::resource('article', ArticleController::class)->only(['index', 'show']);

        });

        Route::resource('article.file', Article\FileController::class)->only(['show']);
    });

    Route::group(['middleware' => ['component:commerce']], function() {

        Route::resource('basket', BasketController::class);
        Route::resource('basket.item', Basket\ItemController::class);

        Route::resource('checkout', CheckoutController::class);

    });

    Route::group(['middleware' => ['auth']], function() {

        Route::group(['prefix' => 'ajax', 'as' => 'ajax.'], function() {

            Route::get('ping', ['as' => 'ping', function(\Request $request) {
                session()->reflash();
                return response()->json('OK');
            }]);
        });

        Route::group(['prefix' => 'user'], function() {
            Route::get('edit', 'UserController@edit')->name('user.edit');
            Route::put('update', 'UserController@update')->name('user.update');
        });

        Route::resource('user.address', User\AddressController::class);

        Route::group(['middleware' => ['component:help']], function() {

            Route::get('help/{id}/close', 'HelpController@close')->name('help.close');
            Route::get('help/{id}/reopen', 'HelpController@reopen')->name('help.reopen');
            Route::get('help/{id}/download', 'HelpController@download')->name('help.download');
            Route::resource('help', HelpController::class)->only(['index', 'show', 'create', 'store', 'destroy']);
            Route::get('help/{help_id}/comment/{comment_id}/download', 'Help\CommentController@download')->name('help.comment.download');
            Route::resource('help.comment', Help\CommentController::class)->only(['create', 'store', 'destroy']);

        });

        Route::group(['prefix' => 'admin', 'as' => 'admin.'], function() {

            Route::group(['middleware' => ['author']], function() {

                Route::get('/', 'AdminController@index')->name('index');

                Route::group(['prefix' => 'search'], function() {
                    Route::any('/', 'Admin\SearchController@index')->name('search.index');
                    Route::get('clear', 'Admin\SearchController@clear')->name('search.clear');
                });

                Route::group(['middleware' => ['component:text']], function() {

                    Route::get('text/list', 'Admin\TextController@list')->name('text.list');
                    Route::get('text/data', 'Admin\TextController@data')->name('text.data');
                    Route::resource('text', Admin\TextController::class);
                });

                Route::group(['middleware' => ['component:link']], function() {

                    Route::get('link/list', 'Admin\LinkController@list')->name('link.list');
                    Route::get('link/data', 'Admin\LinkController@data')->name('link.data');
                    Route::resource('link', Admin\LinkController::class);
                });

                Route::group(['middleware' => ['component:page']], function() {

                    Route::get('page/list', 'Admin\PageController@list')->name('page.list');
                    Route::get('page/data', 'Admin\PageController@data')->name('page.data');
                    Route::get('page/full', 'Admin\PageController@fullCreate')->name('page.full.create');
                    Route::get('page/full/{id}', 'Admin\PageController@fullEdit')->name('page.full.edit');
                    Route::resource('page', Admin\PageController::class);

                    Route::get('page/{id}/image/media', 'Admin\Page\ImageController@media')->name('page.image.media');
                    Route::post('page/{id}/image/media', 'Admin\Page\ImageController@storeMedia')->name('page.image.media');
                    Route::resource('page.image', Admin\Page\ImageController::class, ['only' => ['index', 'show', 'store']]);

                    Route::get('page/{id}/media/data', 'Admin\Page\MediaController@data')->name('page.media.data');
                    Route::get('page/{id}/media/list', 'Admin\Page\MediaController@list')->name('page.media.list');
                    Route::resource('page.media', Admin\Page\MediaController::class, ['only' => ['index', 'store', 'show', 'destroy']]);

                    Route::get('page/section-count/{reference}', 'Admin\PageController@sectionCount')->name('page.section-count');

                });

                Route::group(['middleware' => ['component:post']], function() {

                    Route::get('post/quick', 'Admin\PostController@quick')->name('post.quick');
                    Route::get('post/list', 'Admin\PostController@list')->name('post.list');
                    Route::get('post/data', 'Admin\PostController@data')->name('post.data');
                    Route::get('post/full', 'Admin\PostController@fullCreate')->name('post.full.create');
                    Route::get('post/full/{id}', 'Admin\PostController@fullEdit')->name('post.full.edit');
                    Route::resource('post', Admin\PostController::class);

                    Route::get('post/{id}/image/media', 'Admin\Post\ImageController@media')->name('post.image.media');
                    Route::post('post/{id}/image/media', 'Admin\Post\ImageController@storeMedia')->name('post.image.media');
                    Route::resource('post.image', Admin\Post\ImageController::class, ['only' => ['index', 'show', 'store']]);

                    Route::get('post/{id}/media/data', 'Admin\Post\MediaController@data')->name('post.media.data');
                    Route::get('post/{id}/media/list', 'Admin\Post\MediaController@list')->name('post.media.list');
                    Route::resource('post.media', Admin\Post\MediaController::class, ['only' => ['index', 'store', 'show', 'destroy']]);

                });

                Route::group(['middleware' => ['component:article']], function() {

                    Route::get('article/list', 'Admin\ArticleController@list')->name('article.list');
                    Route::get('article/data', 'Admin\ArticleController@data')->name('article.data');
                    Route::get('article/full', 'Admin\ArticleController@fullCreate')->name('article.full.create');
                    Route::get('article/full/{id}', 'Admin\ArticleController@fullEdit')->name('article.full.edit');
                    Route::resource('article', Admin\ArticleController::class);

                    Route::get('article/{id}/image/media', 'Admin\Article\ImageController@media')->name('article.image.media');
                    Route::post('article/{id}/image/media', 'Admin\Article\ImageController@storeMedia')->name('article.image.media');
                    Route::resource('article.image', Admin\Article\ImageController::class, ['only' => ['index', 'store']]);
                    Route::resource('article.file', Admin\Article\FileController::class, ['only' => ['index', 'store']]);

                    Route::get('article/{id}/media/data', 'Admin\Article\MediaController@data')->name('article.media.data');
                    Route::get('article/{id}/media/list', 'Admin\Article\MediaController@list')->name('article.media.list');
                    Route::resource('article.media', Admin\Article\MediaController::class, ['only' => ['index', 'store', 'show', 'destroy']]);
                });

                Route::group(['middleware' => ['component:faq']], function() {

                    Route::get('faq/{id}/image/media', 'Admin\Faq\ImageController@media')->name('faq.image.media');
                    Route::post('faq/{id}/image/media', 'Admin\Faq\ImageController@storeMedia')->name('faq.image.media');
                    Route::resource('faq.image', Admin\Page\ImageController::class, ['only' => ['index', 'show', 'store']]);

                    Route::get('faq/{id}/media/data', 'Admin\Faq\MediaController@data')->name('faq.media.data');
                    Route::get('faq/{id}/media/list', 'Admin\Faq\MediaController@list')->name('faq.media.list');
                    Route::resource('faq.media', Admin\Faq\MediaController::class, ['only' => ['index', 'store', 'show', 'destroy']]);

                    Route::get('faq/list', 'Admin\FaqController@list')->name('faq.list');
                    Route::get('faq/data', 'Admin\FaqController@data')->name('faq.data');
                    Route::post('faq/sort', 'Admin\FaqController@doSort')->name('faq.sort');
                    Route::resource('faq', Admin\FaqController::class);

                });

                Route::group(['middleware' => ['component:gallery']], function() {

                    Route::get('gallery/list', 'Admin\GalleryController@list')->name('gallery.list');
                    Route::get('gallery/data', 'Admin\GalleryController@data')->name('gallery.data');

                    Route::resource('gallery', Admin\GalleryController::class);
                    Route::resource('gallery.image', Admin\Gallery\ImageController::class, ['only' => ['index', 'store']]);

                    Route::get('gallery/{id}/media/data', 'Admin\Gallery\MediaController@data')->name('gallery.media.data');
                    Route::get('gallery/{id}/media/list', 'Admin\Gallery\MediaController@list')->name('gallery.media.list');
                    Route::resource('gallery.media', Admin\Gallery\MediaController::class, ['only' => ['index', 'store', 'show', 'destroy']]);

                });

                Route::group(['middleware' => ['component:media']], function() {

                    Route::get('media/list', 'Admin\MediaController@list')->name('media.list');
                    Route::get('media/data', 'Admin\MediaController@data')->name('media.data');
                    Route::put('media/{id}/name', 'Admin\MediaController@name')->name('media.name');

                    Route::resource('media', Admin\MediaController::class);
                    Route::resource('media.image', Admin\Media\ImageController::class, ['only' => ['index', 'store']]);

                });

                Route::group(['middleware' => ['component:category']], function() {

                    Route::get('category/resync', 'Admin\CategoryController@resync')->name('category.resync');
                    Route::get('category/list', 'Admin\CategoryController@list')->name('category.list');
                    Route::get('category/data', 'Admin\CategoryController@data')->name('category.data');
                    Route::get('category/sort', 'Admin\CategoryController@sort')->name('category.sort');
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

                Route::resource('image-modifier', Admin\ImageModifierController::class)->only(['index', 'store', 'show']);
                Route::resource('image-modifier.image', Admin\ImageModifier\ImageController::class, ['only' => ['index', 'show', 'store']]);

                Route::group(['middleware' => ['component:registration']], function() {

                    Route::get('registration-token/list', 'Admin\RegistrationTokenController@list')->name('registration-token.list');
                    Route::get('registration-token/{id}/resend', 'Admin\RegistrationTokenController@resend')->name('registration-token.resend');
                    Route::resource('registration-token', Admin\RegistrationTokenController::class);
                });

                Route::group(['middleware' => ['component:calendar']], function() {

                    Route::get('calendar/list', 'Admin\CalendarController@list')->name('calendar.list');
                    Route::get('calendar/data', 'Admin\CalendarController@data')->name('calendar.data');
                    Route::resource('calendar', Admin\CalendarController::class);

                    Route::get('calendar/{id}/appointment/list', 'Admin\Calendar\AppointmentController@list')->name('calendar.appointment.list');
                    Route::resource('calendar.appointment', Admin\Calendar\AppointmentController::class);

                });

                Route::group(['middleware' => ['component:form']], function() {

                    Route::get('form/list', 'Admin\FormController@list')->name('form.list');
                    Route::get('form/data', 'Admin\FormController@data')->name('form.data');
                    Route::resource('form', Admin\FormController::class);

                    Route::get('form/{id}/field/list', 'Admin\Form\FieldController@list')->name('form.field.list');
                    Route::any('form/{id}/field/sort', 'Admin\Form\FieldController@sort')->name('form.field.sort');
                    Route::resource('form.field', Admin\Form\FieldController::class);

                    Route::resource('form.blacklist', Admin\Form\BlacklistController::class)->only(['create']);

                    Route::get('form/{id}/response/list', 'Admin\Form\ResponseController@list')->name('form.response.list');
                    Route::get('form/{id}/response/data', 'Admin\Form\ResponseController@data')->name('form.response.data');

                    Route::get('form/{form_id}/response/{response_id}/release', 'Admin\Form\ResponseController@release')->name('form.response.release');
                    Route::get('form/{form_id}/response/{response_id}/resend', 'Admin\Form\ResponseController@resend')->name('form.response.resend');

                    Route::resource('form.response', Admin\Form\ResponseController::class)->only(['index', 'show', 'destroy']);

                    Route::resource('response', Admin\ResponseController::class)->only(['index']);

                });

                Route::group(['middleware' => ['component:product']], function() {

                    Route::get('product/list', 'Admin\ProductController@list')->name('product.list');
                    Route::get('product/data', 'Admin\ProductController@data')->name('product.data');
                    Route::get('product/select', 'Admin\ProductController@select')->name('product.select');

                    Route::get('product-option-type/list', 'Admin\ProductOptionTypeController@list')->name('product-option-type.list');
                    Route::get('product-attribute-type/list', 'Admin\ProductAttributeTypeController@list')->name('product-attribute-type.list');

                    Route::resource('product', Admin\ProductController::class);
                    Route::resource('product-option-type', Admin\ProductOptionTypeController::class);
                    Route::resource('product-option-type-value', Admin\ProductOptionTypeValueController::class, ['only' => ['create']]);
                    Route::resource('product-attribute-type', Admin\ProductAttributeTypeController::class);
                    Route::resource('product.attribute', Admin\Product\AttributeController::class, ['only' => ['index', 'create', 'edit']]);
                    Route::resource('product.option', Admin\Product\OptionController::class, ['only' => ['index', 'create', 'edit']]);
                    Route::resource('product.option.image', Admin\Product\Option\ImageController::class, ['only' => ['index', 'show', 'store']]);

                    Route::get('product/{id}/image/media', 'Admin\Product\ImageController@media')->name('product.image.media');
                    Route::post('product/{id}/image/media', 'Admin\Product\ImageController@storeMedia')->name('product.image.media');
                    Route::resource('product.image', Admin\Product\ImageController::class, ['only' => ['index', 'store']]);
                    Route::resource('product.file', Admin\Product\FileController::class, ['only' => ['index', 'store']]);
                });

                Route::group(['middleware' => ['component:purchase']], function() {

                    Route::resource('purchase-url', Admin\PurchaseUrlController::class, ['only' => ['index', 'create', 'edit']]);

                });

                Route::group(['middleware' => ['component:commerce']], function() {

                    Route::get('vat-rate/list', 'Admin\VatRateController@list')->name('vat-rate.list');
                    Route::get('vat-rate/data', 'Admin\VatRateController@data')->name('vat-rate.data');
                    Route::resource('vat-rate', Admin\VatRateController::class);

                    Route::get('currency/list', 'Admin\CurrencyController@list')->name('currency.list');
                    Route::get('currency/data', 'Admin\CurrencyController@data')->name('currency.data');
                    Route::resource('currency', Admin\CurrencyController::class);

                    Route::get('order/{id}/ship', 'Admin\OrderController@ship')->name('order.ship');
                    Route::get('order/{id}/charge', 'Admin\OrderController@charge')->name('order.charge');
                    Route::get('order/{id}/cancel', 'Admin\OrderController@cancel')->name('order.cancel');
                    Route::get('order/list', 'Admin\OrderController@list')->name('order.list');
                    Route::get('order/data', 'Admin\OrderController@data')->name('order.data');
                    Route::get('order/{id}/payment/{payment_id}/refund', 'Admin\OrderController@cancel')->name('order.payment.refund');
                    Route::resource('order', Admin\OrderController::class)->only(['index', 'show', 'edit', 'update', 'destroy']);
                    Route::resource('order.payment', Admin\OrderController::class)->only(['index', 'show']);

                    Route::get('payment/{id}/charge', 'Admin\PaymentController@charge')->name('payment.charge');
                    Route::get('payment/{id}/refund', 'Admin\PaymentController@charge')->name('payment.refund');
                    Route::get('payment/list', 'Admin\PaymentController@list')->name('payment.list');
                    Route::get('payment/data', 'Admin\PaymentController@data')->name('payment.data');
                    Route::resource('payment', Admin\PaymentController::class);

                });

                Route::group(['middleware' => ['component:help']], function() {

                    Route::get('help/{id}/close', 'Admin\HelpController@close')->name('help.close');
                    Route::get('help/{id}/reopen', 'Admin\HelpController@reopen')->name('help.reopen');
                    Route::get('help/{id}/download', 'Admin\HelpController@download')->name('help.download');
                    Route::resource('help', Admin\HelpController::class)->only(['index', 'show', 'destroy']);
                    Route::get('help/{help_id}/comment/{comment_id}/download', 'Admin\Help\CommentController@download')->name('help.comment.download');
                    Route::resource('help.comment', Admin\Help\CommentController::class);
                });

                Route::group(['middleware' => ['component:log']], function() {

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
                Route::get('version/commit', 'Admin\VersionController@commit')->name('version.commit');

                Route::get('version/do-release', 'Admin\VersionController@doRelease')->name('version.do-release');
                Route::post('version/release', 'Admin\VersionController@doRelease')->name('version.do-release');
                Route::post('version/commit', 'Admin\VersionController@doCommit')->name('version.do-commit');

            });

        });
    });
});

Auth::routes();