<?php

namespace App;

class Order extends Base
{
    use Trt\Ownable;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    /*
     * Ship
     * @return boolean
     */
    public function ship() {
        $this->update(['shipped_at' => now()]);
    }

    /*
     * Charge
     * @return boolean
     */
    public function charge() {
        $this->update(['charged_at' => now()]);
    }

    /*
     * Cancel
     * @return boolean
     */
    public function cancel() {
        $this->update(['cancelled_at' => now()]);
    }
}
