<?php

namespace App\Library;

class Image
{
    protected $path;
    protected $file_name;

    /*
     * Transform and render
     * @param string $path Source path
     * @return resource
     */
    public function __construct($path) {
        $this->path = $path;
        $this->file_name = pathinfo($path, PATHINFO_FILENAME);

        try {
            if(!\App\Library\File::pathWritable(public_path(config('path.image.convert'))))
                abort(500, 'Image path is not writable - ' . public_path(config('path.image.convert')));
        }
        catch(\Exception $e) {
            abort(500, 'Image path is not writable - ' . public_path(config('path.image.convert')));
        }
    }

    /*
     * Transform and render
     * @param string $path Source path
     * @param string $operation Operation
     * @param array [$arguments = []] Arguments
     * @return resource
     */
    public static function render($path, $operation, $arguments = []) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);

        if(is_file($path) && str_contains(finfo_file($finfo, $path), 'image')) {
            $image = new self($path);

            if(method_exists($image, $operation))
                return $image->$operation($arguments, false);
            else
                abort(500, 'Invalid image operation - ' . $operation);
        }

        abort(500, 'Image not found');
    }

    /*
     * Render thumbnail
     * @param string $path Source path
     * @return resource
     */
    public static function thumbnail($path) {
        return self::render($path, 'scale', ['width' => config('app.dimensions.thumbnail.x'), 'height' => config('app.dimensions.thumbnail.y')]);
    }

    /*
     * Render preview
     * @param string $path Source path
     * @return resource
     */
    public static function preview($path) {
        return self::render($path, 'scale', ['width' => config('app.dimensions.preview.x'), 'height' => config('app.dimensions.preview.y')]);
    }

    /*
     * Render large
     * @param string $path Source path
     * @return resource
     */
    public static function large($path) {
        return self::render($path, 'scale', ['width' => config('app.dimensions.large.x'), 'height' => config('app.dimensions.large.y')]);
    }

    /*
     * Transform and save
     * @param string $path Source path
     * @param string $operation Operation
     * @param array [$arguments = []] Arguments
     * @return string|false
     */
    public static function save($path, $operation, $arguments = []) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);

        if(is_file($path) && str_contains(finfo_file($finfo, $path), 'image')) {
            $image = new self($path);

            if(method_exists($image, $operation))
                return $image->$operation($arguments, true);
            else
                return false;
        }

        return false;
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
            $local_path = config('path.image.convert') . $this->file_name . '_pad_' . $width . '_' . $height . '.jpg';

            \Image::make($this->path)->resize($width, $height, function($const) {
                $const->aspectRatio();
            })->resizeCanvas($width, $height)->save(public_path($local_path), $quality);
            return url($local_path);
        }

        return \Image::cache(function ($image) use ($width, $height, $quality) {
            $image->make($this->path)->resize($width, $height, function($const) {
                $const->aspectRatio();
            })->resizeCanvas($width, $height)->encode('jpg', $quality);
        }, 350);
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
            $local_path = config('path.image.convert') . $this->file_name . '_crop_' . $width . '_' . $height . '.jpg';

            \Image::make($this->path)->fit($width, $height)->save(public_path($local_path), $quality);
            return url($local_path);
        }

        return \Image::cache(function ($image) use ($width, $height, $quality) {
            $image->make($this->path)->fit($width, $height)->encode('jpg', $quality);
        }, 350);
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
            $local_path = config('path.image.convert') . $this->file_name . '_scale_' . $width . '_' . $height . '.jpg';

            \Image::make($this->path)->resize($width, $height)->save(public_path($local_path), $quality);
            return url($local_path);
        }

        return \Image::cache(function ($image) use ($width, $height, $quality) {
            $image->make($this->path)->resize($width, $height)->response('jpg', $quality);
        }, 350);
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
            $local_path = config('path.image.convert') . $this->file_name . '_width_' . $width . '.jpg';

            \Image::make($this->path)->resize($width, null, function($const) {
                $const->aspectRatio();
            })->save(public_path($local_path), $quality);
            return url($local_path);
        }

        return \Image::cache(function ($image) use ($width, $quality) {
            $image->make($this->path)->resize($width, null, function($const) {
                $const->aspectRatio();
            })->resizeCanvas($width, null)->response('jpg', $quality);
        }, 350);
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
            $local_path = config('path.image.convert') . $this->file_name . '_height_' . $height . '.jpg';

            \Image::make($this->path)->resize(null, $height, function($const) {
                $const->aspectRatio();
            })->save(public_path($local_path), $quality);
            return url($local_path);
        }

        return \Image::cache(function ($image) use ($height, $quality) {
            $image->make($this->path)->resize(null, $height, function($const) {
                $const->aspectRatio();
            })->resizeCanvas(null, $height)->response('jpg', $quality);
        }, 350);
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
            $local_path = config('path.image.convert') . $this->file_name . '_max_' . $width . '_' . $height . '.jpg';

            \Image::make($this->path)->resize($width, $height, function($const) {
                $const->aspectRatio();
                $const->upsize();
            })->save(public_path($local_path), $quality);
            return url($local_path);
        }

        return \Image::cache(function ($image) use ($height, $quality) {
            $image->make($this->path)->resize($width, $height, function($const) {
                $const->aspectRatio();
                $const->upsize();
            })->response('jpg', $quality);
        }, 350);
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
            $local_path = config('path.image.convert') . $this->file_name . '_watermark.jpg';

            \Image::make($this->path)->text($text, 0, 0, function($font) {
                $font->size(12);
                $font->color('#eeeeee');
                $font->align('center');
                $font->valign('bottom');
            })->save(public_path($local_path), $quality);
            return $save_path;
        }

        return \Image::cache(function ($image) use ($watermark_text) {
            $image->make($this->path)->text($watermark_text, 0, 0, function($font) {
                $font->size(12);
                $font->color('#eeeeee');
                $font->align('center');
                $font->valign('bottom');
            })->response('jpg', $quality);
        }, 350);
    }
}
