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

    /*
     * Parsed abstract
     * @return string
     */
    public function getAbstractParsedAttribute() {
        return \MrJohnMain\Nina\Library\Util::parse($this->abstract ?: $this->content);
    }

    /*
     * Parsed content slim
     * @return string
     */
    public function getContentParsedSlimAttribute() {
        return \MrJohnMain\Nina\Library\Util::parse($this->content ?: $this->abstract, false);
    }

    /*
     * Parsed abstract slim
     * @return string
     */
    public function getAbstractParsedSlimAttribute() {
        return \MrJohnMain\Nina\Library\Util::parse($this->abstract ?: $this->content, false);
    }
}
