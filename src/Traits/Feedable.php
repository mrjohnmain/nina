<?php

namespace MrJohnMain\Nina\Traits;

use Spatie\Feed\FeedItem;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Feedable {

    /*
     * Get full URL
     * @return string|false
     */
    public function getUrlAttribute() {
        return route($this->type . '.show', [$this->id]);
    }

    /*
     * Convert to feed item
     * @return string
     */
    public function toFeedItem(): FeedItem
    {
        return FeedItem::create()
                    ->id($this->id)
                    ->title($this->name)
                    ->summary($this->abstract ?: $this->content)
                    ->updated($this->published_at ?: $this->updated_at)
                    ->link($this->category_url ?: $this->url)
                    ->authorName($this->user?->name ?? config('app.name'));
    }

    /*
     * Get feed items
     * @return \Collection
     */
    public static function feedItems() {
        return self::live()->with('user')->orderByDesc('published_at')->limit(config('nina.feed.items', 50))->get();
    }
}
