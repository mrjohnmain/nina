<?php

namespace MrJohnMain\Nina\Library;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File as Files;
use Illuminate\Support\Facades\Http;
use MrJohnMain\Nina\Models\Post;
use MrJohnMain\Nina\Models\Video;
use RuntimeException;

/**
 * Copies a channel's videos into the videos table. A site needing more of the
 * YouTube API should call it with Laravel's HTTP client directly.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class YouTube
{
    private const API = 'https://www.googleapis.com/youtube/v3/';
    private const TIMEOUT_SECONDS = 15;
    private const MAX_RESULTS_PER_PAGE = 50;
    private const RECENT_VIDEOS = 12;
    private const MOST_VIDEOS = 200;

    /**
     * Copy the channel's videos across, skipping those unchanged since last time
     * @param boolean [$all=false] Go through the channel's history, rather than its latest videos
     * @param boolean [$create_post=false] Create a post for each new video
     * @return integer How many videos were new or changed
     */
    public static function sync(bool $all = false, bool $create_post = false): int
    {
        $key = config('nina.youtube.api-key');
        $handle = Setting::get('youtube');

        if (! $key) {
            throw new RuntimeException('No YouTube API key is set. Set YOUTUBE_API_KEY.');
        }

        if (! $handle) {
            throw new RuntimeException('No YouTube handle is set. Add a "youtube" setting.');
        }

        $changed = 0;

        foreach (self::channelVideos($key, $handle, $all ? self::MOST_VIDEOS : self::RECENT_VIDEOS) as $data) {
            $video = Video::findByReference($data['id']['videoId']) ?: new Video(['reference' => $data['id']['videoId']]);

            if ($video->exists && $video->identifier === $data['etag']) {
                continue;
            }

            self::store($video, $data, $create_post);
            $changed++;
        }

        return $changed;
    }

    private static function channelVideos(string $key, string $handle, int $limit): array
    {
        $channel = self::get('channels', ['key' => $key, 'forHandle' => $handle, 'part' => 'id'])['items'][0]['id'] ?? null;

        if (! $channel) {
            throw new RuntimeException('YouTube has no channel with the handle '.$handle);
        }

        $videos = [];
        $page = null;

        do {
            $response = self::get('search', array_filter([
                'key' => $key,
                'channelId' => $channel,
                'type' => 'video',
                'part' => 'id,snippet',
                'order' => 'date',
                'maxResults' => min(self::MAX_RESULTS_PER_PAGE, $limit - count($videos)),
                'pageToken' => $page,
            ]));

            $videos = array_merge($videos, $response['items'] ?? []);
            $page = $response['nextPageToken'] ?? null;
        } while ($page && count($videos) < $limit);

        return $videos;
    }

    private static function get(string $endpoint, array $parameters): array
    {
        return Http::timeout(self::TIMEOUT_SECONDS)->get(self::API.$endpoint, $parameters)->throw()->json();
    }

    private static function store(Video $video, array $data, bool $create_post): void
    {
        $snippet = $data['snippet'];
        $thumbnail = $snippet['thumbnails']['high']['url'] ?? null;

        $video->identifier = $data['etag'];
        $video->name = $snippet['title'];
        $video->published_at = Carbon::parse($snippet['publishedAt']);
        $video->thumbnail = $thumbnail;
        $video->active = true;

        if ($thumbnail) {
            self::saveThumbnail($thumbnail, $data['id']['videoId']);
        }

        if ($create_post && ! $video->post) {
            $video->post_id = Post::create(['name' => $video->name, 'abstract' => $snippet['description'], 'published_at' => $video->published_at, 'active' => true])->id;
        }

        $video->save();
    }

    private static function saveThumbnail(string $url, string $videoId): void
    {
        $response = Http::timeout(self::TIMEOUT_SECONDS)->get($url);

        if ($response->successful()) {
            Files::ensureDirectoryExists(storage_path('thumbnails'));
            Files::put(storage_path('thumbnails').'/'.basename($videoId).'.jpg', $response->body());
        }
    }
}
