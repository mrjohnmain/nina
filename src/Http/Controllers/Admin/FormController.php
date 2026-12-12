<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

class FormController extends ResourceController
{
    use \MrJohnMain\Nina\Traits\Controller\TabsOfForm;

    protected function query() {
        return parent::query()->withCount('responses');
    }

    protected function columns() {
        return [
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'responses_count', 'label' => 'Responses', 'type' => 'link', 'order' => 'responses_count', 'value' => fn($form) => [number_format($form->responses_count), route('admin.form.response.index', $form->id)]],
            ['key' => 'captcha', 'label' => 'Captcha', 'type' => 'boolean'],
            ['key' => 'active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function tabs($form = null) {
        return $form ? $this->tabsOf($form, 'Details') : [];
    }

    /** It is no use without fields, so they come next */
    protected function afterSaving($form) {
        return $form->wasRecentlyCreated ? route('admin.form.field.index', $form->id) : parent::afterSaving($form);
    }

    protected function hidden($form) {
        return ['blacklist_submitted' => 1];
    }

    protected function sections($form) {
        return [
            ['title' => 'Form', 'fields' => [
                ...$this->nameFields($form, 'Name', 'What it is called when it is embedded in other content.'),
                $this->field('content', 'Introduction', 'richtext', $form->content),
            ]],
            ['title' => 'Spam', 'fields' => [
                $this->field('captcha', 'Captcha', 'switch', (bool) $form->captcha, ['help' => 'Asks people to show that they are not a robot.']),
                $this->field('blacklist_pattern', 'Words that hold a response back', 'tags', $form->blacklists->pluck('pattern'), ['noun' => 'word or phrase', 'help' => 'Nobody is emailed about a response with one of these in, until someone releases it.', 'whole' => true]),
            ]],
            $this->activeSection($form),
        ];
    }
}
