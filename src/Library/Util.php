<?php
namespace MrJohnMain\Nina\Library;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Util {

    /**
     * Find and parse sidebar text
     * @param string $reference The reference
     * @return string
     */
    public static function sidebar($reference) {
        return self::parse(__('sidebar.' . $reference));
    }

    /**
     * Parse text written by someone who is not trusted to write HTML
     * @param string $text The text
     * @param boolean [$use_br=true] Include linebreaks
     * @return string
     */
    public static function parsePlainText($text, $use_br = true) {
        return self::parse(str_replace('&#039;', "'", e((string) $text)), $use_br);
    }

    /**
     * Parse the indents, formatting and linebreaks within a piece of text
     * @param string $text The text
     * @param boolean [$use_br=true] Include linebreaks
     * @return string
     */
    public static function parse($text, $use_br = true) {
        // Rich text is already laid out, and line breaks between its tags would break up tables and add space
        $rich = preg_match('/<(?:p|div|table|ul|ol|h[1-6]|blockquote|pre)[\s>]/i', (string) $text);

        $pattern = '/\|\|\|([^\|\n\r$]+)(\n|\r|$)/i';
        $replace = '<ul><li class="indent_three">$1</li></ul>';
        $text = preg_replace($pattern, $replace, $text);
        
        $pattern = '/\|\|([^\|\n\r$]+)(\n|\r|$)/i';
        $replace = '<ul><li class="indent_two">$1</li></ul>';
        $text = preg_replace($pattern, $replace, $text);
    
        $pattern = '/\|([^\|\n\r$]+)(\n|\r|$)/i';
        $replace = '<ul><li class="indent_one">$1</li></ul>';
        $text = preg_replace($pattern, $replace, $text);

        $pattern = '/\*\*([^\*]+)\*\*/i';
        $replace = '<strong>$1</strong>';
        $text = preg_replace($pattern, $replace, $text);

        $text = str_replace('&#39;&#39;', "''", $text);

        $pattern = '/\'\'([^\']+)\'\'/i';
        $replace = '<i>$1</i>';
        $text = preg_replace($pattern, $replace, $text);

        $pattern = '/\+\+([^\']+)\+\+/i';
        $replace = '<span style="font-size: 150%;">$1</span>';
        $text = preg_replace($pattern, $replace, $text);

        $pattern = '/\_\_([^\']+)\_\_/i';
        $replace = '<span style="text-decoration: underline;">$1</span>';
        $text = preg_replace($pattern, $replace, $text);

        $pattern = '/\-\-\-/i';
        $replace = '<hr />';
        $text = preg_replace($pattern, $replace, $text);

        if($rich) {
            return self::parseUrl($text);
        }

        if($use_br) {
            //replace multiple BRs in a row with a single
            $text = preg_replace('/(\\r\\n\s*){2,}/i', "\r\n", $text);
            return nl2br(self::parseUrl($text));
        }

        $text = preg_replace('/(\<br\s?\/\>)?/i', '', $text);

        return self::parseUrl($text);
    }

    /**
     * Format a telephone number giving international prefix
     * @param string $telephone The telephone number
     * @return string|false
     */
    public static function formatTelephone($telephone) {
        $telephone = preg_replace('/[^0-9\+]/', '', $telephone);

        if(preg_match('/^\+44[0-9]{9,11}$/', $telephone)) {
            return $telephone;
        }

        if(preg_match('/^0[0-9]{9,11}$/', $telephone)) {
            return '+44' . substr($telephone, 1);
        }

        if(in_array(strlen($telephone), [10, 11])) {
            return '+44' . $telephone;
        }

        return false;
    }

    /**
     * Parse the URLs within a piece of text
     * @param string $text The text
     * @param string|false [$link_name=false] The name to insert into the link
     * @param boolean [$target_new=true] Target a new window
     * @return string
     */
    public static function parseUrl($text, $link_name = false, $target_new = true) {

        $pattern = '/(((ht|f)tp(s?):\/{2})(www\.)?([a-z][-\w]+\.[a-z][-\w\.]+)+\w(:\d+)?(\/([-\w\/_\.]*(\?\S+)?)?)*)/i';

        //We get into trouble if we start matching URLs within tags!
        $match_text = preg_replace('/\<.*?\>/', '', $text);

        if(preg_match_all($pattern, $match_text, $matches)) {

            foreach($matches[0] as $index => $match) {
                //$matches[2] is the http:// part
                $url = $matches[2][$index] ? $match : 'http://' . $match;

                $replace_link_name = ($link_name) ? $link_name : $match;

                $replace = ($target_new) ? '<a class="1" href="' . $url . '" target="_blank" title="Go to ' . $replace_link_name . '">' . $replace_link_name . '</a>' : '<a class="2" href="' . $url . '">' . $replace_link_name . '</a>';

                $text = str_replace($match, $replace, $text);
            }
        }
        
        return $text;
    }

    /*
     * Generate random string
     * @param integer [$length=10] Length
     * @return string
     */
    public static function randomString($length = 10) {
        $text_characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numeric_characters = '0123456789';

        $random_string = '';

        for ($i = 0; $i < $length / 2; $i++) {
            $random_string .= $text_characters[rand(0, strlen($text_characters) - 1)];
            $random_string .= $numeric_characters[rand(0, strlen($numeric_characters) - 1)];
        }

        return $random_string;
    }
}