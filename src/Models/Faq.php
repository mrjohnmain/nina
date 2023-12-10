<?php

namespace MrJohnMain\Nina\Models;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
class Faq extends Base
{
    use \MrJohnMain\Nina\Traits\Active;
    use \MrJohnMain\Nina\Traits\Editable;
    use \MrJohnMain\Nina\Traits\Mediable;
    use \MrJohnMain\Nina\Traits\Sequenced;
    use \MrJohnMain\Nina\Traits\Contentable;
    use \MrJohnMain\Nina\Traits\Identifiable;
    use \Illuminate\Database\Eloquent\SoftDeletes;
}
