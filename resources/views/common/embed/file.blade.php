@if($parent->files()->count())

    <div class="file-container">

        <div class="card">

            <div class="card-header">Files</div>

            <div class="card-body">

                <ul class="files">

                    @foreach($parent->files as $file)

                        <li>{!! link_to_route($parent->type . '.file.show', $file->clean_filename, [$parent->id, $file->id]) !!}</li>

                    @endforeach

                </ul>

            </div>

        </div>

    </div>

@endif