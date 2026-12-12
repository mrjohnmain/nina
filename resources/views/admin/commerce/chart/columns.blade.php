{{-- For a page that a site adds: a column for each day, week or month. Needs $name, and $marks, each with a label, value, shown and, if wanted, a note. $prefix goes before the numbers on the axis --}}
<div data-admin-chart="{{ json_encode(['type' => 'columns', 'name' => $name, 'prefix' => $prefix ?? '', 'marks' => collect($marks)->values()]) }}"></div>
