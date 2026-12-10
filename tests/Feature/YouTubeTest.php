<?php

namespace MrJohnMain\Nina\Tests\Feature;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use MrJohnMain\Nina\Library\YouTube;
use MrJohnMain\Nina\Models\Post;
use MrJohnMain\Nina\Models\Setting;
use MrJohnMain\Nina\Models\Video;
use MrJohnMain\Nina\Tests\FeatureTestCase;

class YouTubeTest extends FeatureTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['nina.youtube.api-key' => 'test-key']);
        Setting::create(['key' => 'youtube', 'value' => '@channel']);
        File::deleteDirectory(storage_path('thumbnails'));
    }

    protected function tearDown(): void
    {
        File::deleteDirectory(storage_path('thumbnails'));

        parent::tearDown();
    }

    private function item(string $id, string $etag = 'etag-1'): array
    {
        return [
            'id' => ['videoId' => $id],
            'etag' => $etag,
            'snippet' => [
                'title' => 'Video '.$id,
                'description' => 'About '.$id,
                'publishedAt' => '2026-01-02T03:04:05Z',
                'thumbnails' => ['high' => ['url' => 'https://i.ytimg.test/'.$id.'.jpg']],
            ],
        ];
    }

    private function fakeApi(array $items, ?string $next = null): void
    {
        Http::fake([
            '*/channels*' => Http::response(['items' => [['id' => 'UC123']]]),
            '*/search*' => Http::response(['items' => $items, 'nextPageToken' => $next]),
            'i.ytimg.test/*' => Http::response('image-bytes'),
        ]);
    }

    public function test_it_stores_new_videos(): void
    {
        $this->fakeApi([$this->item('abc')]);

        YouTube::sync();

        $this->assertSame('Video abc', Video::where('reference', 'abc')->first()->name);
    }

    public function test_it_saves_thumbnails(): void
    {
        $this->fakeApi([$this->item('abc')]);

        YouTube::sync();

        $this->assertFileExists(storage_path('thumbnails/abc.jpg'));
    }

    public function test_it_skips_videos_that_have_not_changed(): void
    {
        $this->fakeApi([$this->item('abc')]);
        YouTube::sync();

        $this->assertSame(0, YouTube::sync());
    }

    public function test_it_updates_videos_that_have_changed(): void
    {
        $this->fakeApi([$this->item('abc')]);
        YouTube::sync();

        Http::swap(new \Illuminate\Http\Client\Factory());
        $this->fakeApi([$this->item('abc', 'etag-2')]);

        $this->assertSame(1, YouTube::sync());
    }

    public function test_it_can_create_posts(): void
    {
        $this->fakeApi([$this->item('abc')]);

        YouTube::sync(false, true);

        $this->assertSame(1, Post::where('name', 'Video abc')->count());
    }

    public function test_it_asks_for_no_more_than_the_api_allows(): void
    {
        $this->fakeApi([$this->item('abc')]);

        YouTube::sync(true);

        Http::assertSent(fn ($request) => ! str_contains($request->url(), '/search') || $request['maxResults'] <= 50);
    }

    public function test_it_needs_an_api_key(): void
    {
        config(['nina.youtube.api-key' => null]);

        $this->expectExceptionMessage('No YouTube API key');

        YouTube::sync();
    }

    public function test_an_unknown_channel_is_reported(): void
    {
        Http::fake(['*/channels*' => Http::response(['items' => []])]);

        $this->expectExceptionMessage('no channel');

        YouTube::sync();
    }

    public function test_an_api_failure_is_not_hidden(): void
    {
        Http::fake(['*/channels*' => Http::response(['error' => []], 403)]);

        $this->expectException(\Illuminate\Http\Client\RequestException::class);

        YouTube::sync();
    }
}
