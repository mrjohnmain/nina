{{--
    Links as a grid of tiles, each with its first image, name and description. Takes $links,
    otherwise every active link in order. Images are cropped to $width by $height, 600 by 450 unless given
--}}
{? $links ??= \MrJohnMain\Nina\Models\Link::active()->sequenced()->get() ?}
{? $width ??= 600 ?}
{? $height ??= 450 ?}

@if($links->isNotEmpty())

    <div class="link-tiles">

        @foreach($links as $link)

            <a href="{{ $link->url }}" class="link-tile" @if($link->new_window) target="_blank" rel="noopener" @endif>

                <span class="link-tile-image">
                    @if($image = $link->image)
                        <img src="{{ route('link.image.crop', [$link->identifier, $image->id, $width, $height]) }}" alt="" loading="lazy" width="{{ $width }}" height="{{ $height }}">
                    @endif
                </span>

                <span class="link-tile-name">{{ $link->name }}</span>

                @if($link->content)
                    <span class="link-tile-description">{{ $link->content }}</span>
                @endif

            </a>

        @endforeach

    </div>

@endif
