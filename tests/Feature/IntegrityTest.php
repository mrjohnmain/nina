<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;
use MrJohnMain\Nina\Tests\FeatureTestCase;
use Symfony\Component\Finder\Finder;

/**
 * Finds references to things that no longer exist. These only fail at runtime,
 * on whichever page or action happens to use them, so they are easy to miss.
 */
class IntegrityTest extends FeatureTestCase
{
    /** Unfinished commerce code. Remove entries as that work is completed. */
    private const COMMERCE_ROUTE_TARGETS = [
        'BasketController', 'Basket\\ItemController', 'CheckoutController', 'User\\AddressController',
    ];

    /** Views the unfinished commerce code expects. Remove entries as that work is completed. */
    private const COMMERCE_VIEWS = [
        'nina::basket.show', 'nina::basket.edit', 'nina::basket.basket-item.index', 'nina::checkout.index',
        'nina::admin.order.payment.index', 'nina::admin.order.payment.show', 'nina::admin.product.option.index',
        'nina::admin.product.attribute.index', 'nina::admin.product-option-type.value.create',
        'nina::admin.user.address.index', 'nina::admin.user.address.edit', 'nina::admin.user.address.create',
    ];

    /** Routes the unfinished shop admin screens expect, whose menu link is hidden until they exist. */
    private const COMMERCE_ROUTES = ['admin.shop.index', 'admin.shop.list', 'admin.shop.data', 'admin.shop.image.media'];

    /** Relations the unfinished commerce schema cannot support yet. */
    private const COMMERCE_RELATIONS = ['Order::items', 'Basket::items', 'VatRate::products', 'Voucher::orders', 'ProductAttributeType::values'];

    /** Pages a site adds itself, which NINA only links to if they exist. */
    private const OPTIONAL_SITE_ROUTES = ['legal.terms', 'legal.privacy', 'legal.copyright'];

    private function sources(string $path, string $pattern): array
    {
        $found = [];

        foreach ((new Finder())->files()->in(__DIR__.'/../../'.$path)->name('*.php') as $file) {
            if (preg_match_all($pattern, $file->getContents(), $matches)) {
                foreach ($matches[1] as $match) {
                    $found[$match][] = $file->getRelativePathname();
                }
            }
        }

        return $found;
    }

    public function test_every_route_points_at_a_real_method(): void
    {
        $missing = [];

        foreach (Route::getRoutes() as $route) {
            if (! str_contains($route->getActionName(), '@')) {
                continue;
            }

            [$class, $method] = explode('@', $route->getActionName());
            $short = str_replace('MrJohnMain\\Nina\\Http\\Controllers\\', '', $class);

            if (! in_array($short, self::COMMERCE_ROUTE_TARGETS) && ! method_exists($class, $method)) {
                $missing[] = $route->uri().' => '.$short.'@'.$method;
            }
        }

        $this->assertSame([], $missing);
    }

    public function test_shared_controllers_know_their_record_type_from_the_route(): void
    {
        $this->get('/post/tag/data')->assertOk();

        $this->assertSame('post', Route::getRoutes()->getByName('post.tag.data')->getAction('record_type'));
    }

    public function test_every_record_type_has_every_image_size(): void
    {
        foreach (['faq', 'gallery', 'media', 'page', 'post'] as $type) {
            foreach (['thumbnail', 'full', 'large', 'preview', 'width', 'height', 'scale', 'pad', 'crop'] as $size) {
                $this->assertTrue(Route::has($type.'.image.'.$size), $type.'.image.'.$size);
            }
        }
    }

    public function test_every_named_route_that_is_referenced_exists(): void
    {
        $missing = [];

        foreach (['resources/views', 'src'] as $path) {
            foreach ($this->sources($path, "/\broute\(\s*'([\w.-]+)'/") as $name => $files) {
                if (! str_ends_with($name, '.') && ! in_array($name, array_merge(self::COMMERCE_ROUTES, self::OPTIONAL_SITE_ROUTES)) && ! Route::has($name)) {
                    $missing[$name] = array_values(array_unique($files));
                }
            }
        }

        $this->assertSame([], $missing);
    }

    public function test_every_nina_view_that_is_referenced_exists(): void
    {
        $missing = [];

        foreach (['resources/views', 'src'] as $path) {
            foreach ($this->sources($path, "/(?:view|View::make|@include|@includeIf|@extends|@component)\(\s*'(nina::[\w.-]*[\w-])'(?!\s*\.)/") as $name => $files) {
                if (! in_array($name, self::COMMERCE_VIEWS) && ! view()->exists($name)) {
                    $missing[$name] = array_values(array_unique($files));
                }
            }
        }

        $this->assertSame([], $missing);
    }

    public function test_every_model_relation_can_be_queried(): void
    {
        $broken = [];

        foreach ((new Finder())->files()->in(__DIR__.'/../../src/Models')->name('*.php') as $file) {
            $class = 'MrJohnMain\\Nina\\Models\\'.$file->getBasename('.php');
            $reflection = class_exists($class) ? new \ReflectionClass($class) : null;

            if (! $reflection) {
                $broken[] = $class.' cannot be loaded';

                continue;
            }

            if ($reflection->isAbstract() || ! $reflection->isSubclassOf(Model::class)) {
                continue;
            }

            preg_match_all('/function\s+(\w+)\(\)\s*\{\s*return\s+\$this->(?:hasMany|hasOne|belongsTo|belongsToMany|morphMany|morphToMany|morphedByMany|hasManyThrough)\b/', $file->getContents(), $matches);

            foreach ($matches[1] as $relation) {
                if (in_array($file->getBasename('.php').'::'.$relation, self::COMMERCE_RELATIONS)) {
                    continue;
                }

                try {
                    $reflection->newInstance()->{$relation}()->limit(1)->get();
                } catch (\Throwable $exception) {
                    $broken[] = $file->getBasename('.php').'::'.$relation.' - '.strtok($exception->getMessage(), "\n");
                }
            }
        }

        $this->assertSame([], $broken);
    }
}
