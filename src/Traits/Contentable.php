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
     * Parsed content 1
     * @return string
     */
    public function getContent1ParsedAttribute() {
        return \MrJohnMain\Nina\Library\Util::parse($this->content ?: $this->abstract);
    }

    /*
     * Parsed content 2
     * @return string
     */
    public function getContent2ParsedAttribute() {
        return \MrJohnMain\Nina\Library\Util::parse($this->content_2 ?: $this->content);
    }

    /*
     * Parsed content 3
     * @return string
     */
    public function getContent3ParsedAttribute() {
        return \MrJohnMain\Nina\Library\Util::parse($this->content_3 ?: $this->content);
    }

    /*
     * Parsed content 4
     * @return string
     */
    public function getContent4ParsedAttribute() {
        return \MrJohnMain\Nina\Library\Util::parse($this->content_4 ?: $this->content);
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
