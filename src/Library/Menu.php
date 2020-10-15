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

        if(\MrJohnMain\Nina\Library\Component::use('registration'))
            $menus[] = ['name' => 'Users', 'url' => route('admin.registration-token.index'), 'icon' => 'fa-users', 'count' => \MrJohnMain\Nina\Models\RegistrationToken::available()->count()];

        if(\MrJohnMain\Nina\Library\Component::use('form'))
            $menus[] = ['name' => 'Forms', 'url' => route('admin.form.index'), 'icon' => 'fa-edit', 'count' => \MrJohnMain\Nina\Models\Form::count()];

        if(\MrJohnMain\Nina\Library\Component::use('page'))
            $menus[] = ['name' => 'Pages', 'url' => route('admin.page.index'), 'icon' => 'fa-folder', 'count' => \MrJohnMain\Nina\Models\Page::count()];

        if(\MrJohnMain\Nina\Library\Component::use('post'))
            $menus[] = ['name' => 'Posts', 'url' => route('admin.post.index'), 'icon' => 'fa-file', 'count' => \MrJohnMain\Nina\Models\Post::count()];

        if(\MrJohnMain\Nina\Library\Component::use('article'))
            $menus[] = ['name' => 'Articles', 'url' => route('admin.article.index'), 'icon' => 'fa-scroll', 'count' => \MrJohnMain\Nina\Models\Article::count()];

        if(\MrJohnMain\Nina\Library\Component::use('text'))
            $menus[] = ['name' => 'Text', 'url' => route('admin.text.index'), 'icon' => 'fa-pen', 'count' => \MrJohnMain\Nina\Models\Text::count()];

        if(\MrJohnMain\Nina\Library\Component::useCategories())
            $menus[] = ['name' => 'Categories', 'url' => route('admin.category.index'), 'icon' => 'fa-tags', 'count' => \MrJohnMain\Nina\Models\Category::count()];

        if(\MrJohnMain\Nina\Library\Component::use('faq'))
            $menus[] = ['name' => 'FAQs', 'url' => route('admin.faq.index'), 'icon' => 'fa-question', 'count' => \MrJohnMain\Nina\Models\Faq::count()];

        if(\MrJohnMain\Nina\Library\Component::use('link'))
            $menus[] = ['name' => 'Links', 'url' => route('admin.link.index'), 'icon' => 'fa-link', 'count' => \MrJohnMain\Nina\Models\Link::count()];

        if(\Auth::user()->isAdmin()) {

            if(\MrJohnMain\Nina\Library\Component::use('product'))
                $menus[] = ['name' => 'Products', 'url' => route('admin.product.index'), 'icon' => 'fa-shopping-bag', 'count' => \MrJohnMain\Nina\Models\Product::count()];

            if(\MrJohnMain\Nina\Library\Component::use('commerce')) {
                $menus[] = ['name' => 'Orders', 'url' => route('admin.order.index'), 'icon' => 'fa-shopping-cart', 'count' => \MrJohnMain\Nina\Models\Order::count()];

                $menus[] = ['name' => 'Payments', 'url' => route('admin.payment.index'), 'icon' => 'fa-money-bill', 'count' => \MrJohnMain\Nina\Models\Payment::count()];

                $menus[] = ['name' => 'Help Tickets', 'url' => route('admin.help.index'), 'icon' => 'fa-comments', 'count' => \MrJohnMain\Nina\Models\Help::open()->count()];
            }

        }

        return $menus;
    }
}

