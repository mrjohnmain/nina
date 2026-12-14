<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class BasketItem extends Base
{
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /** So that a basket someone is still using is not cleared away */
    protected $touches = ['basket'];

    /*
     * Basket relationship
     */
    public function basket() {
        return $this->belongsTo(Basket::class);
    }

    /*
     * Product relationship
     */
    public function product() {
        return $this->belongsTo(Product::class);
    }

    /*
     * Option relationship, including any deleted since, so that they are noticed
     */
    public function options() {
        return $this->belongsToMany(ProductOption::class, 'basket_item_options')->withTrashed();
    }

    /*
     * VAT rate relationship
     */
    public function vatRate() {
        return $this->belongsTo(VatRate::class);
    }

    /**
     * What it is, with any options
     * @return string
     */
    public function getNameAttribute() {
        $name = $this->product?->name ?? 'Something we no longer sell';

        return $this->options->isEmpty() ? $name : $name . ' (' . $this->options->sortBy('name')->pluck('name')->implode(', ') . ')';
    }

    /**
     * Today's price of one, including VAT, in the visitor's currency
     * @return float
     */
    public function getPriceAttribute() {
        return $this->product?->priceFor($this->options) ?? 0.0;
    }

    /**
     * Today's percentage of VAT
     * @return float
     */
    public function getRateAttribute() {
        return $this->product?->vat_percentage ?? 0.0;
    }

    /**
     * Check if it is for the same thing, with the same options
     * @param \MrJohnMain\Nina\Models\Product $product Product
     * @param iterable $options Options
     * @return boolean
     */
    public function isFor($product, $options) {
        return $this->product_id === $product->id && $this->options->pluck('id')->sort()->values()->all() === collect($options)->pluck('id')->sort()->values()->all();
    }

    /**
     * Why it cannot be bought, if it cannot. Things can change while they are in a basket
     * @return string|null
     */
    public function getProblemAttribute() {
        return $this->availabilityProblem() ?: $this->choiceProblem() ?: $this->stockProblem() ?: $this->limitProblem();
    }

    protected function availabilityProblem() {
        $gone = !$this->product?->is_visible
            || $this->options->contains(fn($option) => !$option->is_available || $option->product_id !== $this->product_id)
            || $this->price <= 0;

        return $gone ? $this->name . ' is no longer available.' : null;
    }

    protected function choiceProblem() {
        $chosen = $this->options->countBy('product_option_type_id');
        $wrong = $this->product->optionGroups()->filter(fn($options, $type) => $chosen->get($type) !== 1)->map(fn($options) => $options->first()->optionType->name);

        return $wrong->isEmpty() ? null : 'Please choose one ' . $wrong->implode(' and one ') . ' for ' . $this->product->name . '.';
    }

    /** Another line can be using the same stock, such as a small and a large that are both red */
    protected function stockProblem() {
        if(!config('nina.commerce.track-stock')) {
            return null;
        }

        // Lines for the same combination are the same line, so nothing else here can share its stock
        if($this->product->combines($this->options)) {
            $stock = $this->product->stockFor($this->options);

            return $this->quantity <= $stock ? null : ($stock ? 'There ' . ($stock === 1 ? 'is' : 'are') . ' only ' . $stock . ' of ' . $this->name . ' left.' : $this->name . ' has sold out.');
        }

        $others = $this->basket ? $this->basket->items()->whereKeyNot($this->id)->where('product_id', $this->product_id)->with('options')->get() : collect();

        foreach($this->options->isEmpty() ? [null] : $this->options as $option) {
            $stock = $this->product->stockFor($option ? [$option] : []);
            $used = $others->filter(fn($item) => $option ? $item->options->contains('id', $option->id) : $item->options->isEmpty())->sum('quantity');

            if($stock === 0) {
                return $this->name . ' has sold out.';
            }

            if($this->quantity > $stock - $used) {
                return 'There ' . ($stock === 1 ? 'is' : 'are') . ' only ' . $stock . ' of ' . ($option ? $this->product->name . ' in ' . $option->name : $this->name) . ' left' . ($used ? ', and your basket already has ' . $used . '.' : '.');
            }
        }

        return null;
    }

    protected function limitProblem() {
        $most = config('nina.commerce.max-quantity');

        return $this->quantity > $most ? 'You can buy up to ' . $most . ' of ' . $this->name . ' at once.' : null;
    }
}
