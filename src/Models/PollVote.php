<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class PollVote extends Base
{
    public function option() {
        return $this->belongsTo(PollOption::class, 'poll_option_id');
    }
}
