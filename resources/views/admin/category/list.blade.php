@if($categories->count())

    <p>Select a category to edit</p>

    <div class="accordion sortable" id="accordion-category" data-url="{{ route('admin.category.sort') }}">

        @foreach($categories as $index => $category)

            <div class="card record-container" id="category_id_{{ $category->id}}">

                <div class="card-header" id="category-heading-{{ $category->id }}">
                    <h4 class="mb-0 clickable hover-collapse">
                        <div class="float-right">

                            <i class="far fa-{{ $category->active ? 'check-' : '' }}square" title="{{ $category->active ? 'Active' : 'Inactive' }}"></i>

                        </div>
                        <a data-toggle="collapse" data-target="#category-{{ $category->id }}" aria-expanded="true" aria-controls="category-{{ $category->id }}">
                            {{ $category->name }} 

                            @if($category->parent)

                                <span class="small">{{ $category->parents->pluck('name')->implode(' : ') }}</span>

                            @endif
                        </a>
                        <div class="collapse edit-navigation" id="category-{{ $category->id }}">

                            {!! link_to_route('admin.category.edit', 'edit', [$category->id], ['title' => 'Click to edit category', 'class' => 'modal-toggle', 'data-toggle' => 'modal', 'data-target' => '#remote-modal']) !!}
                            |
                            {!! link_to_route('admin.category.destroy', 'delete', [$category->id], ['class' => 'delete', 'title' => 'Delete Category', 'data-type' => 'category']) !!}

                        </div>
                    </h4>
                </div>

                <div id="category-{{ $category->id }}" class="collapse {{ $index == 0 ? 'show' : '' }}" aria-labelledby="category-heading-{{ $category->id }}" data-parent="#accordion-category">
                    <div class="card-body">
                        {!! nl2br(htmlentities($category->content)) !!}
                    </div>
                </div>
            </div>

        @endforeach

    </div>

@else

    <div class="form-text text-muted">There are no categories in the system</div>

@endif