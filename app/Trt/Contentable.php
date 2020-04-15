<?php namespace App\Trt;

/**
 * @package Ecom
 * @author John Main <john@johnmain.co.uk>
 */
trait Contentable {

    /*
     * Parsed content
     * @return string
     */
    public function getContentParsedAttribute() {
        return \App\Library\Util::parse($this->content);
    }
}
