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
     * @return \Illuminate\Http\Response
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

        ob_start();
        imagepng($image);

        return response(ob_get_clean(), 200, ['Content-Type' => 'image/png']);
    }

    /**
     * Get clean name
     * @return string
     */
    protected function getCleanName() {

        if($this->title) {
            return $this->title;
        }

        $identifier = \Str::kebab($this->getBaseName());

        return config('nina.sections.' . $identifier, ucwords(\Str::snake($this->getBaseName(), ' ')));
    }

    /**
     * Generate route name
     * @return string
     */
    protected function getRouteName() {
        return \Str::kebab($this->getBaseName());
    }

    /**
     * Generate variable name
     * @return string
     */
    protected function getVariableName() {
        return \Str::snake($this->getBaseName());
    }

    /**
     * Generate table name
     * @return string
     */
    protected function getTableName() {
        return \Str::snake(\Str::plural($this->getBaseName()));
    }

    /**
     * Generate foreign key name
     * @return string
     */
    protected function getForeignKeyName() {
        return \Str::snake($this->getBaseName()) . '_id';
    }

    /**
     * Get record
     * @param integer $id ID
     * @param boolean [$create_new=false] Create new
     * @return \MrJohnMain\Nina\Models\Base
     */
    protected function getRecord($id, $create_new = false) {
        $record = false;

        if(is_numeric($id)) {
            $record = forward_static_call([$this->getClassName(), 'find'], $id);
        }
        else {
            $record = $this->getRecordByIdentifier($id);
        }

        if(!$record && $create_new) {
            $class = $this->getClassName();
            $record = new $class;

            if(!is_numeric($id)) {
                $record->identifier = $id;
            }
        }

        return $record;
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
     * Get record by identifier
     * @param integer|string $identifier identifier
     * @return \MrJohnMain\Nina\Models\Base
     */
    protected function getRecordByIdentifier($identifier) {
        return forward_static_call([$this->getClassName(), 'findByIdentifier'], $identifier);
    }

    /**
     * Get base name
     * @return string
     */
    protected function getBaseName() {

        if(!$this->type) {

            $class = get_called_class();

            $index = strrpos($class, '\\');

            if($index !== false) {
                $class = \Str::substr($class, $index + 1);
            }

            $this->type = str_replace('Controller', '', $class);
        }

        return ucwords($this->type);
    }

    /**
     * Generate model class name
     * @return string
     */
    protected function getClassName() {
        return '\MrJohnMain\Nina\Models\\' . $this->getBaseName();
    }

    /**
     * Generate request class name
     * @return string
     */
    protected function getRequestClassName() {
        return '\MrJohnMain\Nina\Http\Requests\\' . $this->getBaseName();
    }
}
