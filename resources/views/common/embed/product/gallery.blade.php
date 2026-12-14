{{--
    A product's photos: the first one large, zooming in to full size under the pointer, and a thumbnail for each that
    shows it in its place when chosen. Without JavaScript, each opens at full size. Needs $product, and takes $sizes for the main photo's sizes attribute
--}}
{? $images = $product->images ?}
{? $sizes ??= '(min-width: 992px) 60vw, 100vw' ?}
{? $widths = fn($image) => collect([600, 1000, 1400])->map(fn($width) => route('product.image.width', [$product->id, $image->id, $width]) . ' ' . $width . 'w')->implode(', ') ?}

@if($image = $images->first())

    <div class="product-gallery">

        {{-- Hovering zooms in to the full size photo, following the pointer --}}
        <a href="{{ route('product.image.full', [$product->id, $image->id]) }}" target="_blank" class="product-gallery-main zoom" data-url="{{ route('product.image.full', [$product->id, $image->id]) }}" title="See the full size photo">
            <img src="{{ route('product.image.width', [$product->id, $image->id, 1000]) }}" srcset="{{ $widths($image) }}" sizes="{{ $sizes }}" alt="{{ $product->name }}">
        </a>

        @if($images->count() > 1)

            <div class="product-gallery-thumbs" aria-label="Photos of {{ $product->name }}">

                @foreach($images as $index => $thumbnail)
                    <a href="{{ route('product.image.full', [$product->id, $thumbnail->id]) }}" target="_blank" class="product-gallery-thumb" data-src="{{ route('product.image.width', [$product->id, $thumbnail->id, 1000]) }}" data-srcset="{{ $widths($thumbnail) }}" @if($index === 0) aria-current="true" @endif>
                        <img src="{{ route('product.image.thumbnail', [$product->id, $thumbnail->id]) }}" alt="{{ $product->name }}, photo {{ $index + 1 }} of {{ $images->count() }}" loading="lazy">
                    </a>
                @endforeach

            </div>

        @endif

    </div>

@endif
