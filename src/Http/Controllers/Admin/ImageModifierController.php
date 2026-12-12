<?php

namespace MrJohnMain\Nina\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use MrJohnMain\Nina\Http\Controllers\Controller;
use MrJohnMain\Nina\Interfaces\VuePage;
use MrJohnMain\Nina\Library\File;

use MrJohnMain\Nina\Http\Requests\ImageModifier as ImageModifierRequest;

class ImageModifierController extends Controller implements VuePage
{
    use \MrJohnMain\Nina\Traits\Controller\DescribesFields;
    use \MrJohnMain\Nina\Traits\Controller\ShowsDetails;

    private const BEST_QUALITY = 85;

    private const QUALITY_STEP = 10;

    private const WATERMARK_MARGIN = 10;

    private const WATERMARK_SIZE = 12;

    /**
     * Show the form
     *
     * @return \Inertia\Response
     */
    public function index(Request $request) {
        $id = now()->format('YmdHis') . random_int(100, 999);
        $ready = $request->session()->get('modified');

        return $this->details('Image Modifier', ['blocks' => [
            $ready ? ['type' => 'download', 'text' => 'Your images are ready.', 'name' => 'Download them', 'url' => route('admin.image-modifier.show', $ready)] : null,
            $this->formBlock('Images', route('admin.image-modifier.store'), [
                $this->field('image-modifier', 'Images', 'images', null, ['existing' => [], 'upload' => route('admin.image-modifier.image.store', $id)]),
                $this->field('width', 'Widest', 'number', null, ['half' => true, 'min' => 1, 'step' => 1, 'help' => 'In pixels. Its shape stays the same.']),
                $this->field('height', 'Tallest', 'number', null, ['half' => true, 'min' => 1, 'step' => 1, 'help' => 'In pixels. It will fit within both.']),
                $this->field('size', 'Largest file', 'number', null, ['half' => true, 'min' => 1, 'step' => 1, 'help' => 'In kB. The quality is lowered until it fits.']),
                $this->field('watermark', 'Watermark', 'text', null, ['half' => true]),
            ], ['submit' => 'Convert', 'hidden' => ['id' => $id, 'identifier' => $id]]),
        ]]);
    }

    /**
     * Convert what was uploaded, and put it all in one file to download
     *
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function store(ImageModifierRequest $request) {
        $request->validate(['id' => 'alpha_dash', 'width' => 'nullable|integer|min:1', 'height' => 'nullable|integer|min:1', 'size' => 'nullable|integer|min:1', 'watermark' => 'nullable|string|max:255']);

        $names = array_filter((array) $request->input('image-modifier.' . $request->id), 'is_string');

        if(!$names) {
            return $this->sendFailure('Choose some images first', 422);
        }

        if(!File::pathWritable(storage_path('modifier'))) {
            return $this->sendFailure('The folder for them cannot be written to', 500);
        }

        $zip = new \ZipArchive();
        $zip->open($this->archive($request->id), \ZipArchive::CREATE | \ZipArchive::OVERWRITE);

        foreach($names as $name) {
            $path = config('nina.path.image.upload.modifier') . DIRECTORY_SEPARATOR . basename($name);

            if(is_file($path)) {
                // Uploads have the form's own ID in front of their names
                $zip->addFromString(\Str::after(pathinfo($path, PATHINFO_FILENAME), $request->id . '-') . '.jpg', $this->convert($path, $request));
                unlink($path);
            }
        }

        if(!$zip->close() || !is_file($this->archive($request->id))) {
            return $this->sendFailure('None of those images could be found', 422);
        }

        return redirect()->route('admin.image-modifier.index')->with('modified', $request->id);
    }

    /** @return string JPEG */
    protected function convert($path, Request $request) {
        $image = ImageManager::gd()->read($path)->scaleDown($request->integer('width') ?: null, $request->integer('height') ?: null);

        if($request->watermark) {
            $image->text($request->watermark, $image->width() - self::WATERMARK_MARGIN, $image->height() - self::WATERMARK_MARGIN, fn($font) => $font->size(self::WATERMARK_SIZE)->color('#eeeeee')->align('right')->valign('bottom'));
        }

        $quality = self::BEST_QUALITY;

        do {
            $jpeg = (string) $image->toJpeg($quality);
            $quality -= self::QUALITY_STEP;
        }
        while($request->size && strlen($jpeg) > $request->integer('size') * 1000 && $quality > 0);

        return $jpeg;
    }

    protected function archive($id) {
        return storage_path('modifier' . DIRECTORY_SEPARATOR . basename($id) . '.zip');
    }

    /**
     * Download what was converted
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function show(Request $request, $id) {
        abort_unless(is_file($this->archive($id)), 404);

        return response()->download($this->archive($id), 'images.zip');
    }
}
