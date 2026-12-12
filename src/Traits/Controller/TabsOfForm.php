<?php

namespace MrJohnMain\Nina\Traits\Controller;

/**
 * Leads between a form, its fields and its responses.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait TabsOfForm {

    protected function tabsOf($form, $current) {
        return collect([
            'Details' => route('admin.form.edit', $form->id),
            'Fields' => route('admin.form.field.index', $form->id),
            'Responses' => route('admin.form.response.index', $form->id),
        ])->map(fn($url, $name) => $this->tab($name, $url, $name === $current))->values()->all();
    }
}
