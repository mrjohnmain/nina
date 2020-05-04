<?php

namespace MrJohnMain\Nina\Library;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Image
{
    protected $image;

    /*
     * Transform and render
     * @param \MrJohnMain\Nina\Models\Image $image Source image
     * @return resource
     */
    public function __construct($image) {
        $this->image = $image;

        try {
            if(!\MrJohnMain\Nina\Library\File::pathWritable(config('nina.path.image.convert.' . $image->type)))
                abort(500, 'Image path is not writable - ' . config('nina.path.image.convert.' . $image->type));
        }
        catch(\Exception $e) {
            abort(500, 'Image path is not writable - ' . config('nina.path.image.convert.' . $image->type));
        }
    }

    /*
     * Transform and render
     * @param \MrJohnMain\Nina\Models\Image $image Source image
     * @param string $operation Operation
     * @param array [$arguments = []] Arguments
     * @return resource
     */
    public static function render($image, $operation, $arguments = []) {
        if($image->hasFile()) {
            $image_renderer = new self($image);

            if(method_exists($image_renderer, $operation))
                return $image_renderer->$operation($arguments, false);
            else
                abort(500, 'Invalid image operation - ' . $operation);
        }

        abort(500, 'Image not found');
    }

    /*
     * Render thumbnail
     * @param \MrJohnMain\Nina\Models\Image $image Source image
     * @return resource
     */
    public static function thumbnail($image) {
        return self::render($image, 'scale', ['width' => config('nina.image.dimensions.thumbnail.x'), 'height' => config('nina.image.dimensions.thumbnail.y')]);
    }

    /*
     * Render preview
     * @param \MrJohnMain\Nina\Models\Image $image Source image
     * @return resource
     */
    public static function preview($image) {
        return self::render($image, 'scale', ['width' => config('nina.image.dimensions.preview.x'), 'height' => config('nina.image.dimensions.preview.y')]);
    }

    /*
     * Render large
     * @param \MrJohnMain\Nina\Models\Image $image Source image
     * @return resource
     */
    public static function large($image) {
        return self::render($image, 'scale', ['width' => config('nina.image.dimensions.large.x'), 'height' => config('nina.image.dimensions.large.y')]);
    }

    /*
     * Render full
     * @param \MrJohnMain\Nina\Models\Image $image Source image
     * @return resource
     */
    public static function full($image) {
        return self::render($image, 'passthrough');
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

            if(method_exists($image_renderer, $operation))
                return $image_renderer->$operation($arguments, true);

            return false;
        }

        return false;
    }

    /*
     * Passthrough (null operation)
     * @param array $arguments Arguments
     * @param boolean [$save=false] Save rather than render
     * @param integer [$quality = 85] JPEG quality
     * @return resource|string
     */
    public function passthrough($arguments, $save = false, $quality = 85)
    {
        if ($save) {
            $local_path = config('nina.path.image.convert') . $this->image->filename . '_pass' . '.jpg';

            \Image::make($this->image->path)->save(public_path($local_path), $quality);
            return url($local_path);
        }

        return \Image::make($this->image->path)->response('jpg', $quality);
    }

    /*
     * Resize the image to the longest edge and pad
     * @param array $arguments Arguments
     * @param boolean [$save=false] Save rather than render
     * @param integer [$quality = 85] JPEG quality
     * @return resource|string
     */
    public function pad($arguments, $save = false, $quality = 85)
    {
        $width = $arguments['width'] ?: 100;
        $height = $arguments['height'] ?: 100;

        if ($save) {
            $local_path = config('nina.path.image.convert') . $this->image->filename . '_pad_' . $width . '_' . $height . '.jpg';

            \Image::make($this->image->path)->resize($width, $height, function($const) {
                $const->aspectRatio();
            })->resizeCanvas($width, $height)->save(public_path($local_path), $quality);
            return url($local_path);
        }

        return \Image::cache(function ($image) use ($width, $height) {
            $image->make($this->image->path)->resize($width, $height, function($const) {
                $const->aspectRatio();
            })->resizeCanvas($width, $height);
        }, 350, true)->response('jpg', $quality);
    }

    /*
     * Resize the image to the shortest edge and then crop
     * @param array $arguments Arguments
     * @param boolean [$save=false] Save rather than render
     * @param integer [$quality = 85] JPEG quality
     * @return resource|string
     */
    public function crop($arguments, $save = false, $quality = 85)
    {
        $width = $arguments['width'] ?: 100;
        $height = $arguments['height'] ?: 100;

        if ($save) {
            $local_path = config('nina.path.image.convert') . $this->image->filename . '_crop_' . $width . '_' . $height . '.jpg';

            \Image::make($this->image->path)->fit($width, $height)->save(public_path($local_path), $quality);
            return url($local_path);
        }

        return \Image::cache(function ($image) use ($width, $height) {
            $image->make($this->image->path)->fit($width, $height);
        }, 350, true)->response('jpg', $quality);
    }

    /*
     * Scale the image
     * @param array $arguments Arguments
     * @param boolean [$save=false] Save rather than render
     * @param integer [$quality = 85] JPEG quality
     * @return resource|string
     */
    public function scale($arguments, $save = false, $quality = 85)
    {
        $width = $arguments['width'] ?: 100;
        $height = $arguments['height'] ?: 100;

        if ($save) {
            $local_path = config('nina.path.image.convert') . $this->image->filename . '_scale_' . $width . '_' . $height . '.jpg';

            \Image::make($this->image->path)->resize($width, $height)->save(public_path($local_path), $quality);
            return url($local_path);
        }

        return \Image::cache(function ($image) use ($width, $height) {
            $image->make($this->image->path)->resize($width, $height);
        }, 350, true)->response('jpg', $quality);
    }

    /*
     * Reduce image to a specified width while maintaining aspect ratio
     * @param array $arguments Arguments
     * @param boolean [$save=false] Save rather than render
     * @param integer [$quality = 85] JPEG quality
     * @return resource|string
     */
    public function width($arguments, $save = false, $quality = 85)
    {
        $width = $arguments['width'] ?: 100;

        if ($save) {
            $local_path = config('nina.path.image.convert') . $this->image->filename . '_width_' . $width . '.jpg';

            \Image::make($this->image->path)->resize($width, null, function($const) {
                $const->aspectRatio();
            })->save(public_path($local_path), $quality);
            return url($local_path);
        }

        return \Image::cache(function ($image) use ($width) {
            $image->make($this->image->path)->resize($width, null, function($const) {
                $const->aspectRatio();
            })->resizeCanvas($width, null);
        }, 350, true)->response('jpg', $quality);
    }

    /*
     * Reduce image to a specified height while maintaining aspect ratio
     * @param array $arguments Arguments
     * @param boolean [$save=false] Save rather than render
     * @param integer [$quality = 85] JPEG quality
     * @return resource|string
     */
    public function height($arguments, $save = false, $quality = 85)
    {
        $height = $arguments['height'] ?: 100;

        if ($save) {
            $local_path = config('nina.path.image.convert') . $this->image->filename . '_height_' . $height . '.jpg';

            \Image::make($this->image->path)->resize(null, $height, function($const) {
                $const->aspectRatio();
            })->save(public_path($local_path), $quality);
            return url($local_path);
        }

        return \Image::cache(function ($image) use ($height) {
            $image->make($this->image->path)->resize(null, $height, function($const) {
                $const->aspectRatio();
            })->resizeCanvas(null, $height);
        }, 350, true)->response('jpg', $quality);
    }

    /*
     * Reduce image size to maximum width and height while maintaining aspect ratio
     * @param array $arguments Arguments
     * @param boolean [$save=false] Save rather than render
     * @param integer [$quality = 85] JPEG quality
     * @return resource|string
     */
    public function max($arguments, $save = false, $quality = 85)
    {
        $width = $arguments['width'] ?: 100;
        $height = $arguments['height'] ?: 100;

        if ($save) {
            $local_path = config('nina.path.image.convert') . $this->image->filename . '_max_' . $width . '_' . $height . '.jpg';

            \Image::make($this->image->path)->resize($width, $height, function($const) {
                $const->aspectRatio();
                $const->upsize();
            })->save(public_path($local_path), $quality);
            return url($local_path);
        }

        return \Image::cache(function ($image) use ($height) {
            $image->make($this->image->path)->resize($width, $height, function($const) {
                $const->aspectRatio();
                $const->upsize();
            });
        }, 350, true)->response('jpg', $quality);
    }

    /*
     * Add a watermark overlay to the image
     * @param array $arguments Arguments
     * @param boolean [$save=false] Save rather than render
     * @param integer [$quality = 85] JPEG quality
     * @return resource
     */
    public function watermark($arguments, $save = false, $quality = 85)
    {
        $text = $arguments['text'] ?: 'watermark';

        if ($save) {
            $local_path = config('nina.path.image.convert') . $this->image->filename . '_watermark.jpg';

            \Image::make($this->image->path)->text($text, 0, 0, function($font) {
                $font->size(12);
                $font->color('#eeeeee');
                $font->align('center');
                $font->valign('bottom');
            })->save(public_path($local_path), $quality);
            return $save_path;
        }

        return \Image::cache(function ($image) use ($watermark_text) {
            $image->make($this->image->path)->text($watermark_text, 0, 0, function($font) {
                $font->size(12);
                $font->color('#eeeeee');
                $font->align('center');
                $font->valign('bottom');
            });
        }, 350, true)->response('jpg', $quality);
    }
}
