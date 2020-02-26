<?php

namespace App\Helper;

class Font
{


    /*
     * Font family list
     * @return array
     */
    public static function family() {
        return [
            'Arial-Regular' => 'Arial',
            'Arial-Bold' => 'Arial Bold',

            'Courier-New-Regular' => 'Courier New',
            'Courier-New-Bold' => 'Courier New Bold',
            'Helvetica-Regular' => 'Helvetica',
            'Helvetica-Bold' => 'Helvetica Bold',
            'Helvetica-Light' => 'Helvetica Light',
            'Verdana-Regular' => 'Verdana',
            'Verdana-Bold' => 'Verdana Bold',
            'AlexBrush-Regular' => 'AlexBrush',
            'Aller-Regular' => 'Aller',
            'Aller-Light' => 'Aller Light',
            'Aller-Bold' => 'Aller Bold',
            'CaviarDreams-Regular' => 'CaviarDreams',
            'CaviarDreams-Bold' =>'CaviarDreams Bold',
            'GreatVibes-Regular' => 'GreatVibes',
            'GrandHotel-Regular' => 'GrandHotel',
            'Lobster-Regular' =>'Lobster',
            'Pacifico' => 'Pacifico',
            'Lato-Regular' => 'Lato',
            'Lato-Light' => 'Lato Light',
            'Quicksand-Regular' => 'Quicksand',
            'Quicksand-Light' => 'Quicksand Light',
            'Quicksand-Bold' => 'Quicksand Bold',
            'Oswald-Regular' => 'Oswald',
            'Oswald-Light' =>'Oswald Light',
            'Oswald-Bold' => 'Oswald Bold',
            'OstrichSans-Medium' => 'OstrichSans',
            'OstrichSans-Light' => 'OstrichSans Light',
            'OstrichSans-Bold' => 'OstrichSans Bold',
            'Montserrat-Regular' => 'Montserrat',
            'Montserrat-Light' => 'Montserrat Light',
            'OpenSans-Regular' => 'OpenSans',
            'OpenSans-Light' => 'OpenSans Light',
            'OpenSans-Bold' => 'OpenSans Bold',
            'Roboto-Regular' => 'Roboto',
            'Roboto-Bold' => 'Roboto Bold',
            'Roboto-Thin' => 'Roboto Light',
            'Raleway-Regular' => 'Raleway',
            'Raleway-Thin' => 'Raleway Light',
            'Raleway-Bold' => 'Raleway Bold',
        ];

        //return ['Arial' => 'Arial', 'Helvetica' => 'Helvetica', 'Sans-Serif' => 'Sans-Serif', 'Verdana' => 'Verdana'];
    }

    /*
     * Font file for family
     * @return string
     */
    public static function file($font) {
        return strtolower($font) . '.ttf';
    }
}