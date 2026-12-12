<?php

namespace MrJohnMain\Nina\Library;

/**
 * Finds records for the admin area's search, among what the site uses and the person can open.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class AdminSearch
{
    protected const LIMIT = 5;

    /**
     * @param string $term What to look for
     * @param \MrJohnMain\Nina\Models\User $user User
     * @return \Illuminate\Support\Collection Each with a kind, name, detail, url and whether it is a Vue page
     */
    public static function find($term, $user) {
        return collect(self::kinds($user))->flatMap(fn($kind) => self::editable(self::matching($kind[0]::query(), $kind[2], $term), $kind[3], $user)
            ->orderBy('name')
            ->limit(self::LIMIT)
            ->get()
            ->filter(fn($record) => $kind[3] === 'user' ? $record->level <= $user->level : $record->can_edit)
            ->map(fn($record) => [
                'kind' => $kind[1],
                'name' => $record->name,
                'detail' => isset($kind[2][1]) ? $record->{$kind[2][1]} : null,
                'url' => route('admin.' . $kind[3] . '.edit', $record->id),
                'vue' => AdminShell::isVue('admin.' . $kind[3] . '.edit'),
            ]))->values();
    }

    /** Before only so many are taken, or those of others could leave no room for their own */
    protected static function editable($query, $type, $user) {
        return match(true) {
            $type === 'user' => $query->where('level', '<=', $user->level),
            !$user->isAdmin() && in_array(\MrJohnMain\Nina\Traits\Ownable::class, class_uses_recursive($query->getModel())) && Table::hasColumn($query->getModel(), 'user_id') => $query->where('user_id', $user->id),
            default => $query,
        };
    }

    /**
     * Keep the records with a term in any of some columns
     * @param \Illuminate\Database\Eloquent\Builder $query Query
     * @param array $columns Columns
     * @param string $term What to look for
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public static function matching($query, array $columns, $term) {
        // "!" escapes, as backslashes mean different things to MySQL and SQLite
        $like = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term) . '%';

        return $query->where(function($where) use ($columns, $like) {
            foreach($columns as $column) {
                $where->orWhereRaw($where->getQuery()->getGrammar()->wrap($column) . " like ? escape '!'", [$like]);
            }
        });
    }

    /** Each with its model, name, columns and route. A second column is shown beside the name */
    protected static function kinds($user) {
        return array_filter([
            $user->isAdmin() ? [\MrJohnMain\Nina\Helpers\User::model(), 'User', ['name', 'email'], 'user'] : null,
            ...array_map(fn($component) => Component::enabled($component[3]) ? $component : null, [
                [\MrJohnMain\Nina\Models\Page::class, 'Page', ['name', 'reference'], 'page'],
                [\MrJohnMain\Nina\Models\Post::class, 'Post', ['name', 'reference'], 'post'],
                [\MrJohnMain\Nina\Models\Article::class, 'Article', ['name', 'reference'], 'article'],
                [\MrJohnMain\Nina\Models\Faq::class, 'FAQ', ['name'], 'faq'],
                [\MrJohnMain\Nina\Models\Text::class, 'Site text', ['name', 'reference'], 'text'],
            ]),
            $user->isAdmin() && Component::enabled('product') ? [\MrJohnMain\Nina\Models\Product::class, 'Product', ['name', 'reference'], 'product'] : null,
        ]);
    }
}
