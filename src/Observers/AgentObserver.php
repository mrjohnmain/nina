<?php

namespace MrJohnMain\Nina\Observers;

use MrJohnMain\Nina\Models\Base;
use Jenssegers\Agent\Agent;

class AgentObserver
{
    /**
     * Handle the "creating" event.
     *
     * @param \App\Model\Base  $record
     * @return void
     */
    public function creating(Base $record)
    {
        $agent = new Agent();
        $record->device = $agent->device();
        $record->platform = $agent->platform();
        $record->platform_version = $agent->version($agent->platform());
        $record->browser = $agent->browser();
        $record->browser_version = $agent->version($agent->browser());
    }
}