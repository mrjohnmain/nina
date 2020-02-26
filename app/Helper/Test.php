<?php

namespace App\Helper;

class Test
{
    protected static $shapes = [
        'rectangle' => [
            'red' => [
                [50, 155, 250, 205, 5, true]
            ],
            'green' => [
            ],
            'blue' => [
            ],
            'black' => [
                [50, 50, 250, 150, 5, false]
            ],
        ],
        'line' => [
            'red' => [
                [50, 45, 250, 45, 5, false]
            ],
            'green' => [
                [50, 50, 250, 150, 5, false],
                [50, 210, 250, 210, 5, false]
            ],
            'blue' => [
                [45, 50, 45, 150, 5, false],
                [50, 155, 100, 205, 5, false]
            ],
            'black' => [
            ],
        ],
        'circle' => [
            'red' => [
            ],
            'green' => [
            ],
            'blue' => [
                [150, 180, 175, 205, 5, false]
            ],
            'black' => [
            ],
        ],
    ];

    public static function design() {

        if($design = \App\Design::where('test', true)->first())
            return $design;

        $design = \App\Design::create(['name' => 'System Test', 'test' => true, 'width' => 300, 'height' => 300, 'active' => true]);

        $layers = [
            'blue' => $design->layers()->create(['name' => 'Test Layer 1', 'color' => '#0000ff', 'active' => true]),
            'black' => $design->layers()->create(['name' => 'Test Layer 2', 'color' => '#000000', 'active' => true]),
            'red' => $design->layers()->create(['name' => 'Test Layer 3', 'color' => '#ff0000', 'active' => true]),
            'green' => $design->layers()->create(['name' => 'Test Layer 4', 'color' => '#00ff00', 'active' => true])
        ];

        foreach(self::$shapes as $type => $colors) {

            foreach($colors as $color => $shapes) {
                foreach ($shapes as $shape) {
                    $layers[$color]->shapes()->create(['type' => $type, 'start_x' => $shape[0], 'start_y' => $shape[1], 'end_x' => $shape[2], 'end_y' => $shape[3], 'width' => $shape[4], 'fill' => $shape[5], 'additive' => true]);
                }
            }
        }

        return $design;
    }

    public static function imageRendered() {
        return self::design()->generatePreview(false);
    }

    public static function imageClean() {

        $image = imagecreatetruecolor(400, 400);

        $background = imagecolorallocate($image, 255, 255, 255);
        imagefill($image, 0, 0, $background);

        $colors = [
            'black' => imagecolorallocate($image, 0, 0, 0),
            'red' => imagecolorallocate($image, 255, 0, 0),
            'green' => imagecolorallocate($image, 0, 255, 0),
            'blue' => imagecolorallocate($image, 0, 0, 255)
        ];

        foreach(self::$shapes as $type => $color_groups) {

            foreach($color_groups as $color => $shapes) {
                foreach ($shapes as $shape) {
                    imagesetthickness($image, 1);

                    switch($type) {
                        case 'rectangle':
                            if($shape[5])
                                imagefilledrectangle($image, $shape[0], $shape[1], $shape[2], $shape[3], $colors[$color]);
                            else {
                                
                                imagesetthickness($image, $shape[4]);
                                imagerectangle($image, $shape[0], $shape[1], $shape[2], $shape[3], $colors[$color]);
                            }

                            break;

                        case 'circle':

                            $width = min($shape[2] - $shape[0], 1);
                            $height = max($shape[3] - $shape[1], 1);

                            $total_length = ceil(sqrt(($width * $width) + ($height * $height)));

                            $diameter = $total_length * 2;

                            if($shape[5]) 
                                imagefilledarc($image, $shape[0], $shape[1], $diameter, $diameter,  0, 360, $colors[$color], IMG_ARC_PIE);
                            else {
                                imagesetthickness($image, $shape[4]);
                                imagearc($image, $shape[0], $shape[1], $diameter, $diameter, 0, 360, $colors[$color]);
                            }

                            break;

                        case 'line':
                            imagesetthickness($image, $shape[4]);
                            imageline($image, $shape[0], $shape[1], $shape[2], $shape[3], $colors[$color]);

                            break;
                    }
                }
            }
        }

        return $image;
    }
}
