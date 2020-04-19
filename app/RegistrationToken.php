<?php

namespace App;

class RegistrationToken extends Base
{
    use \App\Trt\Ownable;

    protected $dates = ['expires_at', 'used_at']
}
