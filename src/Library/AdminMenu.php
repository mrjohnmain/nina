<?php

namespace MrJohnMain\Nina\Library;

/**
 * The admin area's navigation: areas, such as Shop, each with its pages.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class AdminMenu
{
    protected const AREA_ICONS = ['Home' => 'house', 'Shop' => 'store', 'Content' => 'file-lines', 'People' => 'users', 'Site' => 'gear'];

    protected const DEFAULT_AREA_ICON = 'puzzle-piece';

    /**
     * What someone can use, with the page they are on marked
     * @param \MrJohnMain\Nina\Models\User $user User
     * @return \Illuminate\Support\Collection Areas by name, each with a url, icon, count, active and its pages
     */
    public static function areas($user) {
        $areas = collect(self::pages($user))->map(fn($pages) => collect($pages)->filter()->values());

        // A site's pages join an area of NINA's, or make one of their own
        foreach(AdminPages::menu($user) as $section => $pages) {
            $name = $areas->keys()->first(fn($name) => strcasecmp($name, $section) === 0, $section);

            $areas[$name] = $areas->get($name, collect())->concat($pages->values());
        }

        $current = $areas->search(fn($pages) => $pages->contains('active', true)) ?: 'Home';

        return $areas->filter->isNotEmpty()->map(fn($pages, $name) => [
            'url' => $pages->first()['url'],
            'vue' => $pages->first()['vue'],
            'icon' => self::AREA_ICONS[$name] ?? $pages->pluck('icon')->filter()->first() ?? self::DEFAULT_AREA_ICON,
            'count' => $pages->sum('count'),
            'active' => $name === $current,
            'pages' => $pages,
        ]);
    }

    /**
     * NINA's own pages. Those for a component that is off are null, so that nothing asks for routes it may not have
     * @param \MrJohnMain\Nina\Models\User $user User
     * @return array Pages by area
     */
    protected static function pages($user) {
        $uses = fn($component) => (bool) Component::enabled($component);
        $admin = $user->isAdmin();
        $section = fn($component, $name) => config('nina.sections.' . $component, $name);
        $when = fn($allowed, $name, $route, $count = null) => $allowed ? self::page($name, $route, $count) : null;

        $shop = $admin && $uses('commerce');
        $products = $admin && $uses('product');

        return [
            'Home' => [self::page('Dashboard', 'admin.index')],
            'Shop' => [
                $when($shop, $section('commerce', 'Sales'), 'admin.commerce.index'),
                $when($shop, 'Orders', 'admin.order.index', fn() => \MrJohnMain\Nina\Models\Order::new()->count()),
                $when($shop, 'Payments', 'admin.payment.index'),
                $when($products, $section('product', 'Products'), 'admin.product.index'),
                $when($products, 'Option Types', 'admin.product-option-type.index'),
                $when($products, 'Attribute Types', 'admin.product-attribute-type.index'),
                $when($shop, $section('voucher', 'Vouchers'), 'admin.voucher.index'),
                $when($shop, $section('shop', 'Shops'), 'admin.shop.index'),
                $when($shop, 'Currencies', 'admin.currency.index'),
                $when($shop, 'VAT Rates', 'admin.vat-rate.index'),
            ],
            'Content' => [
                $when($uses('page'), $section('page', 'Pages'), 'admin.page.index'),
                $when($uses('post'), $section('post', 'Posts'), 'admin.post.index'),
                $when($uses('article'), $section('article', 'Articles'), 'admin.article.index'),
                $when($uses('faq'), $section('faq', 'FAQs'), 'admin.faq.index'),
                $when($uses('gallery'), $section('gallery', 'Galleries'), 'admin.gallery.index'),
                $when($uses('media'), $section('media', 'Media'), 'admin.media.index'),
                $when($uses('link'), $section('link', 'Links'), 'admin.link.index'),
                $when($uses('category'), $section('category', 'Categories'), 'admin.category.index'),
                $when($uses('text'), 'Site Text', 'admin.text.index'),
                $when($admin && $uses('calendar'), $section('calendar', 'Calendars'), 'admin.calendar.index'),
                $when($admin && $uses('form'), $section('form', 'Forms'), 'admin.form.index'),
                $when($admin && $uses('poll'), $section('poll', 'Polls'), 'admin.poll.index'),
            ],
            'People' => [
                $when($admin, 'Users', 'admin.user.index'),
                $when($admin && $uses('registration'), 'Invitations', 'admin.registration-token.index'),
                $when($admin && $uses('help'), 'Help', 'admin.help.index', fn() => \MrJohnMain\Nina\Models\Help::open()->count()),
                $when($admin && $uses('form'), 'Form Responses', 'admin.response.index'),
                $when($admin && $uses('newsletter'), $section('newsletter', 'Newsletter'), 'admin.newsletter-subscriber.index'),
            ],
            'Site' => [
                $when($admin, 'Short Links', 'admin.url.index'),
                $when($admin, 'Image Modifier', 'admin.image-modifier.index'),
                $when($user->isSuper(), 'Information', 'admin.information.index'),
                $when($user->isSuper(), 'Settings', 'admin.setting.index'),
                $when($admin && $uses('visits'), 'Visits', 'admin.visit.index'),
                $when($admin && config('nina.widgets.log-usage', true), 'Widget Usage', 'admin.widget-usage.index'),
                $when($admin && $uses('log'), 'Logs', 'admin.log.access'),
                $when($user->isMega(), 'Updates', 'admin.version.release'),
            ],
        ];
    }

    /**
     * One page, which is active for anything under it, such as one of its records
     */
    protected static function page($name, $route, $count = null) {
        $under = $route === 'admin.index' ? $route : substr($route, 0, strrpos($route, '.')) . '.*';

        return ['name' => $name, 'url' => route($route), 'count' => $count ? $count() : 0, 'active' => request()->routeIs($under), 'vue' => AdminShell::isVue($route)];
    }
}
