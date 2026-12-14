<?php

namespace MrJohnMain\Nina\Library;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Narrowing listings by fields from nina.json marked "filter": true, chosen through filter[key][] in the address.
 * Each listing remembers what was chosen for it, until it is filtered again
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Filters
{
    protected const SESSION = 'nina.filters';

    protected const CLASSES = ['product' => \MrJohnMain\Nina\Models\Product::class, 'post' => \MrJohnMain\Nina\Models\Post::class, 'article' => \MrJohnMain\Nina\Models\Article::class];

    /**
     * The fields a kind of record can be filtered by
     * @param string $type Such as product
     * @return Collection Definitions by key
     */
    public static function definitions($type) {
        return Parameter::definitions($type)->filter(fn($parameter) => !empty($parameter->filter));
    }

    /**
     * Which listing is being looked at, so that each remembers its own filters: a category's reference, or all
     * @return string
     */
    public static function scope() {
        $references = request()->route()?->parameter('references');

        return $references ? last(explode('/', trim($references, '/'))) : 'all';
    }

    /**
     * What has been chosen for a listing. Filtering, which sends filtered, replaces what it remembers, and an address
     * that says what to filter by uses it without remembering it
     * @param string $type Such as product
     * @param string [$scope=null] Which listing, otherwise the one being looked at
     * @return array For each key, its chosen values
     */
    public static function chosen($type, $scope = null) {
        $scope ??= self::scope();
        $remembered = self::SESSION . '.' . $type . '.' . $scope;

        if(request()->has('filter') || request()->has('filtered')) {
            $chosen = self::clean($type, request()->input('filter'));

            if(request()->has('filtered') && request()->hasSession()) {
                request()->session()->put($remembered, $chosen);
            }

            return $chosen;
        }

        return request()->hasSession() ? self::clean($type, request()->session()->get($remembered)) : [];
    }

    /**
     * Only fields that are filters, and values that could be
     * @param string $type Such as product
     * @param mixed $filters As sent
     * @return array
     */
    protected static function clean($type, $filters) {
        if(!is_array($filters)) {
            return [];
        }

        return collect($filters)
            ->only(self::definitions($type)->keys())
            ->map(fn($values) => collect((array) $values)
                ->filter(fn($value) => is_scalar($value) && $value !== '' && strlen((string) $value) <= 255)
                ->map(fn($value) => (string) $value)
                ->unique()
                ->values()
                ->all())
            ->filter()
            ->all();
    }

    /**
     * Narrow a query of records to those with one of the values chosen for each field
     * @param \Illuminate\Database\Eloquent\Builder $query Records
     * @param string $type Such as product
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public static function apply($query, $type) {
        $model = $query->getModel();

        foreach(self::chosen($type) as $key => $values) {
            $query->whereIn($model->getTable() . '.id', fn($records) => $records->select('parent_id')
                ->from('parameters')
                ->where('parent_type', $model->getMorphClass())
                ->where('key', $key)
                ->whereIn('value', $values));
        }

        return $query;
    }

    /**
     * What each field can be set to in a listing of every visible record of a type, or those in a category
     * @param string $type product, post or article
     * @param \MrJohnMain\Nina\Models\Category [$category=null] Category
     * @return Collection As options() gives
     */
    public static function forListing($type, $category = null) {
        if(!isset(self::CLASSES[$type])) {
            return collect();
        }

        return self::options($category ? $category->recordsHierarchy($type, 'visible') : self::CLASSES[$type]::visible(), $type);
    }

    /**
     * What each field can be set to, from the values the records have. A field is only offered if its records differ,
     * or something has been chosen for it, so that it can be changed back
     * @param \Illuminate\Database\Eloquent\Builder $query Records before they are filtered, such as those in a category
     * @param string $type Such as product
     * @return Collection For each key, its definition with options as value => name, and chosen as a list of values
     */
    public static function options($query, $type) {
        $model = $query->getModel();
        $records = (clone $query)->reorder()->select($model->getTable() . '.id');
        $chosen = self::chosen($type);

        return self::definitions($type)->map(function($parameter, $key) use ($model, $records, $chosen) {
            $values = DB::table('parameters')
                ->where('parent_type', $model->getMorphClass())
                ->where('key', $key)
                ->whereIn('parent_id', $records->toBase())
                ->whereNotNull('value')
                ->where('value', '!=', '')
                ->distinct()
                ->pluck('value');

            $names = self::names($parameter, $model);

            // In the order the field gives its options, otherwise numbers by size and words alphabetically
            $parameter->options = $names
                ? collect($names)->only($values)->all()
                : $values->sort(SORT_NATURAL)->mapWithKeys(fn($value) => [$value => $value])->all();
            $parameter->chosen = $chosen[$key] ?? [];

            return $parameter;
        })->filter(fn($parameter) => count($parameter->options) > 1 || $parameter->chosen);
    }

    /**
     * The filters remembered for the listings a record is in, for saying so on its own page
     * @param \MrJohnMain\Nina\Models\Base $record Such as a product
     * @return Collection Each with the listing's name and url, what was chosen as names by field, and whether the record matches
     */
    public static function remembered($record) {
        $type = $record->type;

        if(!request()->hasSession() || !isset(self::CLASSES[$type])) {
            return collect();
        }

        $listings = $record->categories->mapWithKeys(fn($category) => [$category->reference => [
            'name' => $category->name,
            'url' => route($type . '.category.index', $category->reference),
        ]])->put('all', ['name' => config('nina.sections.' . $type, ucfirst(\Str::plural($type))), 'url' => route($type . '.index')]);

        $definitions = self::definitions($type);

        return $listings->map(function($listing, $scope) use ($type, $definitions, $record) {
            $chosen = self::clean($type, request()->session()->get(self::SESSION . '.' . $type . '.' . $scope));

            $listing['matches'] = collect($chosen)->every(fn($values, $key) => in_array((string) $record->getParameterValue($key), $values, true));
            $listing['chosen'] = collect($chosen)->mapWithKeys(function($values, $key) use ($definitions, $record) {
                $names = self::names($definitions[$key], $record);

                return [$definitions[$key]->name => collect($values)->map(fn($value) => $names[$value] ?? $value)->all()];
            })->all();

            return $listing;
        })->filter(fn($listing) => $listing['chosen']);
    }

    /**
     * What a field calls each of its values
     * @param \stdClass $parameter Definition
     * @param \MrJohnMain\Nina\Models\Base $model A record of the type, for options that depend on one
     * @return array Name by value
     */
    protected static function names($parameter, $model) {
        return !empty($parameter->input_source) ? (array) call_user_func($parameter->input_source, $model) : (array) $parameter->options;
    }
}
