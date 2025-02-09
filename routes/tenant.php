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

        Route::post('widget/{reference}/{id}', 'WidgetController@store')->name('widget.store');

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
    });
});

Auth::routes();