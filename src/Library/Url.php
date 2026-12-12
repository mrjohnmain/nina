<?php
namespace MrJohnMain\Nina\Library;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Url {

    /**
     * Generate URL
     * @param string $url The URL
     * @param string $code The code
     * @return \MrJohnMain\Nina\Models\Url|false
     */
    public static function generate($url, $code) {

        if($code && \MrJohnMain\Nina\Models\Url::findByCode($code)) {
            return false;
        }

        return \MrJohnMain\Nina\Models\Url::create(['url' => $url, 'code' => $code]);
    }

    /**
     * Generate URL from model
     * @param \MrJohnMain\Nina\Models\Base $model Model
     * @param string [$url=false] The URL
     * @return \MrJohnMain\Nina\Models\Url|false
     */
    public static function generateFromModel($model, $url = false) {

        try {
            if(!$url)
                $url = route($model->type . '.show', $model->id);
        }
        catch (\Throwable $t) {
            return false;
        }

        return $model->urls()->create(['url' => $url]);
    }
}