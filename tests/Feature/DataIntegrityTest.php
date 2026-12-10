<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\Notification;
use MrJohnMain\Nina\Library\Image as ImageRenderer;
use MrJohnMain\Nina\Models\Address;
use MrJohnMain\Nina\Models\Category;
use MrJohnMain\Nina\Models\Form;
use MrJohnMain\Nina\Models\FormBlacklist;
use MrJohnMain\Nina\Models\Help;
use MrJohnMain\Nina\Models\HelpComment;
use MrJohnMain\Nina\Models\Image;
use MrJohnMain\Nina\Models\Page;
use MrJohnMain\Nina\Models\Post;
use MrJohnMain\Nina\Models\Product;
use MrJohnMain\Nina\Tests\FeatureTestCase;

class DataIntegrityTest extends FeatureTestCase
{
    private function userWithAddress()
    {
        $user = $this->user();
        Address::where('user_id', $user->id)->delete();
        foreach (['billing', 'delivery'] as $type) {
            $address = $user->getAddress($type);
            $address->line_1 = '1 Test Street';
            $address->save();
        }

        return $user;
    }

    public function test_a_login_save_keeps_addresses(): void
    {
        $user = $this->userWithAddress();

        $user->update(['remember_token' => 'changed']);

        $this->assertSame('1 Test Street', $user->fresh()->getAddress('billing')->line_1);
    }

    public function test_a_save_without_address_input_creates_no_blank_addresses(): void
    {
        $user = $this->user();
        Address::query()->delete();

        $user->update(['remember_token' => 'changed']);

        $this->assertSame(0, Address::count());
    }

    public function test_the_profile_form_still_saves_addresses(): void
    {
        $user = $this->userWithAddress();
        request()->merge(['line_1' => ['billing' => '2 New Road', 'delivery' => '3 New Road']]);

        $user->update(['remember_token' => 'changed']);

        $this->assertSame('2 New Road', $user->fresh()->getAddress('billing')->line_1);
    }

    public function test_a_user_cannot_set_their_own_parameters(): void
    {
        $user = $this->user();
        $this->actingAs($user);
        request()->merge(['parameters' => ['max_designs' => 9999]]);

        $user->update(['remember_token' => 'changed']);

        $this->assertNull($user->fresh()->getParameterValue('max_designs'));
    }

    public function test_an_admin_can_set_a_users_parameters(): void
    {
        $user = $this->user();
        $this->actingAs($this->user(['level' => 2]));
        request()->merge(['parameters' => ['max_designs' => 50]]);

        $user->update(['remember_token' => 'changed']);

        $this->assertEquals(50, $user->fresh()->getParameterValue('max_designs'));
    }

    public function test_a_user_cannot_join_categories_by_submitting_them(): void
    {
        $user = $this->user();
        $category = Category::create(['name' => 'Restricted', 'reference' => 'restricted']);
        $this->actingAs($user);
        request()->merge(['category_id' => [$category->id]]);

        $user->update(['remember_token' => 'changed']);

        $this->assertSame(0, $user->fresh()->categories()->count());
    }

    public function test_reading_a_parameter_does_not_write_one(): void
    {
        $user = $this->user();

        $user->getParameterValue('anything');

        $this->assertSame(0, $user->parameters()->count());
    }

    public function test_a_plain_product_save_keeps_related_products(): void
    {
        $product = Product::create(['name' => 'One']);
        $related = Product::create(['name' => 'Two']);
        $product->relatedOne()->attach($related);

        $product->update(['name' => 'Renamed']);

        $this->assertSame(1, $product->relatedOne()->count());
    }

    public function test_a_plain_form_save_keeps_its_blacklist(): void
    {
        $form = Form::create(['name' => 'Contact', 'reference' => 'contact', 'user_id' => $this->user()->id]);
        $form->blacklists()->create(['pattern' => 'spam']);

        $form->update(['name' => 'Renamed']);

        $this->assertSame(1, FormBlacklist::where('form_id', $form->id)->count());
    }

    public function test_submitting_a_form_with_no_patterns_clears_its_blacklist(): void
    {
        $form = Form::create(['name' => 'Contact', 'reference' => 'contact', 'user_id' => $this->user()->id]);
        $form->blacklists()->create(['pattern' => 'spam']);
        request()->merge(['blacklist_submitted' => 1]);

        $form->update(['name' => 'Renamed']);

        $this->assertSame(0, FormBlacklist::where('form_id', $form->id)->count());
    }

    public function test_a_form_response_only_stores_fields_from_its_own_form(): void
    {
        Notification::fake();
        $form = Form::create(['name' => 'Contact', 'reference' => 'contact', 'user_id' => $this->user()->id]);
        $field = \MrJohnMain\Nina\Models\FormField::create(['form_id' => $form->id, 'name' => 'Message', 'reference' => 'message', 'placeholder' => '', 'type' => 'text']);
        request()->merge(['field' => [$field->id => 'Hello', $field->id + 100 => 'Injected']]);

        $response = \MrJohnMain\Nina\Models\FormResponse::create(['form_id' => $form->id]);

        $this->assertSame(['Hello'], $response->responseValues()->pluck('value')->all());
    }

    public function test_a_form_response_without_fields_does_not_fail(): void
    {
        Notification::fake();
        $form = Form::create(['name' => 'Contact', 'reference' => 'contact', 'user_id' => $this->user()->id]);

        $this->assertTrue(\MrJohnMain\Nina\Models\FormResponse::create(['form_id' => $form->id])->exists);
    }

    public function test_commenting_on_a_ticket_does_not_fail(): void
    {
        Notification::fake();
        $owner = $this->user();
        $admin = $this->user(['level' => 2, 'notifications' => true]);
        $help = Help::withoutEvents(fn () => Help::create(['user_id' => $owner->id, 'name' => 'Ticket', 'content' => 'Text']));
        $this->actingAs($admin);

        $comment = HelpComment::create(['help_id' => $help->id, 'user_id' => $admin->id, 'content' => 'Reply']);

        $this->assertTrue($comment->exists);
    }

    public function test_reopening_a_ticket_does_not_fail(): void
    {
        Notification::fake();
        $owner = $this->user();
        $help = Help::withoutEvents(fn () => Help::create(['user_id' => $owner->id, 'name' => 'Ticket', 'content' => 'Text', 'completed_at' => now()]));
        $this->actingAs($owner);

        $help->reopen();

        $this->assertNull($help->fresh()->completed_at);
    }

    public function test_opening_a_ticket_with_no_admins_does_not_fail(): void
    {
        Notification::fake();
        $owner = $this->user();
        $this->actingAs($owner);

        $help = Help::create(['user_id' => $owner->id, 'name' => 'Ticket', 'content' => 'Text']);

        $this->assertTrue($help->exists);
    }

    public function test_image_references_are_stable_across_saves(): void
    {
        $image = Image::withoutEvents(fn () => Image::create(['type' => 'page', 'filename' => 'a.jpg', 'reference' => 'stable-ref']));

        $image->save();

        $this->assertSame('stable-ref', $image->fresh()->reference);
    }

    public function test_is_type_reads_the_category_flag(): void
    {
        $category = Category::create(['name' => 'Products', 'reference' => 'products', 'product' => true, 'post' => false]);

        $this->assertFalse((bool) $category->isType('post'));
    }

    public function test_a_view_does_not_change_updated_at(): void
    {
        $post = Post::create(['name' => 'Post']);
        \DB::table('posts')->where('id', $post->id)->update(['updated_at' => '2020-01-01 00:00:00']);
        $this->actingAs($this->user());

        $post->fresh()->flagViewed();

        $this->assertSame('2020-01-01 00:00:00', (string) $post->fresh()->updated_at);
    }

    /** Runs an image operation on a wide source image, and returns the size of the result. */
    private function render(string $operation): array
    {
        $directory = sys_get_temp_dir().'/nina-image-'.uniqid();
        mkdir($directory);
        config(['nina.path.image.convert.page' => $directory]);

        $source = $directory.'/source.jpg';
        imagejpeg(imagecreatetruecolor(400, 100), $source);

        $image = new class extends Image {
            protected $table = 'images';
            public string $source_path = '';
            public function hasFile($archive = false) { return true; }
            public function getPathAttribute() { return $this->source_path; }
            public function getBasenameAttribute() { return 'source'; }
        };
        $image->source_path = $source;
        $image->type = 'page';

        $renderer = new ImageRenderer($image);
        $renderer->{$operation}(['width' => 100, 'height' => 100], false);

        foreach (glob($directory.'/*/*.jpg') ?: glob($directory.'/*.jpg') as $file) {
            if ($file !== $source) {
                return getimagesize($file);
            }
        }

        return [];
    }

    public function test_padding_keeps_the_aspect_ratio_within_the_canvas(): void
    {
        $this->assertSame([100, 100], array_slice($this->render('pad'), 0, 2));
    }

    public function test_max_keeps_the_aspect_ratio(): void
    {
        $this->assertSame([100, 25], array_slice($this->render('max'), 0, 2));
    }

    public function test_crop_fills_the_requested_size(): void
    {
        $this->assertSame([100, 100], array_slice($this->render('crop'), 0, 2));
    }
}
