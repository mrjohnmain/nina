<?php

namespace MrJohnMain\Nina\Library;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Page
{
    /*
     * Get templates
     * @return array
     */
    public static function templates() {
        return collect(config('nina.page.templates'))->mapWithKeys(fn($template_data, $key) => [$key => $template_data['name']]);
    }

    /*
     * Get section count
     * @param string [$reference=null] Reference
     * @return integer
     */
    public static function sectionCount($reference) {
        if($reference) {
            return config('nina.page.templates.' . $reference . '.sections', 1);
        }

        return 1;
    }

    /*
     * Template path
     * @param string [$reference=null] Reference
     * @return string
     */
    public static function templatePath($reference = null) {

        $paths = [];

        if($reference) {
            $paths = [
                'page.templates.' . $reference,
                'nina::page.templates.' . $reference
            ];
        }

        $paths[] = 'page.show';
        $paths[] = 'nina::page.show';

        foreach($paths as $path) {

            if(view()->exists($path)) {
                return $path;
            }
        }

        return false;
    }
}
