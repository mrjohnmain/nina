
<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class ArticleTag extends Base
{
    /*
     * Article relationship
     */
    public function article() {
        return $this->belongsTo(Article::class);
    }
}
