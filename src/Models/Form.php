<?php

namespace MrJohnMain\Nina\Models;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use MrJohnMain\Nina\Observers\MediableObserver;
use MrJohnMain\Nina\Observers\IdentifiableObserver;
use MrJohnMain\Nina\Observers\FormObserver;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
#[ObservedBy([MediableObserver::class])]
#[ObservedBy([IdentifiableObserver::class])]
#[ObservedBy([FormObserver::class])]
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
        return $this->hasMany(FormResponse::class)->orderBy('id', 'desc');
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

    /*
     * Check if should blacklist
     * @param FormResponse $response Form response
     * @return string
     */
    public function shouldBlacklist(FormResponse $response) {

        foreach ($this->blacklists as $blacklist) {
            if($blacklist->test($response)) {
                return $blacklist->pattern;
            }
        }

        $blacklist_file = base_path() . DIRECTORY_SEPARATOR . 'blacklist';

        $patterns = collect([]);

        if(is_file($blacklist_file)) {
            $patterns = collect(preg_split('/\n|\r/', file_get_contents($blacklist_file)))->filter();
        }

        foreach ($this->textFields as $field) {

            if($value = $response->valueFor($field)) {

                if(strlen($value) < 2) {
                    return $value;
                }

                if(!preg_match('/^[\p{Latin}\p{P}0-9\s\£\$\^\`\~]+$/', $value)) {
                    return 'Character Set';
                }

                if($patterns->isNotEmpty()) {

                    $matches = $patterns->filter(function($pattern) use ($value) {
                        return stripos($value, $pattern) !== false;
                    });

                    if($matches->isNotEmpty()) {
                        return $matches->implode(', ');
                    }
                }
            }
        }

        return false;
    }
}
