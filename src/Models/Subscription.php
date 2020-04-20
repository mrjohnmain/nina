<?php

namespace MrJohnMain\Nina\Models;

class Subscription extends Base
{
    use \MrJohnMain\Nina\Traits\Ownable;

    protected $dates = ['ends_at', 'trial_ends_at'];
}
