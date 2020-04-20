<?php namespace MrJohnMain\Nina\Traits;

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
        return \MrJohnMain\Nina\Library\Util::parse($this->content);
    }
}
