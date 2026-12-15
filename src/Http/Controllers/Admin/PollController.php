<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

/**
 * One-question polls, shown with Widget::poll()
 */
class PollController extends ResourceController
{
    protected const DATE_FORMAT = 'Y-m-d\TH:i';

    protected $default_sort_column = 'created_at';
    protected $default_sort_direction = 'desc';

    protected function query() {
        return parent::query()->withCount('votes');
    }

    protected function columns() {
        return [
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'votes_count', 'label' => 'Votes', 'type' => 'number', 'order' => 'votes_count'],
            ['key' => 'closes_at', 'label' => 'Closes', 'type' => 'datetime'],
            ['key' => 'active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function sections($poll) {
        return [
            ['title' => 'Poll', 'fields' => [
                ...$this->nameFields($poll, 'Name', 'Embed it with Widget::poll(\'' . ($poll->reference ?: 'its-reference') . '\').'),
                $this->field('question', 'Question', 'text', $poll->question, ['required' => true]),
                $this->field('option_lines', 'Answers', 'textarea', $poll->exists ? $poll->option_lines : '', ['required' => true, 'rows' => 5, 'help' => 'One on each line. Changing an answer\'s words removes its votes.']),
            ]],
            ['title' => 'Results', 'aside' => true, 'note' => $this->resultsNote($poll), 'fields' => [
                $this->field('show_results', 'Show the results to voters', 'switch', $poll->exists ? (bool) $poll->show_results : true),
                $this->field('closes_at', 'Closes', 'datetime-local', $poll->closes_at?->format(self::DATE_FORMAT), ['help' => 'Leave empty to keep it open.']),
            ]],
            $this->activeSection($poll),
        ];
    }

    protected function resultsNote($poll) {
        return $poll->exists
            ? $poll->results()->map(fn($result) => $result['option']->name . ': ' . $result['votes'] . ' (' . $result['percent'] . '%)')->implode("\n") ?: null
            : null;
    }

    protected function input($request) {
        return $request->safe()->except('option_lines') + ['active' => $request->boolean('active')];
    }

    protected function afterSaving($poll) {
        $poll->syncOptions(request('option_lines'));

        return parent::afterSaving($poll);
    }
}
