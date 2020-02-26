<?php

namespace App\Helper;

class Design
{
    /*
     * Import design
     * @param string $name Name
     * @param \stdClass $data Raw design data from JSON
     * @return \App\Design
     */
    public static function import($name, $data) {

        $threadlist_index = 0;

        $layer_stitch_start_index = 0;

        $color = isset($data->threadlist[0]) ? $data->threadlist[0]->color : '#000000';

        $stitches = $data->stitches;

        //$stitches = self::bounds($data->stitches, $width, $height);

        $design = \App\Design::create(['name' => $name, 'width' => 0, 'height' => 0, 'uploaded' => true, 'active' => true]);

        foreach($stitches as $index => $stitch) {
            if(in_array($stitch[2], ['COLOR_CHANGE', 'END', 'STOP'])) {

                $color = isset($data->threadlist[$threadlist_index]) ? $data->threadlist[$threadlist_index]->color : '#000000';
                $layer = $design->layers()->create(['color' => $color, 'active' => true]);

                foreach(array_slice($stitches, $layer_stitch_start_index, ($index - $layer_stitch_start_index)) as $stitch_data) {
                    $layer->stitches()->create(['x' => $stitch_data[0], 'y' => $stitch_data[1], 'type' => $stitch_data[2]]);
                }

                $layer_stitch_start_index = $index + 1;
                $threadlist_index++;
            }
        }

        $max_x = \App\DesignLayerStitch::select('design_layer_stitches.x')
                                ->join('design_layers', 'design_layer_stitches.design_layer_id', '=', 'design_layers.id')
                                ->where('design_layers.design_id', $design->id)
                                ->max('design_layer_stitches.x');

        $min_x = \App\DesignLayerStitch::select('design_layer_stitches.x')
                                ->join('design_layers', 'design_layer_stitches.design_layer_id', '=', 'design_layers.id')
                                ->where('design_layers.design_id', $design->id)
                                ->min('design_layer_stitches.x');

        $max_y = \App\DesignLayerStitch::select('design_layer_stitches.y')
                                ->join('design_layers', 'design_layer_stitches.design_layer_id', '=', 'design_layers.id')
                                ->where('design_layers.design_id', $design->id)
                                ->max('design_layer_stitches.y');

        $min_y = \App\DesignLayerStitch::select('design_layer_stitches.y')
                                ->join('design_layers', 'design_layer_stitches.design_layer_id', '=', 'design_layers.id')
                                ->where('design_layers.design_id', $design->id)
                                ->min('design_layer_stitches.y');

        \App\DesignLayerStitch::join('design_layers', 'design_layer_stitches.design_layer_id', '=', 'design_layers.id')
                                ->where('design_layers.design_id', $design->id)
                                ->update(['design_layer_stitches.x' => \DB::raw('design_layer_stitches.x - ' . $min_x)]);

        \App\DesignLayerStitch::join('design_layers', 'design_layer_stitches.design_layer_id', '=', 'design_layers.id')
                                ->where('design_layers.design_id', $design->id)
                                ->update(['design_layer_stitches.y' => \DB::raw('design_layer_stitches.y - ' . $min_y)]);

        $width = $max_x - $min_x;
        $height = $max_y - $min_y;

        $design->update(['width' => $width, 'height' => $height]);

        \App\Jobs\Render::dispatch($design);

        \App\LogImport::log($design, $name);

        return $design;
    }

    /*
     * Calculate bounds
     * @param array $stitches Stitch data
     * @param integer $width Width (by reference)
     * @param integer $height Height (by reference)
     * @return array
     */
    protected static function bounds($stitches, &$width, &$height) {
        $min_x_data = false;
        $min_y_data = false;

        $width = 0;
        $height = 0;

        foreach ($stitches as $stitch) {

            if($min_x_data === false || $stitch[0] < $min_x_data)
                $min_x_data = $stitch[0];

            if($min_y_data === false || $stitch[1] < $min_y_data)
                $min_y_data = $stitch[1];
        }

        foreach ($stitches as $index => $stitch) {
            $x = $stitch[0] - $min_x_data;
            $y = $stitch[1] - $min_y_data;

            $stitches[$index][0] = $x;
            $stitches[$index][1] = $y;

            if($x > $width)
                $width = $x;

            if($y > $height)
                $height = $y;
        }

        return $stitches;
    }

    /*
     * Export
     * @param \App\Design $design Design
     * @param string [$format='xxx'] Format
     * @return \stdClass
     */
    public static function export($design, $format = 'xxx') {

        $data = new \stdClass();
        $data->threadlist = [];
        $data->extras = [];
        $data->stitches = [];

        $max_x = \App\DesignLayerStitch::select('design_layer_stitches.x')
                                ->join('design_layers', 'design_layer_stitches.design_layer_id', '=', 'design_layers.id')
                                ->where('design_layers.design_id', $design->id)
                                ->where('design_layers.active', true)
                                ->max('design_layer_stitches.x');

        $min_x = \App\DesignLayerStitch::select('design_layer_stitches.x')
                                ->join('design_layers', 'design_layer_stitches.design_layer_id', '=', 'design_layers.id')
                                ->where('design_layers.design_id', $design->id)
                                ->where('design_layers.active', true)
                                ->min('design_layer_stitches.x');

        $max_y = \App\DesignLayerStitch::select('design_layer_stitches.y')
                                ->join('design_layers', 'design_layer_stitches.design_layer_id', '=', 'design_layers.id')
                                ->where('design_layers.design_id', $design->id)
                                ->where('design_layers.active', true)
                                ->max('design_layer_stitches.y');

        $min_y = \App\DesignLayerStitch::select('design_layer_stitches.y')
                                ->join('design_layers', 'design_layer_stitches.design_layer_id', '=', 'design_layers.id')
                                ->where('design_layers.design_id', $design->id)
                                ->where('design_layers.active', true)
                                ->min('design_layer_stitches.y');

        $x_offset = ($max_x - $min_x) / 2;
        $y_offset = ($max_y - $min_y) / 2;

        foreach($design->layers()->active()->get() as $layer) {

            $data->threadlist[] = [
                'description' => null,
                'weight' => null,
                'color' => $layer->color,
                'brand' => null,
                'chart' => null,
                'details' => null,
                'catalog_number' => null,
            ];

            foreach($layer->stitches as $stitch) {
                $data->stitches[] = [$stitch->x - $x_offset, $stitch->y - $y_offset, $stitch->type];
            }

            $type = ($layer->id === $design->activeLayers->last()->id) ? 'END' : 'COLOR_CHANGE';

            $data->stitches[] = [$stitch->x - $x_offset, $stitch->y - $y_offset, $type];
        }

        \App\LogExport::log($design, $format);

        return $data;
    }
}
