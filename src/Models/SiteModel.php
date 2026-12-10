<?php

namespace MrJohnMain\Nina\Models;

/**
 * A starting point for a site's own models, which gets an owner and a place in a
 * sequence automatically, if its table has those columns.
 */
abstract class SiteModel extends Base
{
    use \MrJohnMain\Nina\Traits\Ownable;
    use \MrJohnMain\Nina\Traits\Sequenced;
}
