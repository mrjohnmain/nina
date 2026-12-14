<?php

namespace MrJohnMain\Nina\Tests\Feature;

use MrJohnMain\Nina\Models\Form;
use MrJohnMain\Nina\Models\FormField;
use MrJohnMain\Nina\Tests\FeatureTestCase;

/**
 * A form's own page, which a modal-toggle link can also open in a modal
 */
class FormPageTest extends FeatureTestCase
{
    private function contactForm(array $attributes = []): Form
    {
        $form = Form::create($attributes + ['user_id' => $this->user()->id, 'name' => 'Contact', 'reference' => 'contact', 'active' => true]);

        FormField::create(['form_id' => $form->id, 'name' => 'Email', 'reference' => 'email', 'placeholder' => '', 'type' => 'text', 'email' => true, 'required' => true, 'active' => true, 'sequence' => 1]);

        return $form;
    }

    public function test_a_form_has_a_page_by_its_reference(): void
    {
        $this->contactForm();

        $this->get('/form/contact')->assertOk()->assertSee('<h1>Contact</h1>', false)->assertSee('type="email"', false);
    }

    public function test_a_form_has_a_page_by_its_id(): void
    {
        $form = $this->contactForm();

        $this->get('/form/'.$form->id)->assertOk()->assertSee('widget-form', false);
    }

    public function test_a_modal_gets_the_form_without_the_layout(): void
    {
        $this->contactForm();

        $this->get('/form/contact', ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertSee('modal-header', false)
            ->assertSee('btn-close', false)
            ->assertSee('widget-form', false)
            ->assertDontSee('<html', false);
    }

    public function test_an_inactive_form_has_no_page(): void
    {
        $this->contactForm(['active' => false]);

        $this->get('/form/contact')->assertNotFound();
    }

    public function test_a_missing_form_has_no_page(): void
    {
        $this->get('/form/nothing')->assertNotFound();
    }

    public function test_the_page_is_named_for_links(): void
    {
        $this->assertSame(url('/form/contact'), route('form.show', 'contact'));
    }
}
