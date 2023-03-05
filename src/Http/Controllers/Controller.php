<?php

namespace MrJohnMain\Nina\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    use \MrJohnMain\Nina\Traits\Controller\JSON;

    protected $active_user;
    protected $type;

    /*
     * Constructor
     */
    public function __construct() {
    
        //Have to do it this way as middleware hasn't loaded yet when the constructor is run
        $this->middleware(function ($request, $next) {
            $this->active_user = \Auth::user();

            return $next($request);
        });
    }

    /**
     * Render default thumbnail
     */
    protected function defaultThumbnail() {
        $text = 'No Thumbnail';

        $font  = 3;
        $width = imagefontwidth($font) * strlen($text);
        $height = imagefontheight($font);
        $x = (config('nina.image.dimensions.thumbnail.x') / 2) - ($width / 2);
        $y = (config('nina.image.dimensions.thumbnail.y') / 2) - ($height / 2);

        $image = imagecreatetruecolor(config('nina.image.dimensions.thumbnail.x'), config('nina.image.dimensions.thumbnail.y'));

        imagefill($image, 0, 0, imagecolorallocate($image, 240, 240, 240));

        $color = imagecolorallocate($image, 64, 64, 64);
        imagerectangle($image, 1, 1, config('nina.image.dimensions.thumbnail.x') - 2, config('nina.image.dimensions.thumbnail.y') - 2, $color);

        imagestring($image, $font, $x , $y, $text, $color);

        header('Content-type: image/png');
        imagepng($image);
        exit();
    }

    /**
     * Get record
     * @param integer $id ID
     * @return \MrJohnMain\Nina\Models\Base
     */
    protected function getRecord($id) {
        return forward_static_call([$this->getClassName(), 'find'], $id);
    }

    /**
     * Get record by reference
     * @param integer|string $reference Reference
     * @return \MrJohnMain\Nina\Models\Base
     */
    protected function getRecordByReference($reference) {
        return forward_static_call([$this->getClassName(), 'findByReference'], $reference);
    }

    /**
     * Generate directory helper class name
     * @return string
     */
    protected function getClassName() {
        if(!$this->type)
            $this->type = str_replace('Controller', '', get_called_class());

        return '\MrJohnMain\Nina\Models\\' . ucwords($this->type);
    }
}
