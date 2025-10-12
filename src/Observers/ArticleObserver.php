<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Article;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class ArticleObserver
{
    /**
     * Handle the "saving" event.
     *
     * @param  \MrJohnMain\Nina\Models\Article  $article
     * @return void
     */
    public function saving(Article $article)
    {
        if(!request()->admin && !app()->runningInConsole()) {
            return;
        }

        while(!$article->reference || (!$article->exists && Article::findByReference($article->reference))) {
            $article->reference = substr(md5(mt_rand()), 0, 8);
        }
    }
}
