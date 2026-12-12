<?php

namespace MrJohnMain\Nina\Models;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use MrJohnMain\Nina\Observers\CategoryObserver;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([CategoryObserver::class])]
class Category extends Base
{
    protected const RECORD_TYPES = ['product' => Product::class, 'post' => Post::class, 'article' => Article::class];

    use \MrJohnMain\Nina\Traits\Parameterable;
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Editable;
    use \MrJohnMain\Nina\Traits\Orderable;
    use \MrJohnMain\Nina\Traits\Sequenced;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    public $nested;

    /**
     * Scope a query to only include root records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Scope a query to only include product records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeProduct($query)
    {
        return $query->where('product', true);
    }

    /**
     * Scope a query to only include article records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeArticle($query)
    {
        return $query->where('article', true);
    }

    /**
     * Scope a query to only include post records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePost($query)
    {
        return $query->where('post', true);
    }

    /*
     * User relationship
     */
    public function users() {
        return $this->belongsToMany(User::class, 'user_categories');
    }

    /*
     * Registration token relationship
     */
    public function registrationTokens() {
        return $this->belongsToMany(RegistrationToken::class, 'registration_token_categories');
    }

    /**
     * Product relationship
     */
    public function products() {
        return $this->belongsToMany(\MrJohnMain\Nina\Models\Product::class, 'product_categories');
    }









    /**
     * Post relationship
     */
    public function posts() {
        return $this->belongsToMany(\MrJohnMain\Nina\Models\Post::class, 'post_categories');
    }









    /**
     * Article relationship
     */
    public function articles() {
        return $this->belongsToMany(\MrJohnMain\Nina\Models\Article::class, 'article_categories');
    }













    /**
     * Parent relationship
     */
    public function parent() {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /**
     * Child relationship
     */
    public function children() {
        return $this->hasMany(Category::class, 'parent_id');
    }

    /**
     * Product child relationship
     */
    public function productChildren() {
        return $this->children()->product()->active();
    }

    /**
     * Article child relationship
     */
    public function articleChildren() {
        return $this->children()->article()->active();
    }

    /**
     * Post child relationship
     */
    public function postChildren() {
        return $this->children()->post()->active();
    }

    /**
     * Get all the categories in the hierarchy above this site
     * @return \Collection
     */
    public function getParentsAttribute() {
        $hierarchy = collect([]);
        $seen = [$this->id];
        $parent = $this->parent;

        // A cycle in the data must not hang the page
        while($parent && !in_array($parent->id, $seen)) {
            $seen[] = $parent->id;
            $hierarchy->prepend($parent);
            $parent = $parent->parent;
        }

        return $hierarchy;
    }

    /**
     * Check if has registered parents
     * @return boolean
     */
    public function getHasRegisteredParentAttribute() {
        foreach($this->parents as $parent) {
            if($parent->registered)
                return true;
        }

        return false;
    }

    /**
     * Get all the categories in the hierarchy below this site
     * @return \Collection
     */
    public function getDescendantsAttribute() {
        return self::whereIn('id', array_diff($this->subtreeIds(), [$this->id]))->get()->keyBy('id');
    }

    /**
     * This category and everything below it
     * @return array
     */
    public function subtreeIds() {
        return self::subtreeOf($this->id, self::query()->pluck('parent_id', 'id')->all());
    }

    /**
     * A category and everything below it, from a map of each category's parent
     * @param integer $id Category ID
     * @param array $parents Parent IDs by category ID
     * @return array
     */
    protected static function subtreeOf($id, array $parents) {
        $ids = [$id];

        for($index = 0; $index < count($ids); $index++) {
            foreach($parents as $child => $parent) {
                if($parent == $ids[$index] && !in_array($child, $ids)) {
                    $ids[] = $child;
                }
            }
        }

        return $ids;
    }

    /**
     * Get the category path
     * @return \Collection
     */
    public function getPathAttribute() {
        return $this->parents->push($this)->pluck('reference')->implode('/');
    }




    /**
     * Check if type
     * @return boolean
     */
    public function isType($type) {
        return (bool) $this->getAttribute(\Str::singular($type));
    }

    /**
     * Check if we can view
     * @return boolean
     */
    public function getIsVisibleAttribute() {
        if(!$this->registered)
            return true;

        if(\Auth::check()) {
            return (\Auth::user()->isAdmin() || \Auth::user()->all_categories || \Auth::user()->hasCategory($this));
        }

        return false;
    }

    /**
     * Check for collateral
     * @param string [$type=null] Category type
     * @return boolean
     */
    public function hasCollateral($type) {

        switch($type) {
            case 'product':
                return $this->product_count > 0;
            case 'post':
                return $this->post_count > 0;
            case 'article':
                return $this->article_count > 0;
        }

        return false;
    }

    /**
     * Get all the categories in the hierarchy below this site
     * @param string [$type=null] Category type
     * @return \Collection
     */
    public function hierarchicalDescendantsForType($type = null, $visible_only = false) {
        if($type && in_array($type, ['product', 'post', 'article']))
            $children = $this->children()->sequenced()->where($type, true)->get();
        else
            $children = $this->children()->sequenced()->get();

        return $children->map(function($child) use ($type, $visible_only) {
            if($visible_only) {
                if(!$child->is_visible)
                    return false;

                if(!$child->hasCollateral($type))
                    return false;
            }

            $child->nested = $child->hierarchicalDescendantsForType($type, $visible_only);
            return $child;
        })->filter();
    }

    /**
     * Get all the categories in the hierarchy below this site
     * @param string [$type=null] Category type
     * @return \Collection
     */
    public function visibleHierarchicalDescendantsForType($type = null) {
        return $this->hierarchicalDescendantsForType($type, true);
    }

    /**
     * Records of a type directly in this category
     * @param string $type product, post or article
     * @param string|null [$scope=null] Scope to apply, such as visible or live
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function records($type, $scope = null) {
        $query = $this->{\Str::plural($type)}();

        return $scope ? $query->{$scope}() : $query;
    }

    /**
     * Records of a type in this category or anything below it
     * @param string $type product, post or article
     * @param string|null [$scope=null] Scope to apply, such as visible or live
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function recordsHierarchy($type, $scope = null) {
        $class = self::RECORD_TYPES[$type];
        $query = $scope ? $class::{$scope}() : $class::query();

        return $query->whereIn((new $class())->getTable() . '.id', function($records) use ($type) {
            $records->select($type . '_id')->from($type . '_categories')->whereIn('category_id', $this->subtreeIds());
        });
    }

    /**
     * The record types this site has, as each one's tables only exist if it uses it
     * @return array
     */
    protected static function recordTypes() {
        return once(fn() => array_filter(self::RECORD_TYPES, fn($class) => \Schema::hasTable((new $class())->getTable())));
    }

    /**
     * Recalculate everything derived from the tree holding this category
     * @return void
     */
    public function cache() {
        $categories = self::query()->get()->keyBy('id');
        $parents = $categories->map->parent_id->all();
        $registered = self::effectivelyRegistered($categories, $parents);

        self::refreshRecordFlags($categories, $registered);

        $root = $this->id;

        for($seen = []; isset($parents[$root]) && !in_array($parents[$root], $seen); $root = $parents[$root]) {
            $seen[] = $root;
        }

        foreach(self::subtreeOf($root, $parents) as $id) {
            if($category = $categories->get($id)) {
                $category->storeCachedValues(self::subtreeOf($id, $parents), $categories, $parents, in_array($id, $registered));
            }
        }
    }

    /**
     * Refresh the flag that hides records from guests, for every record of every type
     * @return void
     */
    public static function refreshRegisteredFlags() {
        $categories = self::query()->get()->keyBy('id');

        self::refreshRecordFlags($categories, self::effectivelyRegistered($categories, $categories->map->parent_id->all()));
    }

    /**
     * Categories that are registered, or sit below one that is
     * @param \Illuminate\Support\Collection $categories Categories by ID
     * @param array $parents Parent IDs by category ID
     * @return array
     */
    protected static function effectivelyRegistered($categories, array $parents) {
        $registered = [];

        foreach($categories->where('registered', true) as $category) {
            $registered = array_merge($registered, self::subtreeOf($category->id, $parents));
        }

        return array_values(array_unique($registered));
    }

    /**
     * Hide records in any active registered category, in bulk and without firing events.
     * Inactive categories do not count, as they are not shown as a record's category.
     * @param \Illuminate\Support\Collection $categories Categories by ID
     * @param array $registered Registered category IDs
     * @return void
     */
    protected static function refreshRecordFlags($categories, array $registered) {
        $hiding = array_values(array_intersect($registered, $categories->where('active', true)->keys()->all()));

        foreach(self::recordTypes() as $type => $class) {
            $table = (new $class())->getTable();
            $hidden = \DB::table($type . '_categories')->select($type . '_id')->whereIn('category_id', $hiding);

            \DB::table($table)->whereIn('id', $hidden)->where('registered_only', false)->update(['registered_only' => true]);
            \DB::table($table)->whereNotIn('id', $hidden)->where('registered_only', true)->where('registered', false)->update(['registered_only' => false]);
        }
    }

    /**
     * @param array $subtree This category and everything below it
     * @param \Illuminate\Support\Collection $categories Categories by ID
     * @param array $parents Parent IDs by category ID
     * @param boolean $registered Registered, itself or through a parent
     * @return void
     */
    protected function storeCachedValues(array $subtree, $categories, array $parents, $registered) {
        $names = [$this->name];
        $seen = [$this->id];

        for($id = $parents[$this->id] ?? null; $id && $categories->has($id) && !in_array($id, $seen); $id = $parents[$id] ?? null) {
            $seen[] = $id;
            array_unshift($names, $categories[$id]->name);
        }

        $this->hierarchical_name = implode(' | ', $names);

        foreach(self::recordTypes() as $type => $class) {
            $table = (new $class())->getTable();
            $live = "$table.active = 1 AND ($table.published_at IS NULL OR $table.published_at <= ?)";
            $now = now()->toDateTimeString();

            $counts = $class::query()
                ->whereIn("$table.id", function($records) use ($type, $subtree) {
                    $records->select($type . '_id')->from($type . '_categories')->whereIn('category_id', $subtree);
                })
                ->selectRaw("COUNT(*) AS total, COALESCE(SUM(CASE WHEN $live THEN 1 ELSE 0 END), 0) AS live, COALESCE(SUM(CASE WHEN $live AND $table.registered_only = 0 THEN 1 ELSE 0 END), 0) AS public", [$now, $now])
                ->toBase()
                ->first();

            $this->{$type . '_count'} = (int) $counts->total;
            $this->{'registered_live_' . $type . '_count'} = (int) $counts->live;
            $this->{'unregistered_live_' . $type . '_count'} = $registered ? 0 : (int) $counts->public;
        }

        if($this->isDirty()) {
            $this->saveQuietly();
        }
    }
}
