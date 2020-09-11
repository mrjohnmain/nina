<?php

Route::group(['middleware' => ['web']], function () {

    Route::get('/url/{code}', ['as' => 'url.show', 'uses' => '\MrJohnMain\Nina\Http\Controllers\UrlController@show']);

});