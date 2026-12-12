<?php

namespace MrJohnMain\Nina\Library;

use Illuminate\Validation\Rule;

/**
 * The fields a site adds to records, from parameters in its nina.json.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Parameter
{
    /** What each kind of field accepts */
    protected const TYPES = [
        'text' => ['string', 'max:255'],
        'textarea' => ['string', 'max:5000'],
        'number' => ['numeric'],
        'email' => ['email', 'max:255'],
        'url' => ['url', 'max:255'],
        'date' => ['date'],
        'select' => [],
        'checkbox' => ['boolean'],
        'boolean' => ['boolean'],
    ];

    /** Records with a form for them */
    public const RECORDS = ['article', 'calendar', 'category', 'faq', 'gallery', 'link', 'order', 'page', 'post', 'product', 'shop', 'user', 'voucher'];

    /*
     * Load the config file
     * @return \stdClass
     */
    public static function load()
    {
        return SiteFile::data();
    }

    /**
     * The fields a kind of record has
     * @param string $type Such as product
     * @return \Illuminate\Support\Collection Definitions by key, for the caller to change as it likes
     */
    public static function definitions($type) {
        return collect(SiteFile::section('parameters.' . $type))->map(function($parameter, $key) {
            $parameter = clone $parameter;
            $parameter->name = $parameter->name ?? $key;
            $parameter->type = isset($parameter->type, self::TYPES[$parameter->type]) ? $parameter->type : 'text';
            $parameter->required = !empty($parameter->required);
            $parameter->options = (array) ($parameter->options ?? []);

            return $parameter;
        });
    }

    /**
     * The fields a record has, with its values
     * @param \MrJohnMain\Nina\Models\Base $parent Record
     * @return \Illuminate\Support\Collection
     */
    public static function forParent($parent) {
        $values = $parent->exists ? $parent->parameters()->pluck('value', 'key') : collect();

        return self::definitions($parent->type)->map(function($parameter, $key) use ($parent, $values) {
            if(!empty($parameter->input_source)) {
                $parameter->options = call_user_func($parameter->input_source, $parent);
            }

            $parameter->value = $values[$key] ?? $parameter->default ?? null;

            return $parameter;
        });
    }

    /**
     * How to check what is sent for a kind of record
     * @param string $type Such as product
     * @param \MrJohnMain\Nina\Models\Base [$parent=null] Record, for lists that depend on it
     * @param callable [$filter=null] Which fields
     * @return array Rules, and the name of each field
     */
    public static function rules($type, $parent = null, ?callable $filter = null) {
        $rules = [];
        $names = [];

        foreach(($parent ? self::forParent($parent) : self::definitions($type))->filter($filter) as $key => $parameter) {
            $options = collect($parameter->options)->map(fn($name, $value) => (string) $value)->values()->all();

            $rules['parameters.' . $key] = array_merge([$parameter->required ? 'required' : 'nullable'], self::TYPES[$parameter->type], $parameter->type === 'select' ? [Rule::in($options)] : []);
            $names['parameters.' . $key] = strtolower($parameter->name);
        }

        return [$rules, $names];
    }

    /**
     * A record's fields as people read them, leaving out any that are empty
     * @param \MrJohnMain\Nina\Models\Base $parent Record
     * @param callable [$filter=null] Which fields
     * @return array Values by name
     */
    public static function shown($parent, ?callable $filter = null) {
        return self::forParent($parent)->filter($filter)->filter(fn($parameter) => filled($parameter->value))->mapWithKeys(fn($parameter) => [$parameter->name => match($parameter->type) {
            'checkbox', 'boolean' => $parameter->value ? 'Yes' : 'No',
            'select' => collect($parameter->options)->get($parameter->value, $parameter->value),
            'date' => \Carbon\Carbon::parse($parameter->value)->format('d/m/Y'),
            default => $parameter->value,
        }])->all();
    }

    /**
     * What is wrong with the fields for a kind of record
     * @param string $type Such as product
     * @param array $parameters Definitions
     * @return array Sentences
     */
    public static function problems($type, array $parameters) {
        if(!in_array($type, self::RECORDS)) {
            return ["nina.json adds fields to \"$type\", which cannot have any. There are: " . implode(', ', self::RECORDS) . '.'];
        }

        $problems = [];

        foreach($parameters as $key => $parameter) {
            $which = "The $type field \"$key\" in nina.json";

            $problems = array_merge($problems, array_keys(array_filter([
                "$which has no name." => empty($parameter->name),
                "$which has a type that does not exist. There are: " . implode(', ', array_keys(self::TYPES)) . '.' => !isset($parameter->type, self::TYPES[$parameter->type]),
                "$which is a select with nothing to choose from." => ($parameter->type ?? null) === 'select' && empty($parameter->options) && empty($parameter->input_source),
                "$which gets its options from something that cannot be run: " . json_encode($parameter->input_source ?? '') => !empty($parameter->input_source) && !is_callable($parameter->input_source),
            ])));
        }

        return $problems;
    }
}
