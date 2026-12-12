<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\Notification;
use MrJohnMain\Nina\Models\Calendar;
use MrJohnMain\Nina\Models\Faq;
use MrJohnMain\Nina\Models\Form;
use MrJohnMain\Nina\Models\Help;
use MrJohnMain\Nina\Models\LogAccess;
use MrJohnMain\Nina\Models\Media;
use MrJohnMain\Nina\Models\RegistrationToken;
use MrJohnMain\Nina\Models\Setting;
use MrJohnMain\Nina\Models\User;
use MrJohnMain\Nina\Tests\FeatureTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Every table, form and action in the admin area that is not about the shop, whose own tests are in Commerce.
 */
class AdminScreensTest extends FeatureTestCase
{
    private const INERTIA = ['X-Inertia' => 'true', 'X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'text/html, application/xhtml+xml'];

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();
        $this->actingAs($this->admin = $this->user(['level' => 4]));
    }

    private function form(array $attributes = []): Form
    {
        return Form::create($attributes + ['name' => 'Contact', 'reference' => 'contact', 'content' => '', 'captcha' => false, 'active' => true]);
    }

    private function calendar(): Calendar
    {
        return Calendar::create(['name' => 'Events', 'reference' => 'events', 'active' => true]);
    }

    private function response(Form $form, string $text, array $attributes = [])
    {
        $field = $form->fields()->first() ?? $form->fields()->create(['name' => 'Message', 'reference' => 'message', 'type' => 'textarea', 'placeholder' => '', 'active' => true]);
        $response = $form->responses()->make($attributes)->forceFill(['ip' => '192.0.2.1']);
        $response->saveQuietly();
        $response->responseValues()->create(['form_field_id' => $field->id, 'value' => $text]);

        return $response;
    }

    public static function tables(): array
    {
        return array_map(fn ($path) => [$path], array_combine($paths = [
            'page', 'post', 'article', 'faq', 'gallery', 'media', 'link', 'category', 'text', 'calendar', 'form', 'user', 'registration-token', 'help', 'response', 'url', 'information', 'setting',
            'visit', 'log/access', 'log/activity', 'log/view', 'log/url', 'product', 'product-option-type', 'product-attribute-type', 'order', 'payment', 'voucher', 'shop', 'currency', 'vat-rate',
            'form/1/field', 'form/1/response', 'calendar/1/appointment',
        ], $paths));
    }

    #[DataProvider('tables')]
    public function test_every_table_can_be_searched_sorted_and_narrowed_down(string $path): void
    {
        \Illuminate\Support\Facades\DB::table('forms')->insert(['id' => 1, 'user_id' => $this->admin->id, 'name' => 'Contact', 'reference' => 'contact', 'active' => true]);
        \Illuminate\Support\Facades\DB::table('calendars')->insert(['id' => 1, 'user_id' => $this->admin->id, 'name' => 'Events', 'reference' => 'events', 'active' => true]);
        $table = $this->panel("/admin/$path?search=a");

        foreach (array_filter($table['columns'], fn ($column) => $column['sortable'] ?? true) as $column) {
            $this->assertSame($table['reorder'] || $table['state']['sort'] === 'sequence' ? 'sequence' : $column['key'], $this->panel("/admin/$path?direction=desc&sort=".$column['key'])['state']['sort']);
        }

        foreach ($table['filters'] as $filter) {
            $this->assertSame($filter['key'], $this->panel("/admin/$path?filter=".$filter['key'])['state']['filter']);
        }

        $this->assertNotEmpty($table['columns']);
    }

    public static function records(): array
    {
        return [
            'article' => ['article', ['name' => 'News', 'reference' => 'news'], 'News'],
            'faq' => ['faq', ['name' => 'Why?', 'content' => '<p>Because.</p>'], 'Why?'],
            'gallery' => ['gallery', ['name' => 'Hats', 'reference' => 'hats', 'display' => 'zoom'], 'Hats'],
            'media' => ['media', ['name' => 'Logo', 'reference' => 'logo', 'content' => 'Our logo'], 'Logo'],
            'link' => ['link', ['name' => 'Friends', 'url' => 'https://example.com'], 'Friends'],
            'category' => ['category', ['name' => 'Wool', 'reference' => 'wool', 'parent_id' => '', 'post' => true], 'Wool'],
            'text' => ['text', ['name' => 'Welcome', 'reference' => 'welcome', 'content' => '<p>Hello</p>'], 'Welcome'],
            'information' => ['information', ['name' => 'Strapline', 'reference' => 'strapline', 'content' => 'Warm'], 'Strapline'],
            'url' => ['url', ['url' => 'https://example.com', 'code' => 'hats'], 'HATS'],
            'calendar' => ['calendar', ['name' => 'Events', 'reference' => 'events'], 'Events'],
            'form' => ['form', ['name' => 'Contact', 'reference' => 'contact', 'content' => '', 'captcha' => false, 'blacklist_submitted' => 1, 'blacklist_pattern' => ['casino, poker', 'loan']], 'Contact'],
            'attribute type' => ['product-attribute-type', ['name' => 'Cloth', 'reference' => 'cloth'], 'Cloth'],
            'option type' => ['product-option-type', ['name' => 'Size', 'reference' => 'size'], 'Size'],
        ];
    }

    #[DataProvider('records')]
    public function test_every_kind_of_record_can_be_made_changed_and_deleted(string $type, array $input, string $title): void
    {
        $this->assertStringStartsWith('New ', $this->panel("/admin/$type/create")['title']);
        $this->post("/admin/$type", $input + ['active' => true], self::INERTIA)->assertRedirect()->assertSessionHasNoErrors();

        $row = collect($this->panel("/admin/$type")['records']['data'])->firstWhere('name', $title);
        $page = $this->panel($row['url']);
        $this->assertSame($title, $page['title']);

        $this->put($page['urls']['save'], $input + ['id' => $row['id'], 'active' => false], self::INERTIA)->assertRedirect()->assertSessionHasNoErrors();
        $this->delete($row['delete'], [], self::INERTIA)->assertRedirect(url("/admin/$type"));
        $this->assertNull(collect($this->panel("/admin/$type")['records']['data'])->firstWhere('name', $title));
    }

    public static function forms(): array
    {
        return array_map(fn ($path) => [$path], array_combine($paths = [
            'page', 'post', 'article', 'faq', 'gallery', 'media', 'link', 'category', 'text', 'calendar', 'form', 'user', 'registration-token', 'url', 'information', 'setting',
            'product', 'product-option-type', 'product-attribute-type', 'voucher', 'shop', 'currency', 'vat-rate', 'form/1/field', 'calendar/1/appointment',
        ], $paths));
    }

    /** What the browser would send, with only what has to be there filled in */
    private function filledIn(array $page): array
    {
        $words = ['email' => 'new@example.invalid', 'url' => 'https://example.com', 'number' => 1, 'date' => '2030-01-02', 'datetime-local' => '2030-01-02T10:00', 'text' => 'New thing'];
        $data = $page['hidden'];

        foreach (array_merge(...array_column($page['sections'], 'fields')) as $field) {
            if (in_array($field['type'], ['images', 'files', 'repeater'])) {
                continue;
            }

            if ($field['type'] === 'select') {
                $this->assertContains((string) $field['value'], ['', ...array_map(strval(...), array_column($field['options'], 'value'))], implode('.', $field['path']));
            }

            $value = $field['value'] ?? (in_array($field['type'], ['choices', 'tags']) ? [''] : '');
            \Illuminate\Support\Arr::set($data, implode('.', $field['path']), $value === '' && ! empty($field['required']) ? ($field['options'][0]['value'] ?? $words[$field['type']]) : ($value ?: (is_array($value) ? [''] : $value)));
        }

        return $data;
    }

    #[DataProvider('forms')]
    public function test_every_form_can_be_sent_with_nothing_optional_and_again(string $path): void
    {
        \Illuminate\Support\Facades\DB::table('forms')->insert(['id' => 1, 'user_id' => $this->admin->id, 'name' => 'Contact', 'reference' => 'contact', 'active' => true]);
        \Illuminate\Support\Facades\DB::table('calendars')->insert(['id' => 1, 'user_id' => $this->admin->id, 'name' => 'Events', 'reference' => 'events', 'active' => true]);
        $new = $this->panel("/admin/$path/create");
        $this->postJson($new['urls']['save'], $this->filledIn($new))->assertOk();

        $row = collect($this->panel("/admin/$path")['records']['data'])->sortByDesc('id')->first();
        $page = $this->panel($row['url']);
        $this->putJson($page['urls']['save'], $this->filledIn($page))->assertOk();

        $this->assertNotEmpty($page['title']);
    }

    public function test_words_that_hold_a_response_back_are_kept_whole(): void
    {
        $this->post('/admin/form', ['name' => 'Contact', 'reference' => 'contact', 'content' => '', 'blacklist_submitted' => 1, 'blacklist_pattern' => ['casino, poker']], self::INERTIA)->assertRedirect('/admin/form/'.($form = Form::sole())->id.'/field');
        $this->assertSame(['casino, poker'], $form->blacklists()->pluck('pattern')->all());

        // What the form sends when the last one is removed
        $this->put("/admin/form/$form->id", ['id' => $form->id, 'name' => 'Contact', 'reference' => 'contact', 'blacklist_submitted' => 1, 'blacklist_pattern' => ['']], self::INERTIA)->assertSessionHasNoErrors();
        $this->assertSame(0, $form->blacklists()->count());
    }

    public function test_a_setting_is_given_a_value_once_it_has_a_kind(): void
    {
        $this->post('/admin/setting', ['key' => 'sale', 'type' => 'checkbox'], self::INERTIA)->assertRedirect('/admin/setting/'.($setting = Setting::sole())->id.'/edit');
        $this->assertSame('switch', $this->panelField("/admin/setting/$setting->id/edit", 'value')['type']);

        $this->put("/admin/setting/$setting->id", ['value' => true], self::INERTIA)->assertRedirect();
        $this->assertEquals(1, $setting->fresh()->value);
    }

    public function test_a_category_cannot_be_put_within_itself(): void
    {
        $this->post('/admin/category', ['name' => 'Wool', 'reference' => 'wool'], self::INERTIA);
        $wool = \MrJohnMain\Nina\Models\Category::sole();

        $this->assertSame([], $this->panelField("/admin/category/$wool->id/edit", 'parent_id')['options']);
    }

    public function test_records_are_put_in_order(): void
    {
        [$first, $second] = [Faq::create(['name' => 'One']), Faq::create(['name' => 'Two'])];

        $this->post('/admin/faq/sort', ['faq_id' => [$second->id, $first->id]], self::INERTIA)->assertRedirect()->assertSessionHas('message');

        $this->assertSame(['Two', 'One'], array_column($this->panel('/admin/faq')['records']['data'], 'name'));
    }

    // Invitations

    public function test_an_invitation_is_emailed_if_asked(): void
    {
        $invite = fn ($email, $send) => $this->post('/admin/registration-token', ['email' => $email, 'level' => 1, 'expires_at' => '2030-01-02', 'send_now' => $send], self::INERTIA)->assertRedirect('/admin/registration-token');
        $invite('now@example.invalid', true);
        $invite('later@example.invalid', false);
        [$now, $later] = [RegistrationToken::firstWhere('email', 'now@example.invalid'), RegistrationToken::firstWhere('email', 'later@example.invalid')];

        Notification::assertSentTo($now, \MrJohnMain\Nina\Notifications\Registration\Send::class);
        Notification::assertNotSentTo($later, \MrJohnMain\Nina\Notifications\Registration\Send::class);
        $this->assertSame(['2030-01-02', null], [$now->expires_at->toDateString(), $later->sent_at]);

        $this->post("/admin/registration-token/$later->id/resend", [], self::INERTIA)->assertRedirect()->assertSessionHas('message', 'The invitation has been sent');
        Notification::assertSentTo($later, \MrJohnMain\Nina\Notifications\Registration\Send::class);
    }

    public function test_nobody_can_use_an_invitation_above_their_own_level(): void
    {
        $token = RegistrationToken::create(['email' => 'super@example.invalid', 'level' => 3, 'expires_at' => now()->addDay()]);
        $this->actingAs($this->user(['level' => 2]));

        $this->put("/admin/registration-token/$token->id", ['email' => 'mine@example.invalid', 'expires_at' => '2030-01-01'], self::INERTIA)->assertForbidden();
        $this->post("/admin/registration-token/$token->id/resend", [], self::INERTIA)->assertForbidden();
        $this->assertSame([], $this->panel('/admin/registration-token')['records']['data'][0]['actions']);
    }

    public function test_an_invitation_has_to_end(): void
    {
        $this->post('/admin/registration-token', ['email' => 'now@example.invalid', 'level' => 1, 'expires_at' => ''], self::INERTIA)->assertSessionHasErrors('expires_at');
        RegistrationToken::create(['email' => 'old@example.invalid']);

        $this->assertSame(['Expired', 'neutral'], $this->panel('/admin/registration-token')['records']['data'][0]['cells']['status']);
    }

    public function test_rows_need_what_they_are_saved_by(): void
    {
        $this->putJson('/admin/product-option-type/'.\MrJohnMain\Nina\Models\ProductOptionType::create(['name' => 'Size', 'reference' => 'size'])->id, ['name' => 'Size', 'product_option_type_value_id' => ['new-1'], 'product_option_type_value_name' => ['new-1' => '']])->assertJsonValidationErrors(['product_option_type_value_name.new-1' => 'The name field is required.']);
        $this->postJson('/admin/product', ['name' => 'Hat', 'reference' => 'hat', 'product_option_id' => ['new-1'], 'product_option_type_value_id' => ['new-1' => '']])->assertJsonValidationErrors(['product_option_type_value_id.new-1' => 'The option field is required.']);
    }

    public function test_authors_can_change_their_own_details(): void
    {
        $this->actingAs($author = $this->user(['level' => 1]));
        $page = $this->panel('/admin')['shell']['urls']['profile'];
        $details = ['name' => 'New Name', 'email' => $author->email, 'password' => '', 'password_confirmation' => '', 'current_password' => ''];
        $this->from($page)->put('/admin/profile', $details, self::INERTIA)->assertRedirect($page)->assertSessionHas('message');
        $this->assertSame('New Name', $author->fresh()->name);

        $this->from($page)->put('/admin/profile', ['email' => 'other@example.invalid'] + $details, self::INERTIA)->assertSessionHasErrors('current_password');
        $this->assertSame(0, $author->addresses()->count());
    }

    public function test_a_short_link_always_has_a_code(): void
    {
        $url = \MrJohnMain\Nina\Models\Url::create(['url' => 'https://example.com', 'code' => 'HATS']);

        $this->put("/admin/url/$url->id", ['url' => 'https://example.com', 'code' => ''], self::INERTIA)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertMatchesRegularExpression('/^[A-Z0-9]{6}$/', $url->fresh()->code);
    }

    // Parts of calendars and forms

    public function test_an_appointment_belongs_to_its_calendar(): void
    {
        $calendar = $this->calendar();
        $input = ['name' => 'Fair', 'start_at' => '2030-01-02T10:00', 'end_at' => '2030-01-02T16:30', 'active' => true];
        $this->post("/admin/calendar/$calendar->id/appointment", $input, self::INERTIA)->assertRedirect()->assertSessionHasNoErrors();
        $fair = $calendar->appointments()->sole();

        $this->assertSame('2030-01-02T16:30', $this->panelField("/admin/calendar/$calendar->id/appointment/$fair->id/edit", 'end_at')['value']);
        $other = Calendar::create(['name' => 'Other', 'reference' => 'other']);
        $this->get("/admin/calendar/$other->id/appointment/$fair->id/edit")->assertNotFound();
        $this->delete("/admin/calendar/$other->id/appointment/$fair->id")->assertNotFound();
        $this->delete("/admin/calendar/$calendar->id/appointment/$fair->id", [], self::INERTIA)->assertRedirect("/admin/calendar/$calendar->id/appointment");
    }

    public function test_a_forms_fields_are_made_and_put_in_order(): void
    {
        $form = $this->form();

        foreach (['Name', 'Email'] as $name) {
            $this->post("/admin/form/$form->id/field", ['name' => $name, 'reference' => strtolower($name), 'type' => 'text', 'placeholder' => '-', 'active' => true], self::INERTIA)->assertRedirect("/admin/form/$form->id/field");
        }

        $this->post("/admin/form/$form->id/field/sort", ['field' => $form->fields()->pluck('id')->reverse()->values()->all()], self::INERTIA)->assertRedirect();

        $this->assertSame(['Email', 'Name'], $form->fields()->pluck('name')->all());
    }

    public function test_one_forms_order_cannot_change_anothers(): void
    {
        $theirs = $this->form(['reference' => 'theirs'])->fields()->create(['name' => 'Name', 'reference' => 'name', 'type' => 'text', 'placeholder' => '', 'sequence' => 5]);

        $this->post('/admin/form/'.$this->form()->id.'/field/sort', ['field' => [$theirs->id]], self::INERTIA);

        $this->assertEquals(5, $theirs->fresh()->sequence);
    }

    public function test_responses_are_found_shown_and_released(): void
    {
        $form = $this->form();
        $this->response($form, 'Do you sell wool?');
        $held = $this->response($form, 'Try my casino', ['blacklist' => true, 'blacklist_match' => 'casino']);

        $this->assertSame(['Try my casino'], array_map(fn ($row) => $row['cells']['summary'], $this->panel('/admin/response?search=casino')['records']['data']));
        $this->assertCount(1, $this->panel("/admin/form/$form->id/response?filter=held")['records']['data']);
        $this->assertPanelSees("/admin/form/$form->id/response/$held->id", ['Try my casino', 'it matched “casino”', 'Release', '192.0.2.1']);

        $this->post("/admin/form/$form->id/response/$held->id/release", [], self::INERTIA)->assertRedirect();
        $this->assertFalse($held->fresh()->blacklist);
        $this->delete("/admin/form/$form->id/response/$held->id", [], self::INERTIA)->assertRedirect("/admin/form/$form->id/response");
    }

    // Help

    public function test_a_ticket_can_be_answered_closed_and_reopened(): void
    {
        $help = Help::withoutEvents(fn () => Help::create(['user_id' => $this->user(['name' => 'Cam'])->id, 'name' => 'Where is it?', 'content' => '<script>bad</script>']));
        $page = "/admin/help/$help->id";
        $this->post("$page/comment", ['content' => ''], self::INERTIA)->assertSessionHasErrors('content');
        $this->post("$page/comment", ['content' => 'On its way'], self::INERTIA)->assertRedirect($page);

        $this->assertPanelSees($page, ['Cam', 'On its way', '&lt;script&gt;', 'Close ticket'], ['<script>']);
        $this->post("$page/close", [], self::INERTIA)->assertRedirect('/admin/help');
        $this->assertPanelSees($page, ['Reopen ticket', 'This ticket is closed'], ['Send reply']);
        $this->post("$page/reopen", [], self::INERTIA)->assertRedirect($page);
        $this->delete($page, [], self::INERTIA)->assertRedirect('/admin/help');
    }

    // What actions say

    public function test_an_action_that_cannot_be_done_says_why_where_it_was_asked(): void
    {
        $order = \MrJohnMain\Nina\Models\Order::create(['currency_id' => \MrJohnMain\Nina\Models\Currency::main()->id, 'cancelled_at' => now()]);
        $page = route('admin.order.show', $order->id);

        $this->from($page)->post(route('admin.order.ship', $order->id), [], self::INERTIA)->assertRedirect($page)->assertSessionHas('problem', 'This order has already been cancelled');
        $this->from($page)->postJson(route('admin.order.ship', $order->id))->assertStatus(422);
    }

    // Logs and media

    public function test_the_logs_say_who_did_what(): void
    {
        LogAccess::logFailure('guess@example.invalid', 'login', 'Bad password');

        $this->assertPanelSees('/admin/log/access?filter=failed', ['guess@example.invalid', 'Bad password', 'Short links']);
        $this->get('/admin/log/index')->assertRedirect('/admin/log/access');
    }

    public function test_images_are_made_smaller_and_put_in_one_file(): void
    {
        $directory = sys_get_temp_dir().'/nina-modifier-'.uniqid();
        config(['nina.path.image.upload.modifier' => $directory]);
        $this->post('/admin/image-modifier/abc/image', ['file' => \Illuminate\Http\UploadedFile::fake()->image('abc-hat.png', 400, 200)])->assertOk();

        $this->post('/admin/image-modifier', ['id' => 'abc', 'width' => 100, 'size' => 50, 'watermark' => 'Ours', 'image-modifier' => ['abc' => ['abc-hat.png']]], self::INERTIA)->assertRedirect('/admin/image-modifier')->assertSessionHas('modified', 'abc');

        $zip = new \ZipArchive();
        $zip->open($this->get('/admin/image-modifier/abc')->assertDownload('images.zip')->getFile()->getPathname());
        $this->assertSame([100, 50], array_slice(getimagesizefromstring($zip->getFromName('hat.jpg')), 0, 2));
        $this->get('/admin/image-modifier/nothing')->assertNotFound();
        $this->post('/admin/image-modifier', ['id' => '../evil', 'image-modifier' => ['../evil' => ['a']]])->assertSessionHasErrors('id');

        \Illuminate\Support\Facades\File::deleteDirectory($directory);
        unlink(storage_path('modifier/abc.zip'));
    }

    public function test_media_is_chosen_for_a_record(): void
    {
        $media = Media::create(['name' => 'Logo', 'reference' => 'logo']);
        $this->getJson('/admin/post/some-new-post/media/list')->assertOk()->assertJsonPath('data.0.selected', false);

        $post = \MrJohnMain\Nina\Models\Post::create(['name' => 'News', 'reference' => 'news']);
        $this->postJson("/admin/post/$post->identifier/media", ['media_id' => [$media->id]])->assertOk();

        $this->getJson("/admin/post/$post->identifier/media/data")->assertJsonPath('data.0.name', 'Logo');
        $this->getJson("/admin/post/$post->identifier/media/list")->assertJsonPath('data.0.selected', true);
    }
}
