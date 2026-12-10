<?php

namespace MrJohnMain\Nina\Library;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Html {

    protected const NO_LENGTH_LIMIT = -1;

    /**
     * The sanitiser encodes these too, which breaks the shortcuts read by Util::parse
     */
    protected const HARMLESS_ENTITIES = ['&#039;' => "'", '&#43;' => '+', '&#61;' => '=', '&#64;' => '@'];

    /**
     * Remove anything that can run in a browser from rich text, keeping its formatting
     * @param string|null $html The HTML
     * @return string|null
     */
    public static function sanitise($html) {
        // Without a tag there is nothing to remove, and plain text should stay exactly as written
        if(!str_contains((string) $html, '<') || !config('nina.content.sanitise', true)) {
            return $html;
        }

        $sanitised = (new HtmlSanitizer(
            (new HtmlSanitizerConfig())
                ->allowSafeElements()
                ->allowElement('iframe', ['src', 'width', 'height', 'title', 'allow', 'allowfullscreen', 'frameborder', 'loading'])
                ->allowAttribute('class', '*')
                ->allowAttribute('style', '*')
                ->allowLinkSchemes(['http', 'https', 'mailto', 'tel'])
                ->allowMediaSchemes(['http', 'https'])
                ->allowRelativeLinks()
                ->allowRelativeMedias()
                ->withMaxInputLength(self::NO_LENGTH_LIMIT)
        ))->sanitize($html);

        return strtr($sanitised, self::HARMLESS_ENTITIES);
    }
}
