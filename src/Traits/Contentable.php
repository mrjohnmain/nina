<?php

namespace MrJohnMain\Nina\Traits;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Contentable {

    /*
     * Parsed content
     * @return string
     */
    public function getContentParsedAttribute() {
        return \MrJohnMain\Nina\Library\Util::parse($this->content ?: $this->abstract);
    }
}
