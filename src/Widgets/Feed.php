<?php

namespace MrJohnMain\Nina\Widgets;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use MrJohnMain\Nina\Library\Component;
use MrJohnMain\Nina\Models\Base;
use MrJohnMain\Nina\Interfaces\Widget;

/**
 * The latest posts, articles or products the visitor can see, optionally from one category:
 * Widget::feed('post') or Widget::feed('post:news')
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Feed implements Widget {

    public const TYPES = [
        'post' => \MrJohnMain\Nina\Models\Post::class,
        'article' => \MrJohnMain\Nina\Models\Article::class,
        'product' => \MrJohnMain\Nina\Models\Product::class,
    ];

    protected $type;
    protected $category;

    public function __construct(?Base $model = null) {
    }

    /**
     * Nothing is sent to the server
     * @return false
     */
    public function process(Request $request) {
        return false;
    }

    /**
     * The latest the visitor can see, as their listings show them
     * @return \Illuminate\Support\Collection
     */
    public function records() {
        return self::TYPES[$this->type]::visible()
                    ->when($this->category, fn($query) => $query->whereHas('categories', fn($categories) => $categories->where('reference', $this->category)))
                    ->orderByDesc('published_at')
                    ->orderByDesc('id')
                    ->limit(config('nina.widgets.feed-items', 5))
                    ->get();
    }

    public function render() {
        return view('nina::widget.feed')
                    ->with('type', $this->type)
                    ->with('records', $this->records())
                    ->render();
    }

    /**
     * @param string $reference A type, and optionally a colon and a category's reference
     * @return Widget|false
     */
    public static function load($reference) {
        [$type, $category] = array_pad(explode(':', (string) $reference, 2), 2, null);

        if(!isset(self::TYPES[$type]) || !Component::enabled($type)) {
            Log::warning('Feed widget type not found or not enabled', ['feed' => $reference]);

            return false;
        }

        $feed = new self();
        $feed->type = $type;
        $feed->category = $category ?: null;

        return $feed;
    }
}
