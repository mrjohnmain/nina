<?php

namespace MrJohnMain\Nina\Traits;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Contentable {

    /*
     * Parse content, escaping it when the model holds untrusted plain text
     * @param string $text The text
     * @param boolean [$use_br=true] Include linebreaks
     * @return string
     */
    protected function parseContent($text, $use_br = true) {
        $method = $this->plain_text_content ?? false ? 'parsePlainText' : 'parse';

        return \MrJohnMain\Nina\Library\Util::$method($text, $use_br);
    }

    /*
     * Clean HTML on its way to the database, unless it will be escaped when shown
     * @param string|null $value The value
     * @return string|null
     */
    protected function cleanContent($value) {
        return $this->plain_text_content ?? false ? $value : \MrJohnMain\Nina\Library\Html::sanitise($value);
    }

    public function setContentAttribute($value) {
        $this->attributes['content'] = $this->cleanContent($value);
    }

    public function setContent2Attribute($value) {
        $this->attributes['content_2'] = $this->cleanContent($value);
    }

    public function setContent3Attribute($value) {
        $this->attributes['content_3'] = $this->cleanContent($value);
    }

    public function setContent4Attribute($value) {
        $this->attributes['content_4'] = $this->cleanContent($value);
    }

    public function setAbstractAttribute($value) {
        $this->attributes['abstract'] = $this->cleanContent($value);
    }

    /*
     * Parsed content
     * @return string
     */
    public function getContentParsedAttribute() {
        return $this->parseContent($this->content ?: $this->abstract);
    }

    /*
     * Parsed content 1
     * @return string
     */
    public function getContent1ParsedAttribute() {
        return $this->parseContent($this->content ?: $this->abstract);
    }

    /*
     * Parsed content 2
     * @return string
     */
    public function getContent2ParsedAttribute() {
        return $this->parseContent($this->content_2 ?: $this->content);
    }

    /*
     * Parsed content 3
     * @return string
     */
    public function getContent3ParsedAttribute() {
        return $this->parseContent($this->content_3 ?: $this->content);
    }

    /*
     * Parsed content 4
     * @return string
     */
    public function getContent4ParsedAttribute() {
        return $this->parseContent($this->content_4 ?: $this->content);
    }

    /*
     * Parsed abstract
     * @return string
     */
    public function getAbstractParsedAttribute() {
        return $this->parseContent($this->abstract ?: $this->content);
    }

    /*
     * Parsed content slim
     * @return string
     */
    public function getContentParsedSlimAttribute() {
        return $this->parseContent($this->content ?: $this->abstract, false);
    }

    /*
     * Parsed second, third and fourth sections slim, without the line breaks that would break up HTML such as tables
     * @return string
     */
    public function getContent2ParsedSlimAttribute() {
        return $this->parseContent($this->content_2 ?: $this->content, false);
    }

    public function getContent3ParsedSlimAttribute() {
        return $this->parseContent($this->content_3 ?: $this->content, false);
    }

    public function getContent4ParsedSlimAttribute() {
        return $this->parseContent($this->content_4 ?: $this->content, false);
    }

    /*
     * Parsed abstract slim
     * @return string
     */
    public function getAbstractParsedSlimAttribute() {
        return $this->parseContent($this->abstract ?: $this->content, false);
    }
}
