<?php

namespace MrJohnMain\Nina\Library;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Decoders\FilePathImageDecoder;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Image
{
    protected $image;

    protected $manager;

    protected $base_path;

    /*
     * Transform and render
     * @param \MrJohnMain\Nina\Models\Image $image Source image
     * @param string [$type=null] Type
     * @return resource
     */
    public function __construct($image, $type = null) {

        if(!$type) {
            $type = $image->type;
        }

        $this->manager = new ImageManager(new Driver());

        $this->image = $image;
        $this->base_path = config('nina.path.image.convert.' . $type);

        try {
            if(!File::pathWritable($this->base_path)) {
                abort(500, 'Image path is not writable - ' . $this->base_path);
            }
        }
        catch(\Exception $e) {
            abort(500, 'Image path is not writable - ' . $this->base_path);
        }
    }

    /*
     * Transform and render
     * @param \MrJohnMain\Nina\Models\Image $image Source image
     * @param string $operation Operation
     * @param array [$arguments = []] Arguments
     * @param boolean [$output=true] Output image
     * @return resource
     */
    public static function render($image, $operation, $arguments = [], $output = true) {
        foreach(['width', 'height'] as $dimension) {
            if(isset($arguments[$dimension]) && (!ctype_digit((string) $arguments[$dimension]) || $arguments[$dimension] < 1 || $arguments[$dimension] > config('nina.image.max-dimension', 4000))) {
                abort(404);
            }
        }

        if($image->hasFile()) {
            $image_renderer = new self($image);

            if(method_exists($image_renderer, $operation)) {
                return $image_renderer->$operation($arguments, $output);
            }
            else {
                abort(500, 'Invalid image operation - ' . $operation);
            }
        }

        abort(500, 'Image not found');
    }

    /*
     * Render thumbnail
     * @param \MrJohnMain\Nina\Models\Image $image Source image
     * @return resource
     */
    public static function thumbnail($image, $output = true) {
        $width = config('nina.image.dimensions.thumbnail.x');
        $height = config('nina.image.dimensions.thumbnail.y');

        if($width && $height) {
            return self::render($image, 'pad', ['width' => $width, 'height' => $height], $output);
        }

        if($width) {
            return self::render($image, 'width', ['width' => $width], $output);
        }

        if($height) {
            return self::render($image, 'height', ['height' => $height], $output);
        }

        abort(404);
    }

    /*
     * Render preview
     * @param \MrJohnMain\Nina\Models\Image $image Source image
     * @param boolean [$output=true] Output image
     * @return resource
     */
    public static function preview($image, $output = true) {
        $width = config('nina.image.dimensions.preview.x');
        $height = config('nina.image.dimensions.preview.y');

        if($width && $height) {
            return self::render($image, 'pad', ['width' => $width, 'height' => $height], $output);
        }

        if($width) {
            return self::render($image, 'width', ['width' => $width], $output);
        }

        if($height) {
            return self::render($image, 'height', ['height' => $height], $output);
        }

        abort(404);
    }

    /*
     * Render large
     * @param \MrJohnMain\Nina\Models\Image $image Source image
     * @param boolean [$output=true] Output image
     * @return resource
     */
    public static function large($image, $output = true) {
        $width = config('nina.image.dimensions.large.x');
        $height = config('nina.image.dimensions.large.y');

        if($width && $height) {
            return self::render($image, 'pad', ['width' => $width, 'height' => $height], $output);
        }

        if($width) {
            return self::render($image, 'width', ['width' => $width], $output);
        }

        if($height) {
            return self::render($image, 'height', ['height' => $height], $output);
        }

        abort(404);
    }

    /*
     * Render full
     * @param \MrJohnMain\Nina\Models\Image $image Source image
     * @param boolean [$output=true] Output image
     * @return resource
     */
    public static function full($image, $output = true) {
        return self::render($image, 'passthrough', $output);
    }

    /*
     * Transform and save
     * @param \MrJohnMain\Nina\Models\Image $image Source image
     * @param string $operation Operation
     * @param array [$arguments = []] Arguments
     * @return string|false
     */
    public static function save($image, $operation, $arguments = []) {
        if($image->hasFile()) {
            $image_renderer = new self($image);

            if(method_exists($image_renderer, $operation)) {
                return $image_renderer->$operation($arguments, true);
            }

            return false;
        }

        return false;
    }

    /*
     * Passthrough (null operation)
     * @param array $arguments Arguments
     * @param boolean [$output=true] Output image
     * @param integer [$quality = 85] JPEG quality
     * @return resource|boolean
     */
    public function passthrough($arguments, $output = true, $quality = 85)
    {
        $local_path = $this->path('pass') . $this->image->basename . '.jpg';

        if(!file_exists($local_path)) {
            $this->manager->read($this->image->path)->save($local_path, $quality);
        }

        if($output) {
            return $this->output($local_path);
        }

        return true;
    }

    /*
     * Resize the image to the longest edge and pad
     * @param array $arguments Arguments
     * @param boolean [$output=true] Output image
     * @param integer [$quality = 85] JPEG quality
     * @return resource|string
     */
    public function pad($arguments, $output = true, $quality = 85)
    {
        $width = $arguments['width'] ?: 100;
        $height = $arguments['height'] ?: 100;

        $local_path = $this->path('pad') . $this->image->basename . '_' . $width . '_' . $height . '.jpg';

        if(!file_exists($local_path)) {
            $this->manager->read($this->image->path)->resize($width, $height, function($const) {
                $const->aspectRatio();
            })->resizeCanvas($width, $height, config('nina.image.background', 'ffffff'), 'center')->save($local_path, $quality);
        }

        if($output) {
            return $this->output($local_path);
        }

        return true;
    }

    /*
     * Resize the image to the shortest edge and then crop
     * @param array $arguments Arguments
     * @param boolean [$output=true] Output image
     * @param integer [$quality = 85] JPEG quality
     * @return resource|string
     */
    public function crop($arguments, $output = true, $quality = 85)
    {
        $width = $arguments['width'] ?: 100;
        $height = $arguments['height'] ?: 100;

        $local_path = $this->path('crop') . $this->image->basename . '_' . $width . '_' . $height . '.jpg';

        if(!file_exists($local_path)) {
            $this->manager->read($this->image->path)->fit($width, $height)->save($local_path, $quality);
        }

        if($output) {
            return $this->output($local_path);
        }

        return true;
    }

    /*
     * Scale the image
     * @param array $arguments Arguments
     * @param boolean [$output=true] Output image
     * @param integer [$quality = 85] JPEG quality
     * @return resource|string
     */
    public function scale($arguments, $output = true, $quality = 85)
    {
        $width = $arguments['width'] ?: 100;
        $height = $arguments['height'] ?: 100;

        $local_path = $this->path('scale') . $this->image->basename . '_' . $width . '_' . $height . '.jpg';

        if(!file_exists($local_path)) {
            $this->manager->read($this->image->path)->resize($width, $height)->save($local_path, $quality);
            return url($local_path);
        }

        if($output) {
            return $this->output($local_path);
        }

        return true;
    }

    /*
     * Reduce image to a specified width while maintaining aspect ratio
     * @param array $arguments Arguments
     * @param boolean [$output=true] Output image
     * @param integer [$quality = 85] JPEG quality
     * @return resource|string
     */
    public function width($arguments, $output = true, $quality = 85)
    {
        $width = $arguments['width'] ?: 100;

        $local_path = $this->path('width') . $this->image->basename . '_' . $width . '.jpg';

        if(!file_exists($local_path)) {
            $this->manager->read($this->image->path)->scale(width: $width)->save($local_path, $quality);
        }

        if($output) {
            return $this->output($local_path);
        }

        return true;
    }

    /*
     * Reduce image to a specified height while maintaining aspect ratio
     * @param array $arguments Arguments
     * @param boolean [$output=true] Output image
     * @param integer [$quality = 85] JPEG quality
     * @return resource|string
     */
    public function height($arguments, $output = true, $quality = 85)
    {
        $height = $arguments['height'] ?: 100;

        $local_path = $this->path('height') . $this->image->basename . '_' . $height . '.jpg';

        if(!file_exists($local_path)) {
            $this->manager->read($this->image->path)->scale(height: $height)->save($local_path, $quality);
        }

        if($output) {
            return $this->output($local_path);
        }

        return true;
    }

    /*
     * Reduce image size to maximum width and height while maintaining aspect ratio
     * @param array $arguments Arguments
     * @param boolean [$output=true] Output image
     * @param integer [$quality = 85] JPEG quality
     * @return resource|string
     */
    public function max($arguments, $output = true, $quality = 85)
    {
        $width = $arguments['width'] ?: 100;
        $height = $arguments['height'] ?: 100;

        $local_path = $this->path('max') . $this->image->basename . '_' . $width . '_' . $height . '.jpg';

        if(!file_exists($local_path)) {
            $this->manager->read($this->image->path)->resize($width, $height, function($const) {
                $const->aspectRatio();
                $const->upsize();
            })->save($local_path, $quality);
        }

        if($output) {
            return $this->output($local_path);
        }

        return true;
    }

    /*
     * Add a watermark overlay to the image
     * @param array $arguments Arguments
     * @param boolean [$output=true] Output image
     * @param integer [$quality = 85] JPEG quality
     * @return resource
     */
    public function watermark($arguments, $output = true, $quality = 85)
    {
        $text = $arguments['text'] ?: 'watermark';

        $local_path = $this->path('watermark') . $this->image->basename . '.jpg';

        if(!file_exists($local_path)) {
            $this->manager->read($this->image->path)->text($text, 0, 0, function($font) {
                $font->size(12);
                $font->color('#eeeeee');
                $font->align('center');
                $font->valign('bottom');
            })->save($local_path, $quality);
        }

        if($output) {
            return $this->output($local_path);
        }

        return true;
    }

    /*
     * Output the image
     * @param string $suffix Suffix
     * @return string
     */
    protected function path($suffix)
    {
        $path = $this->base_path . DIRECTORY_SEPARATOR . $suffix . DIRECTORY_SEPARATOR;
        
        if(!is_dir($path)) {
            @mkdir($path, 0775, true);
        }

        return $path;
    }

    /*
     * Output the image
     * @param string $path Path
     */
    protected function output($path)
    {
        $this->image->cache($path);

        header('Content-Type: image/jpeg');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit();
    }
}
