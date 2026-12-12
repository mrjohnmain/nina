<?php

namespace MrJohnMain\Nina\Library;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Menu
{
    /*
     * Get dashboard menus
     * @return array
     */
    public static function dashboard() {

        $menus = [];

        if(\Auth::user()->isAdmin())
            $menus[] = ['name' => 'Users', 'url' => route('admin.user.index'), 'icon' => 'fa-users', 'count' => \MrJohnMain\Nina\Models\User::count()];

        if(\Auth::user()->isAdmin())
            $menus[] = ['name' => 'Short Links', 'url' => route('admin.url.index'), 'icon' => 'fa-link', 'count' => \MrJohnMain\Nina\Models\Url::count()];

        if(Component::use('registration'))
            $menus[] = ['name' => 'Registration Tokens', 'url' => route('admin.registration-token.index'), 'icon' => 'fa-users', 'count' => \MrJohnMain\Nina\Models\RegistrationToken::available()->count()];

        if(Component::use('form'))
            $menus[] = ['name' => 'Forms', 'url' => route('admin.form.index'), 'icon' => 'fa-edit', 'count' => \MrJohnMain\Nina\Models\Form::count()];

        if(Component::use('page'))
            $menus[] = ['name' => 'Pages', 'url' => route('admin.page.index'), 'icon' => 'fa-folder', 'count' => \MrJohnMain\Nina\Models\Page::count()];

        if(Component::use('post'))
            $menus[] = ['name' => 'Posts', 'url' => route('admin.post.index'), 'icon' => 'fa-file', 'count' => \MrJohnMain\Nina\Models\Post::count()];

        if(Component::use('article'))
            $menus[] = ['name' => 'Articles', 'url' => route('admin.article.index'), 'icon' => 'fa-scroll', 'count' => \MrJohnMain\Nina\Models\Article::count()];

        if(Component::use('text'))
            $menus[] = ['name' => 'Text', 'url' => route('admin.text.index'), 'icon' => 'fa-pen', 'count' => \MrJohnMain\Nina\Models\Text::count()];

        if(Component::useCategories())
            $menus[] = ['name' => 'Categories', 'url' => route('admin.category.index'), 'icon' => 'fa-tags', 'count' => \MrJohnMain\Nina\Models\Category::count()];

        if(Component::use('faq'))
            $menus[] = ['name' => 'FAQs', 'url' => route('admin.faq.index'), 'icon' => 'fa-question', 'count' => \MrJohnMain\Nina\Models\Faq::count()];

        if(Component::use('link'))
            $menus[] = ['name' => 'Links', 'url' => route('admin.link.index'), 'icon' => 'fa-link', 'count' => \MrJohnMain\Nina\Models\Link::count()];

        if(\Auth::user()->isAdmin()) {

            if(Component::use('product'))
                $menus[] = ['name' => 'Products', 'url' => route('admin.product.index'), 'icon' => 'fa-shopping-bag', 'count' => \MrJohnMain\Nina\Models\Product::count()];

            if(Component::use('commerce')) {
                $menus[] = ['name' => 'Orders to Send', 'url' => route('admin.commerce.index'), 'icon' => 'fa-chart-column', 'count' => \MrJohnMain\Nina\Models\Order::new()->count()];

                $menus[] = ['name' => 'Orders', 'url' => route('admin.order.index'), 'icon' => 'fa-shopping-cart', 'count' => \MrJohnMain\Nina\Models\Order::count()];

                $menus[] = ['name' => 'Payments', 'url' => route('admin.payment.index'), 'icon' => 'fa-money-bill', 'count' => \MrJohnMain\Nina\Models\Payment::count()];

            }

            if(Component::use('help')) {
                $menus[] = ['name' => 'Help Tickets', 'url' => route('admin.help.index'), 'icon' => 'fa-comments', 'count' => \MrJohnMain\Nina\Models\Help::open()->count()];
            }

        }

        return $menus;
    }
}

