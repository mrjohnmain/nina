<?php namespace MrJohnMain\Nina\Providers;

use MrJohnMain\Nina\Extensions\FormBuilder;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class HtmlServiceProvider extends \Spatie\Html\HtmlServiceProvider {

    /**
     * Register the form builder instance.
     *
     * @return void
     */
    protected function registerFormBuilder()
    {
        $this->app->singleton('form', function ($app) {
            $form = new FormBuilder($app['html'], $app['url'], $app['view'], $app['session.store']->token(), $app['request']);

            return $form->setSessionStore($app['session.store']);
        });
    }
}