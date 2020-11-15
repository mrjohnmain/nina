<?php

namespace MrJohnMain\Nina\Traits;

use \MrJohnMain\Nina\Models\PurchaseUrl;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait Purchasable {

    /**
     * Purchase URL relationship
     */
    public function purchaseUrls()
    {
        return $this->morphMany(PurchaseUrl::class, 'purchasable');
    }

    /**
     * Active purchase URL relationship
     */
    public function activePurchaseUrls()
    {
        return $this->purchaseUrls()->where('purchase_urls.active', true);
    }

    /*
     * Save purchase urls
     * @param \Request $request Request
     */
    public function savePurchaseUrls($request) {
        if(is_array($request->purchase_url_delete)) {
            collect($request->purchase_url_delete)->each(function($id) {
                if(!is_numeric($id))
                    return;

                if($purchase_url = $this->purchaseUrls()->where('id', $id)->first())
                    $purchase_url->delete();
            });
        }

        if(is_array($request->purchase_url_id)) {

            foreach($request->purchase_url_id as $id) {

                if($request->input('purchase_url_url.' . $id)) {

                    $purchase_url = false;

                    if(is_numeric($id))
                        $purchase_url = PurchaseUrl::find($id);

                    if(!$purchase_url)
                        $purchase_url = new PurchaseUrl();

                    $purchase_url->url = $request->input('purchase_url_url.' . $id);
                    $purchase_url->label = $request->input('purchase_url_label.' . $id);
                    $purchase_url->active = $request->input('purchase_url_active.' . $id) ?: false;

                    $this->purchaseUrls()->save($purchase_url);
                }
            }
        }
    }

}
