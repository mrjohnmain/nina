<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Form extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Ownable;
    use \MrJohnMain\Nina\Traits\Mediable;
    use \MrJohnMain\Nina\Traits\Orderable;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \MrJohnMain\Nina\Traits\Identifiable;
    use \MrJohnMain\Nina\Traits\Referenceable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Field relationship
     */
    public function fields() {
        return $this->hasMany(FormField::class)->sequenced();
    }

    /*
     * Active field relationship
     */
    public function activeFields() {
        return $this->fields()->active();
    }

    /*
     * Active field relationship
     */
    public function requiredFields() {
        return $this->activeFields()->required();
    }

    /*
     * Text field relationship
     */
    public function textFields() {
        return $this->activeFields()->whereIn('type', ['text', 'textarea']);
    }

    /*
     * Response relationship
     */
    public function responses() {
        return $this->hasMany(FormResponse::class)->orderBy('id', 'desc')->where('blacklist', false);
    }

    /*
     * Blacklisted response relationship
     */
    public function blacklistedResponses() {
        return $this->hasMany(FormResponse::class)->orderBy('id', 'desc')->where('blacklist', true);
    }

    /*
     * Blacklist relationship
     */
    public function blacklists() {
        return $this->hasMany(FormBlacklist::class);
    }
}
