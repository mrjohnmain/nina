<?php

namespace MrJohnMain\Nina\Models;

class Faq extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Sequenced;
    use \Illuminate\Database\Eloquent\SoftDeletes;
}
