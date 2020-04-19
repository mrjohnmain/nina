<?php

namespace App;

class Subscription extends Base
{
    use \App\Trt\Ownable;

    protected $dates = ['ends_at', 'trial_ends_at'];
}
