<?php

namespace MrJohnMain\Nina\Library;

use MrJohnMain\Nina\Models\Post;
use MrJohnMain\Nina\Models\Video;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 * @description Adapted version of https://github.com/alaouy/YouTube
 */
class YouTube
{

    /**
     * @var string
     */
    protected $api_key; // from the config file

    /**
     * @var array
     */
    public $apis = [
        'categories.list' => 'https://www.googleapis.com/youtube/v3/videoCategories',
        'videos.list' => 'https://www.googleapis.com/youtube/v3/videos',
        'search.list' => 'https://www.googleapis.com/youtube/v3/search',
        'channels.list' => 'https://www.googleapis.com/youtube/v3/channels',
        'playlists.list' => 'https://www.googleapis.com/youtube/v3/playlists',
        'playlistItems.list' => 'https://www.googleapis.com/youtube/v3/playlistItems',
        'activities' => 'https://www.googleapis.com/youtube/v3/activities',
        'commentThreads.list' => 'https://www.googleapis.com/youtube/v3/commentThreads',
    ];

    /**
     * @var array
     */
    public $page_info = [];

    /**
     * @var array
     */
    protected $config = [];

    /*
     * Get branches
     * @return bool
     */
    public static function sync(bool $all = false, bool $create_post = false) {
        $api_key = env('YOUTUBE_API_KEY');
        $handle = Setting::get('youtube');

        if(!$api_key) {
            throw new \Exception('No API Key Set');
        }

        if(!$handle) {
            throw new \Exception('No YouTube Handle Set');
        }

        $yt = new self($api_key);
        $channel = $yt->getChannelByHandle($handle);

        $count = $all ? 200 : 12;

        $videos = $yt->listChannelVideos($channel->id, $count, 'date');

        foreach($videos as $data) {
            $reference = $data->id->videoId;
            $etag = $data->etag;

            $video = Video::findByReference($reference);

            if($video && $video->identifier == $etag) {
                continue;
            }

            if(!$video) {
                $video = new Video;
                $video->reference = $reference;
            }

            $video->identifier = $etag;
            $video->name = $data->snippet->title;
            $video->published_at = \Carbon::parse($data->snippet->publishedAt);
            $video->thumbnail = $data->snippet->thumbnails->high->url;
            $video->active = true;

            file_put_contents(storage_path('thumbnails').'/'.$reference.'.jpg', file_get_contents($data->snippet->thumbnails->high->url));

            if($create_post && !$video->post) {
                $video->abstract = $data->snippet->description;
                $post = Post::create(['name' => $video->name, 'abstract' => $data->snippet->description, 'published_at' => $video->published_at, 'active' => true]);
                $video->post_id = $post->id;
            }

            $video->save();

        }

        return false;
    }

    /**
     * Constructor
     * $youtube = new Youtube(['key' => 'KEY HERE'])
     *
     * @param string $key
     * @throws \Exception
     */
    public function __construct($key, $config = [])
    {
        if (is_string($key) && !empty($key)) {
            $this->api_key = $key;
        } else {
            throw new \Exception('Google API key is Required, please visit https://console.developers.google.com/');
        }
        $this->config['use-http-host'] = isset($config['use-http-host']) ? $config['use-http-host'] : false;
    }

    /**
     * @param $region_code
     * @return \StdClass
     * @throws \Exception
     */
    public function getCategories($region_code = 'US', $part = ['snippet'])
    {
        $api_url = $this->getApi('categories.list');
        $params = [
            'key' => $this->api_key,
            'part' => implode(',', $part),
            'regionCode' => $region_code
        ];

        $api_data = $this->apiGet($api_url, $params);
        return $this->decodeMultiple($api_data);
    }

    /**
     * @param $vId
     * @param array $part
     * @return \StdClass
     * @throws \Exception
     */
    public function getVideoInfo($vId, $part = ['id', 'snippet', 'contentDetails', 'player', 'statistics', 'status'])
    {
        $api_url = $this->getApi('videos.list');
        $params = [
            'id' => is_array($vId) ? implode(',', $vId) : $vId,
            'key' => $this->api_key,
            'part' => implode(',', $part),
        ];

        $api_data = $this->apiGet($api_url, $params);

        if (is_array($vId)) {
            return $this->decodeMultiple($api_data);
        }

        return $this->decodeSingle($api_data);
    }

    /**
     * Gets localized video info by language (f.ex. de) by adding this parameter after video id
     * Youtube::getLocalizedVideoInfo($video->url, 'de')
     *
     * @param $id
     * @param $language
     * @param array $part
     * @return \StdClass
     * @throws \Exception
     */

    public function getLocalizedVideoInfo($id, $language, $part = ['id', 'snippet', 'contentDetails', 'player', 'statistics', 'status']) {

        $api_url = $this->getApi('videos.list');
        $params = [
            'id'    => is_array($id) ? implode(',', $id) : $id,
            'key' => $this->api_key,
            'hl'    =>  $language,
            'part' => implode(',', $part),
        ];

        $api_data = $this->apiGet($api_url, $params);

        if (is_array($id)) {
            return $this->decodeMultiple($api_data);
        }

        return $this->decodeSingle($api_data);
    }

    /**
     * Gets popular videos for a specific region (ISO 3166-1 alpha-2)
     *
     * @param $region_code
     * @param integer $max_results
     * @param array $part
     * @return array
     */
    public function getPopularVideos($region_code, $max_results = 10, $part = ['id', 'snippet', 'contentDetails', 'player', 'statistics', 'status'])
    {
        $api_url = $this->getApi('videos.list');
        $params = [
            'chart' => 'mostPopular',
            'part' => implode(',', $part),
            'regionCode' => $region_code,
            'maxResults' => $max_results,
        ];

        $api_data = $this->apiGet($api_url, $params);

        return $this->decodeList($api_data);
    }

    /**
     * Simple search interface, this search all stuffs
     * and order by relevance
     *
     * @param $q
     * @param integer $max_results
     * @param array $part
     * @return array
     */
    public function search($q, $max_results = 10, $part = ['id', 'snippet'])
    {
        $params = [
            'q' => $q,
            'part' => implode(',', $part),
            'maxResults' => $max_results,
        ];

        return $this->searchAdvanced($params);
    }

    /**
     * Search only videos
     *
     * @param  string $q Query
     * @param  integer $max_results number of results to return
     * @param  string $order Order by
     * @param  array $part
     * @return \StdClass  API results
     */
    public function searchVideos($q, $max_results = 10, $order = null, $part = ['id'])
    {
        $params = [
            'q' => $q,
            'type' => 'video',
            'part' => implode(',', $part),
            'maxResults' => $max_results,
        ];
        if (!empty($order)) {
            $params['order'] = $order;
        }

        return $this->searchAdvanced($params);
    }

    /**
     * Search only videos in the channel
     *
     * @param  string $q
     * @param  string $channel_id
     * @param  integer $max_results
     * @param  string $order
     * @param  array $part
     * @param  $page_info
     * @return array
     */
    public function searchChannelVideos($q, $channel_id, $max_results = 10, $order = null, $part = ['id', 'snippet'], $page_info = false)
    {
        $params = [
            'q' => $q,
            'type' => 'video',
            'channelId' => $channel_id,
            'part' => implode(',', $part),
            'maxResults' => $max_results,
        ];
        if (!empty($order)) {
            $params['order'] = $order;
        }

        return $this->searchAdvanced($params, $page_info);
    }

    /**
     * List videos in the channel
     *
     * @param  string $channel_id
     * @param  integer $max_results
     * @param  string $order
     * @param  array $part
     * @param  $page_info
     * @return array
     */
    public function listChannelVideos($channel_id, $max_results = 10, $order = null, $part = ['id', 'snippet'], $page_info = false)
    {
        $params = [
            'type' => 'video',
            'channelId' => $channel_id,
            'part' => implode(',', $part),
            'maxResults' => $max_results,
        ];
        if (!empty($order)) {
            $params['order'] = $order;
        }

        $videos = [];

        do {
            $response = $this->paginateResults($params, $this->page_info['nextPageToken'] ?? null);

            $videos = array_merge($videos, $response['results']);
        }
        while($this->page_info['nextPageToken'] ?? null);

        return $videos;
    }

    /**
     * Generic Search interface, use any parameters specified in
     * the API reference
     *
     * @param $params
     * @param $page_info
     * @return array
     * @throws \Exception
     */
    public function searchAdvanced($params, $page_info = false)
    {
        $api_url = $this->getApi('search.list');

        if (empty($params) || (!isset($params['q']) && !isset($params['channelId']) && !isset($params['videoCategoryId']))) {
            throw new \InvalidArgumentException('at least the Search query or Channel ID or videoCategoryId must be supplied');
        }

        $api_data = $this->apiGet($api_url, $params);

        if ($page_info) {
            return [
                'results' => $this->decodeList($api_data),
                'info' => $this->page_info,
            ];
        } else {
            return $this->decodeList($api_data);
        }
    }

    /**
     * Generic Search Paginator, use any parameters specified in
     * the API reference and pass through nextPageToken as $token if set.
     *
     * @param $params
     * @param $token
     * @return array
     */
    public function paginateResults($params, $token = null)
    {
        if (!is_null($token)) {
            $params['pageToken'] = $token;
        }

        if (!empty($params)) {
            return $this->searchAdvanced($params, true);
        }
    }

    /**
     * @param $username
     * @param array $optional_params
     * @param array $part
     * @return \StdClass
     * @throws \Exception
     */
    public function getChannelByName($username, $optional_params = [], $part = ['id', 'snippet', 'contentDetails', 'statistics'])
    {
        $api_url = $this->getApi('channels.list');
        $params = [
            'forUsername' => $username,
            'part' => implode(',', $part),
        ];

        $params = array_merge($params, $optional_params);

        $api_data = $this->apiGet($api_url, $params);

        return $this->decodeSingle($api_data);
    }

    /**
     * @param $handle
     * @param array $optional_params
     * @param array $part
     * @return \StdClass
     * @throws \Exception
     */
    public function getChannelByHandle($handle, $optional_params = [], $part = ['id', 'snippet', 'contentDetails', 'statistics'])
    {
        $api_url = $this->getApi('channels.list');
        $params = [
            'forHandle' => $handle,
            'part' => implode(',', $part),
        ];

        $params = array_merge($params, $optional_params);

        $api_data = $this->apiGet($api_url, $params);

        return $this->decodeSingle($api_data);
    }

    /**
     * @param $id
     * @param array $optional_params
     * @param array $part
     * @return \StdClass
     * @throws \Exception
     */
    public function getChannelById($id, $optional_params = [], $part = ['id', 'snippet', 'contentDetails', 'statistics'])
    {
        $api_url = $this->getApi('channels.list');
        $params = [
            'id' => is_array($id) ? implode(',', $id) : $id,
            'part' => implode(',', $part),
        ];

        $params = array_merge($params, $optional_params);

        $api_data = $this->apiGet($api_url, $params);

        if (is_array($id)) {
            return $this->decodeMultiple($api_data);
        }

        return $this->decodeSingle($api_data);
    }

    /**
     * Get the channel object by supplying the URL of the channel page
     *
     * @param  string $youtube_url
     * @throws \Exception
     * @return object Channel object
     */
    public function getChannelFromURL($youtube_url)
    {
        if (strpos($youtube_url, 'youtube.com') === false) {
            throw new \Exception('The supplied URL does not look like a Youtube URL');
        }

        $path = static::parseUrlPath($youtube_url);

        if (strpos($path, '/channel') === 0) {
            $segments = explode('/', $path);
            $channel_id = $segments[count($segments) - 1];
            return $this->getChannelById($channel_id);
        } else if (strpos($path, '/user') === 0) {
            $segments = explode('/', $path);
            $username = $segments[count($segments) - 1];
            return $this->getChannelByName($username);
        }

        throw new \Exception('The supplied URL does not look like a Youtube Channel URL');
    }

    /**
     * @param string $channel_id
     * @param array $optional_params
     * @param array $part
     * @return array
     * @throws \Exception
     */
    public function getPlaylistsByChannelId($channel_id, $optional_params = [], $part = ['id', 'snippet', 'status'])
    {
        $api_url = $this->getApi('playlists.list');
        $params = [
            'channelId' => $channel_id,
            'part' => implode(',', $part)
        ];

        $params = array_merge($params, $optional_params);

        $api_data = $this->apiGet($api_url, $params);

        $result = ['results' => $this->decodeList($api_data)];
        $result['info']['totalResults'] =  (isset($this->page_info['totalResults']) ? $this->page_info['totalResults'] : 0);
        $result['info']['nextPageToken'] = (isset($this->page_info['nextPageToken']) ? $this->page_info['nextPageToken'] : false);
        $result['info']['prevPageToken'] = (isset($this->page_info['prevPageToken']) ? $this->page_info['prevPageToken'] : false);

        return $result;
    }

    /**
     * @param $id
     * @param $part
     * @return \StdClass
     * @throws \Exception
     */
    public function getPlaylistById($id, $part = ['id', 'snippet', 'status'])
    {
        $api_url = $this->getApi('playlists.list');
        $params = [
            'id' => is_array($id)? implode(',', $id) : $id,
            'part' => implode(',', $part),
        ];
        $api_data = $this->apiGet($api_url, $params);

        if (is_array($id)) {
            return $this->decodeMultiple($api_data);
        }

        return $this->decodeSingle($api_data);
    }

    /**
     * @param string $id
     * @param string $pageToken
     * @param integer $max_results
     * @param array $part
     * @return array
     * @throws \Exception
     */
    public function getPlaylistItemsByPlaylistId($id, $pageToken = '', $max_results = 50, $part = ['id', 'snippet', 'contentDetails', 'status'])
    {
        $api_url = $this->getApi('playlistItems.list');
        $params = [
            'playlistId' => $id,
            'part' => implode(',', $part),
            'maxResults' => $max_results,
        ];

        // Pass page token if it is given, an empty string won't change the api response
        $params['pageToken'] = $pageToken;

        $api_data = $this->apiGet($api_url, $params);
        $result = ['results' => $this->decodeList($api_data)];
        $result['info']['totalResults'] =  (isset($this->page_info['totalResults']) ? $this->page_info['totalResults'] : 0);
        $result['info']['nextPageToken'] = (isset($this->page_info['nextPageToken']) ? $this->page_info['nextPageToken'] : false);
        $result['info']['prevPageToken'] = (isset($this->page_info['prevPageToken']) ? $this->page_info['prevPageToken'] : false);

        return $result;
    }

    /**
     * @param $id
     * @param array $part
     * @param integer $max_results
     * @param $page_info
     * @param $pageToken
     * @return array
     * @throws \Exception
     */
    public function getActivitiesByChannelId($id, $part = ['id', 'snippet', 'contentDetails'], $max_results = 5, $page_info = false, $pageToken = '')
    {
        if (empty($id)) {
            throw new \InvalidArgumentException('A channel id must be supplied');
        }
        $api_url = $this->getApi('activities');
        $params = [
            'channelId' => $id,
            'part' => implode(',', $part),
            'maxResults' => $max_results,
            'pageToken' => $pageToken,
        ];
        $api_data = $this->apiGet($api_url, $params);

        if ($page_info) {
            return [
                'results' => $this->decodeList($api_data),
                'info' => $this->page_info,
            ];
        } else {
            return $this->decodeList($api_data);
        }
    }

    /**
     * @param  string $id
     * @param  integer $max_results
     * @param  array $part
     * @return array
     * @throws \Exception
     */
    public function getRelatedVideos($id, $max_results = 5, $part = ['id', 'snippet'])
    {
        if (empty($id)) {
            throw new \InvalidArgumentException('A video id must be supplied');
        }
        $api_url = $this->getApi('search.list');
        $params = [
            'type' => 'video',
            'relatedToVideoId' => $id,
            'part' => implode(',', $part),
            'maxResults' => $max_results,
        ];
        $api_data = $this->apiGet($api_url, $params);

        return $this->decodeList($api_data);
    }

    /**
     * Parse a youtube URL to get the youtube Vid.
     * Support both full URL (www.youtube.com) and short URL (youtu.be)
     *
     * @param  string $youtube_url
     * @throws \Exception
     * @return string Video Id
     */
    public static function parseVidFromURL($youtube_url)
    {
        if (strpos($youtube_url, 'youtube.com')) {
            if (strpos($youtube_url, 'embed')) {
                $path = static::parseUrlPath($youtube_url);
                $vid = substr($path, 7);
                return $vid;
            } else {
                $params = static::parseUrlQuery($youtube_url);
                return $params['v'];
            }
        } else if (strpos($youtube_url, 'youtu.be')) {
            $path = static::parseUrlPath($youtube_url);
            return substr($path, 1);
        }

        throw new \Exception('The supplied URL does not look like a Youtube URL');
    }

    /**
     * @param string $video_id       Instructs the API to return comment threads containing comments about the specified channel. (The response will not include comments left on videos that the channel uploaded.)
     * @param integer $max_results   Specifies the maximum number of items that should be returned in the result set. Acceptable values are 1 to 100, inclusive. The default value is 20.
     * @param string $order         Specifies the order in which the API response should list comment threads. Valid values are: time, relevance.
     * @param array $part           Specifies a list of one or more commentThread resource properties that the API response will include.
     * @param bool $page_info        Add page info to returned array.
     * @return array
     * @throws \Exception
     */
    public function getCommentThreadsByVideoId($video_id = null, $max_results = 20, $order = null, $part = ['id', 'replies', 'snippet'], $page_info = false) {

        return $this->getCommentThreads(null, null, $video_id, $max_results, $order, $part, $page_info);
    }

    /**
     * @param string $channel_id     Instructs the API to return comment threads containing comments about the specified channel. (The response will not include comments left on videos that the channel uploaded.)
     * @param string $id            Specifies a comma-separated list of comment thread IDs for the resources that should be retrieved.
     * @param string $video_id       Instructs the API to return comment threads containing comments about the specified channel. (The response will not include comments left on videos that the channel uploaded.)
     * @param integer $max_results   Specifies the maximum number of items that should be returned in the result set. Acceptable values are 1 to 100, inclusive. The default value is 20.
     * @param string $order         Specifies the order in which the API response should list comment threads. Valid values are: time, relevance.
     * @param array $part           Specifies a list of one or more commentThread resource properties that the API response will include.
     * @param bool $page_info        Add page info to returned array.
     * @return array
     * @throws \Exception
     */
    public function getCommentThreads($channel_id = null, $id = null, $video_id = null, $max_results = 20, $order = null, $part = ['id', 'replies', 'snippet'], $page_info = false)
    {
        $api_url = $this->getApi('commentThreads.list');

        $params = array_filter([
            'channelId' => $channel_id,
            'id' => $id,
            'videoId' => $video_id,
            'maxResults' => $max_results,
            'part' => implode(',', $part),
            'order' => $order,
        ]);

        $api_data = $this->apiGet($api_url, $params);

        if ($page_info) {
            return [
                'results' => $this->decodeList($api_data),
                'info' => $this->page_info,
            ];
        } else {
            return $this->decodeList($api_data);
        }
    }

    /**
     * @param $setting
     * @return Youtube
     */
    protected function useHttpHost($setting)
    {
        $this->config['use-http-host'] = !!$setting;

        return $this;
    }

    /**
     * @param $name
     * @return mixed
     */
    protected function getApi($name)
    {
        return $this->apis[$name];
    }

    /**
     * Decode the response from youtube, extract the single resource object.
     * (Don't use this to decode the response containing list of objects)
     *
     * @param  string $api_data the api response from youtube
     * @throws \Exception
     * @return \StdClass  an Youtube resource object
     */
    protected function decodeSingle(&$api_data)
    {
        $resObj = json_decode($api_data);

        if (isset($resObj->error)) {
            $msg = "Error " . $resObj->error->code . " " . $resObj->error->message;
            if (isset($resObj->error->errors[0])) {
                $msg .= " : " . $resObj->error->errors[0]->reason;
            }

            throw new \Exception($msg);
        } else {
            $itemsArray = $resObj->items;
            if (!is_array($itemsArray) || count($itemsArray) == 0) {
                return false;
            } else {
                return $itemsArray[0];
            }
        }
    }

    /**
     * Decode the response from youtube, extract the multiple resource object.
     *
     * @param  string $api_data the api response from youtube
     * @throws \Exception
     * @return \StdClass  an Youtube resource object
     */
    protected function decodeMultiple(&$api_data)
    {
        $resObj = json_decode($api_data);
        if (isset($resObj->error)) {
            $msg = "Error " . $resObj->error->code . " " . $resObj->error->message;
            if (isset($resObj->error->errors[0])) {
                $msg .= " : " . $resObj->error->errors[0]->reason;
            }

            throw new \Exception($msg);
        } else {
            $itemsArray = $resObj->items;
            if (!is_array($itemsArray)) {
                return false;
            } else {
                return $itemsArray;
            }
        }
    }

    /**
     * Decode the response from youtube, extract the list of resource objects
     *
     * @param  string $api_data response string from youtube
     * @throws \Exception
     * @return array Array of StdClass objects
     */
    protected function decodeList(&$api_data)
    {
        $resObj = json_decode($api_data);

        if (isset($resObj->error)) {
            $msg = "Error " . $resObj->error->code . " " . $resObj->error->message;
            if (isset($resObj->error->errors[0])) {
                $msg .= " : " . $resObj->error->errors[0]->reason;
            }

            throw new \Exception($msg);
        } else {
            $this->page_info = [
                'resultsPerPage' => $resObj->pageInfo->resultsPerPage,
                'totalResults' => $resObj->pageInfo->totalResults,
                'kind' => $resObj->kind,
                'etag' => $resObj->etag,
                'prevPageToken' => null,
                'nextPageToken' => null,
            ];

            if (isset($resObj->prevPageToken)) {
                $this->page_info['prevPageToken'] = $resObj->prevPageToken;
            }

            if (isset($resObj->nextPageToken)) {
                $this->page_info['nextPageToken'] = $resObj->nextPageToken;
            }

            $itemsArray = $resObj->items;
            if (!is_array($itemsArray) || count($itemsArray) == 0) {
                return false;
            } else {
                return $itemsArray;
            }
        }
    }

    /**
     * Using CURL to issue a GET request
     *
     * @param $url
     * @param $params
     * @return mixed
     * @throws \Exception
     */
    protected function apiGet($url, $params)
    {
        //set the youtube key
        $params['key'] = $this->api_key;

        //boilerplates for CURL
        $tuCurl = curl_init();

        if (isset($_SERVER['HTTP_HOST']) && $this->config['use-http-host']) {
            curl_setopt($tuCurl, CURLOPT_HEADER, array('Referer' => $_SERVER['HTTP_HOST']));
        }

        curl_setopt($tuCurl, CURLOPT_URL, $url . (strpos($url, '?') === false ? '?' : '') . http_build_query($params));
        if (strpos($url, 'https') === false) {
            curl_setopt($tuCurl, CURLOPT_PORT, 80);
        } else {
            curl_setopt($tuCurl, CURLOPT_PORT, 443);
        }

        curl_setopt($tuCurl, CURLOPT_RETURNTRANSFER, 1);
        $tuData = curl_exec($tuCurl);
        if (curl_errno($tuCurl)) {
            throw new \Exception('Curl Error : ' . curl_error($tuCurl));
        }

        return $tuData;
    }

    /**
     * Parse the input url string and return just the path part
     *
     * @param  string $url the URL
     * @return string      the path string
     */
    protected static function parseUrlPath($url)
    {
        $array = parse_url($url);

        return $array['path'];
    }

    /**
     * Parse the input url string and return an array of query params
     *
     * @param  string $url the URL
     * @return array      array of query params
     */
    protected static function parseUrlQuery($url)
    {
        $array = parse_url($url);
        $query = $array['query'];

        $queryParts = explode('&', $query);

        $params = [];
        foreach ($queryParts as $param) {
            $item = explode('=', $param);
            $params[$item[0]] = empty($item[1]) ? '' : $item[1];
        }

        return $params;
    }
}
