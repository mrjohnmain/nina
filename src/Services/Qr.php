<?php

namespace MrJohnMain\Nina\Services;

use BaconQrCode\Renderer\Color\Rgb;
use BaconQrCode\Renderer\Eye\SimpleCircleEye;
use BaconQrCode\Renderer\Eye\SquareEye;
use BaconQrCode\Renderer\Image\ImagickImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Module\DotsModule;
use BaconQrCode\Renderer\Module\RoundnessModule;
use BaconQrCode\Renderer\Module\SquareModule;
use BaconQrCode\Renderer\RendererStyle\EyeFill;
use BaconQrCode\Renderer\RendererStyle\Fill;
use BaconQrCode\Renderer\RendererStyle\Gradient;
use BaconQrCode\Renderer\RendererStyle\GradientType;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Qr {

    /** How much of the code's width a logo covers */
    private const LOGO_WIDTH = 0.2;

    /** How large dots and rounded corners are, from 0 to 1 */
    private const MODULE_SIZE = 0.5;

    protected $size;
    protected $margin;
    protected $style;
    protected $eye;
    protected $gradient = false;
    protected $logo;
    protected $url;

    public function __construct() {
        $this->size = config('nina.qr.size', 200);
        $this->margin = config('nina.qr.margin', 1);
        $this->style = config('nina.qr.style', 'square');
        $this->eye = config('nina.qr.eye', 'square');
    }

    public function setLogo() {
        $local_path = config('nina.qr.logo');

        $path = ($local_path && file_exists(base_path($local_path))) ? $local_path : '/public/vendor/mrjohnmain/nina/images/logo/qr.png';

        if(file_exists(base_path($path))) {
            $this->logo = base_path($path);
        }

        return $this;
    }

    public function setStyle($style) {
        $this->style = $style; // square, dot, and round
        return $this;
    }

    public function setEye($eye) {
        $this->eye = $eye; // circle and square
        return $this;
    }

    public function setMargin($margin) {
        $this->margin = $margin; //1-4
        return $this;
    }

    public function setSize($size) {
        $this->size = $size;
        return $this;
    }

    public function setGradient() {
        $this->gradient = true;
        return $this;
    }

    public function setUrl($url) {
        $this->url = $url;
        return $this;
    }

    public function generate($base64 = false) {

        $url = $this->url ?: request()->headers->get('referer');

        $render = (new Writer($this->renderer()))->writeString($url);

        if($this->logo) {
            $render = $this->addLogo($render);
        }

        if($base64) {
            $render = base64_encode($render);
        }

        return response($render)
            ->header('Content-type', 'image/png');
    }

    protected function renderer(): ImageRenderer {
        $module = match($this->style) {
            'dot' => new DotsModule(self::MODULE_SIZE),
            'round' => new RoundnessModule(self::MODULE_SIZE),
            default => SquareModule::instance(),
        };

        $background = new Rgb(255, 255, 255);
        $eyes = [EyeFill::inherit(), EyeFill::inherit(), EyeFill::inherit()];

        // Red to blue
        $fill = $this->gradient
            ? Fill::withForegroundGradient($background, new Gradient(new Rgb(255, 0, 0), new Rgb(0, 0, 255), GradientType::DIAGONAL()), ...$eyes)
            : Fill::withForegroundColor($background, new Rgb(0, 0, 0), ...$eyes);

        $eye = $this->eye === 'circle' ? SimpleCircleEye::instance() : SquareEye::instance();

        return new ImageRenderer(new RendererStyle($this->size, $this->margin, $module, $eye, $fill), new ImagickImageBackEnd('png'));
    }

    /**
     * The code with the logo over its middle
     */
    protected function addLogo(string $code): string {
        $image = imagecreatefromstring($code);
        $logo = imagecreatefromstring(file_get_contents($this->logo));

        // A gradient or plain code can be read as palette or grey, which would take the colour out of the logo
        imagepalettetotruecolor($image);
        imagealphablending($image, true);

        $width = (int) (imagesx($image) * self::LOGO_WIDTH);
        $height = (int) ($width * imagesy($logo) / imagesx($logo));

        imagecopyresampled($image, $logo, intdiv(imagesx($image) - $width, 2), intdiv(imagesy($image) - $height, 2), 0, 0, $width, $height, imagesx($logo), imagesy($logo));

        ob_start();
        imagepng($image);

        return ob_get_clean();
    }
}
