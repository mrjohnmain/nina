<?php

namespace MrJohnMain\Nina\Library;

use Illuminate\Support\Str;
use Jenssegers\Agent\Agent;
use MrJohnMain\Nina\Models\LogVisit;

/**
 * Records which pages are looked at, who by and how they found them, without setting a cookie.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Visits
{
    /** The kinds of place people come from */
    public const SOURCES = [
        'direct' => 'Typed in, bookmarked or not known',
        'search' => 'Search engines',
        'assistant' => 'AI assistants',
        'social' => 'Social media',
        'email' => 'Email',
        'campaign' => 'Campaigns',
        'referral' => 'Other sites',
    ];

    /** Hosts and telephone apps of each, in the order to try them, as some are within others */
    protected const HOSTS = [
        'email' => '/(^|\.)(mail\.google\.com|mail\.yahoo\.com|mail\.proton\.me|mail\.aol\.com|outlook\.(live|office|office365)\.com|com\.google\.android\.gm|com\.microsoft\.office\.outlook|(mailchi\.mp|list-manage\.com))$/',
        'assistant' => '/(^|\.)(chatgpt\.com|chat\.openai\.com|openai|claude\.ai|perplexity(\.ai)?|gemini\.google\.com|copilot\.microsoft\.com|copilot\.com|meta\.ai|grok\.com|chat\.deepseek\.com|chat\.mistral\.ai|you\.com|phind\.com)$/',
        // Only Google's own front pages, as it has much else, such as documents that link here
        'search' => '/^((www|m|images|news|cse)\.)?google\.[a-z.]{2,6}$|^((www|m)\.)?(yandex\.[a-z.]{2,6}|baidu\.com)$|(^|\.)(bing\.com|duckduckgo\.com|search\.yahoo\.com|search\.yahoo\.co\.jp|ecosia\.org|qwant\.com|startpage\.com|search\.brave\.com|ya\.ru|search\.naver\.com|seznam\.cz|search\.aol\.(com|co\.uk)|ask\.com|sogou\.com|mojeek\.com|kagi\.com|swisscows\.com|dogpile\.com|lycos\.[a-z.]{2,6}|presearch\.com|com\.google\.android\.googlequicksearchbox|com\.duckduckgo\.mobile\.android)$/',
        'social' => '/(^|\.)(facebook\.com|fb\.me|messenger\.com|instagram\.com|threads\.(net|com)|x\.com|twitter\.com|t\.co|linkedin\.com|lnkd\.in|pinterest\.[a-z.]{2,6}|pin\.it|reddit\.com|youtube\.com|youtu\.be|tiktok\.com|bsky\.app|mastodon\.(social|online)|tumblr\.com|snapchat\.com|nextdoor\.(com|co\.uk)|whatsapp\.com|t\.me|discord\.com|com\.(facebook\.katana|instagram\.android|twitter\.android|linkedin\.android|reddit\.frontpage|pinterest)|org\.telegram\.messenger)$/',
    ];

    /**
     * What other sites add to the addresses they send people to, with where it means they came from. Apps
     * often say nothing else, as they open links without a referrer. Those that are paid for have a name
     */
    protected const MARKS = [
        'gclid' => ['campaign', 'google.com', 'Google Ads'],
        'gbraid' => ['campaign', 'google.com', 'Google Ads'],
        'wbraid' => ['campaign', 'google.com', 'Google Ads'],
        'msclkid' => ['campaign', 'bing.com', 'Microsoft Ads'],
        'srsltid' => ['search', 'google.com', null],
        'fbclid' => ['social', 'facebook.com', null],
        'igshid' => ['social', 'instagram.com', null],
        'igsh' => ['social', 'instagram.com', null],
        'ttclid' => ['social', 'tiktok.com', null],
        'twclid' => ['social', 'x.com', null],
        'li_fat_id' => ['social', 'linkedin.com', null],
        'epik' => ['social', 'pinterest.com', null],
        'mc_cid' => ['email', 'mailchimp.com', null],
        '_hsenc' => ['email', 'hubspot.com', null],
    ];

    /** What search engines call what was searched for, on the few occasions they say */
    protected const TERM_PARAMETERS = ['q', 'query', 'p', 'text', 'wd', 'word', 'keyword', 'searchfor'];

    /** Parts of a site for telephones, or for leaving it, which are still the same site */
    protected const SUBDOMAINS = '/^(www|m|l|lm|mobile|amp|out|old|go)\./';

    /** Names of route parameters that are secrets */
    protected const SECRET_PARAMETERS = ['token', 'hash'];

    protected const LONGEST = 191;

    protected const LONGEST_URL = 500;

    /**
     * Record a request, if it was a person looking at a page
     * @param \Illuminate\Http\Request $request Request
     * @param \Symfony\Component\HttpFoundation\Response $response What it was answered with
     * @return \MrJohnMain\Nina\Models\LogVisit|null
     */
    public static function record($request, $response) {
        if(!Component::enabled('visits') || !self::isPage($request, $response)) {
            return null;
        }

        $agent = new Agent();
        $agent->setUserAgent($request->userAgent());

        if($agent->isRobot()) {
            return null;
        }

        $referrer = parse_url((string) $request->headers->get('referer')) ?: [];
        $host = Str::lower($referrer['host'] ?? '');
        $own = preg_replace('/^www\./', '', $host) === preg_replace('/^www\./', '', Str::lower($request->getHost()));
        // Back from paying or logging in is not another arrival
        $internal = $own || Str::is(config('nina.visits.returning-from', []), $host);
        $found = $response->getStatusCode() === 200;

        // Without a link that led there, it is most likely something guessing at addresses
        if(!$found && !$host) {
            return null;
        }

        $arrival = $internal ? ['source' => null, 'referrer' => null, 'campaign' => null, 'search_term' => null] : self::arrival($request, $referrer, $host);

        // Which page has a broken link
        if($own && !$found && !self::isPrivate(ltrim($referrer['path'] ?? '', '/'))) {
            $arrival['referrer'] = $referrer['path'] ?? '/';
        }

        return LogVisit::create([
            'user_id' => $request->hasSession() ? $request->user()?->id : null,
            'visitor' => self::visitor($request),
            'ip' => $request->ip(),
            'path' => self::shorten('/' . ltrim($request->decodedPath(), '/')),
            'found' => $found,
            'entry' => !$internal,
            // Without what follows a question mark, which on some sites is private
            'referrer_url' => $internal || !$host ? null : self::shorten(($referrer['scheme'] ?? 'https') . '://' . $host . ($referrer['path'] ?? '/'), self::LONGEST_URL),
            'device' => $agent->isTablet() ? 'Tablet' : ($agent->isMobile() ? 'Phone' : 'Computer'),
            'browser' => self::shorten($agent->browser() ?: null, 50),
            'platform' => self::shorten($agent->platform() ?: null, 50),
        ] + array_map(fn($value) => self::shorten($value), $arrival));
    }

    /**
     * Everything that can be worked out about how someone arrived
     * @param \Illuminate\Http\Request $request Request
     * @param array $referrer The parts of the address that led here
     * @param string $host Its host, or empty
     * @return array A source from SOURCES, and the referrer, campaign and search_term, which can each be null
     */
    protected static function arrival($request, array $referrer, $host) {
        $named = Str::lower((string) self::query($request, 'utm_source'));
        $medium = Str::lower((string) self::query($request, 'utm_medium'));
        [$marked, $marked_host, $paid] = collect(self::MARKS)->first(fn($mark, $name) => self::query($request, $name) !== null, [null, null, null]);
        $campaign = self::query($request, 'utm_campaign') ?? $paid;

        $source = match(true) {
            // ChatGPT and others name themselves in this way, and nobody made a campaign of it
            !$campaign && self::sourceOf($named) !== null => self::sourceOf($named),
            in_array($medium, ['email', 'e-mail', 'newsletter']) => 'email',
            $campaign || $named !== '' => 'campaign',
            $host !== '' => self::sourceOf($host) ?? $marked ?? 'referral',
            default => $marked ?? 'direct',
        };

        return [
            'source' => $source,
            'referrer' => preg_replace(self::SUBDOMAINS, '', $host) ?: $marked_host ?? ($named ?: null),
            'campaign' => $campaign ?? ($source === 'campaign' ? $named : null),
            'search_term' => self::term($request, $referrer, self::sourceOf($host) === 'search'),
        ];
    }

    protected static function sourceOf($host) {
        return collect(self::HOSTS)->search(fn($pattern) => $host !== '' && preg_match($pattern, $host)) ?: null;
    }

    protected static function term($request, array $referrer, $searched) {
        parse_str($referrer['query'] ?? '', $query);
        $terms = $searched ? array_filter(array_replace(array_intersect_key(array_flip(self::TERM_PARAMETERS), $query), array_intersect_key($query, array_flip(self::TERM_PARAMETERS))), 'is_string') : [];
        $term = trim(self::query($request, 'utm_term') ?? (string) reset($terms));

        // Google's links have where they lead under the same name
        return $term === '' || preg_match('#^https?://#i', $term) ? null : Str::lower($term);
    }

    /** The same for one account everywhere, or for one browser at one address, so that people who come back are counted once */
    protected static function visitor($request) {
        $user = $request->hasSession() ? $request->user() : null;

        return substr(hash_hmac('sha256', $user ? 'user|' . $user->id : $request->ip() . '|' . $request->userAgent(), config('app.key')), 0, 32);
    }

    protected static function isPage($request, $response) {
        return $request->isMethod('GET')
            && in_array($response->getStatusCode(), [200, 404])
            && str_contains((string) $response->headers->get('Content-Type'), 'text/html')
            // Browsers send these with every page, and most other things do not
            && str_contains((string) $request->headers->get('Accept'), 'text/html') && $request->headers->get('Accept-Language')
            && in_array($request->headers->get('Sec-Fetch-Dest', 'document'), ['document'])
            && !$request->ajax()
            && !str_contains($request->headers->get('Sec-Purpose', $request->headers->get('Purpose', '')), 'prefetch')
            && !array_intersect(self::SECRET_PARAMETERS, array_keys($request->route()?->parameters() ?? []))
            && !self::isPrivate($request->decodedPath())
            // People who look after the site are not its visitors
            && !($request->hasSession() && $request->user()?->isAuthor());
    }

    protected static function isPrivate($path) {
        return Str::is(config('nina.visits.except', []), $path);
    }

    protected static function query($request, $name) {
        $value = $request->query($name);

        return is_string($value) && trim($value) !== '' ? trim($value) : null;
    }

    protected static function shorten($value, $length = self::LONGEST) {
        return $value === null || $value === '' ? null : mb_substr(mb_scrub($value), 0, $length);
    }
}
