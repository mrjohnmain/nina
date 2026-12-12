<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin\Form;

use Illuminate\Http\Request;
use MrJohnMain\Nina\Http\Controllers\Admin\NestedResourceController;

class ResponseController extends NestedResourceController
{
    use \MrJohnMain\Nina\Traits\Controller\ListsResponses;
    use \MrJohnMain\Nina\Traits\Controller\TabsOfForm;

    protected const PARENT = \MrJohnMain\Nina\Models\Form::class;

    protected const RELATION = 'responses';

    protected $title = 'Response';

    protected $default_sort_column = 'created_at';
    protected $default_sort_direction = 'desc';

    protected function getRouteName() {
        return 'form.response';
    }

    protected function query() {
        return parent::query()->with('form', 'responseValues');
    }

    protected function columns() {
        return $this->responseColumns();
    }

    protected function back() {
        return ['Forms', route('admin.form.index')];
    }

    protected function tabs($response = null) {
        return $this->tabsOf($this->parent, 'Responses');
    }

    /**
     * Show the record
     *
     * @return \Inertia\Response
     */
    public function show(Request $request, $form_id, $id = null)
    {
        $this->under($form_id);
        $response = $this->findRecord($id);

        return $this->details('Response to ' . $this->parent->name, [
            'back' => ['Form responses', route('admin.response.index')],
            'badge' => $response->blacklist ? ['Held as spam', 'neutral'] : null,
            'actions' => $this->rowActions($response),
            'delete' => $this->to('destroy', $response),
            'blocks' => [
                ...($response->blacklist ? [$this->notice('This was held back because it matched “' . $response->blacklist_match . '”. Nobody has been emailed about it.', 'warning')] : []),
                $this->detailList('What they said', $this->parent->activeFields->mapWithKeys(fn($field) => [$field->name => $field->isCheckbox() ? ($response->valueFor($field) ? 'Yes' : 'No') : $response->valueFor($field)])),
                $this->detailList('About it', ['Received' => $response->created_at, 'Emailed' => $response->sent_at, 'Sent again' => $response->resent_at, 'Released' => $response->released_at, 'IP address' => $response->ip], true),
            ],
        ]);
    }

    /**
     * Resend the record
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function resend(Request $request, $form_id, $response_id)
    {
        $this->under($form_id);
        $this->findRecord($response_id)->resend();

        return $this->sendSuccess('The response has been resent');
    }

    /**
     * Release the record
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function release(Request $request, $form_id, $response_id)
    {
        $this->under($form_id);
        $this->findRecord($response_id)->release();

        return $this->sendSuccess('The response has been released');
    }
}
