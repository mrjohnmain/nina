<?php

\DB::enableQueryLog();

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

Route::group(['middleware' => ['web', 'auth']], function() {

    foreach (config('tenancy.central_domains') as $domain) {

        Route::domain($domain)->group(function () {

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
                });

                Route::group(['middleware' => ['admin']], function() {

                    Route::get('user/list', 'Admin\UserController@list')->name('user.list');
                    Route::get('user/data', 'Admin\UserController@data')->name('user.data');
                    Route::resource('user', Admin\UserController::class);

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
    }
});