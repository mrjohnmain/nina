{{-- For a page that a site adds: a bar for each of a few things. Needs $name, and $marks, each with a label, value, shown and, if wanted, a url and note --}}
<div data-admin-chart="{{ json_encode(['type' => 'bars', 'name' => $name, 'rows' => collect($marks)->map(fn($mark) => $mark + ['detail' => $mark['note'] ?? null, 'url' => null, 'vue' => false])->values()]) }}"></div>
