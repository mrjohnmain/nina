{{-- One choice in the buying form, such as a size. Needs $product, $type, its $options and $options_sold_out --}}
<div class="mb-2">
    <label for="buy-option-{{ $product->id }}-{{ $type }}" class="form-label">{{ $options->first()->optionType->name }}</label>
    <select id="buy-option-{{ $product->id }}-{{ $type }}" name="options[{{ $type }}]" class="form-select product-option" autocomplete="off" required>
        <option value="">Select...</option>
        @foreach($options as $option)
            {? $change = $option->difference($product) ?}
            {? $change_shown = Prices::displayMinor(abs(Prices::convert(\MrJohnMain\Nina\Library\OrderTotals::withVat($change, $product->vat_percentage)))) ?}
            <option value="{{ $option->id }}" data-difference="{{ $change }}" @disabled($options_sold_out->contains($option->id))>{{ $option->value->name }}{{ $change ? ' (' . ($change > 0 ? '+' : '-') . $change_shown . ')' : '' }}{{ $options_sold_out->contains($option->id) ? ', sold out' : '' }}</option>
        @endforeach
    </select>
</div>
