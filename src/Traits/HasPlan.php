<?php

namespace MrJohnMain\Nina\Traits;

use Illuminate\Support\Facades\DB;
use MrJohnMain\Nina\Library\Billing;
use MrJohnMain\Nina\Models\UsageEvent;

/**
 * What someone's plan lets them do, from the plans in nina.plans. Admins count as paying.
 *
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
trait HasPlan {

    public function onPaidPlan() {
        return $this->isAdmin() || $this->subscribed(Billing::SUBSCRIPTION);
    }

    public function onGracePeriod() {
        $subscription = $this->subscription(Billing::SUBSCRIPTION);

        return $subscription && $subscription->onGracePeriod();
    }

    /*
     * The plan this person is on
     * @return array
     */
    public function plan() {
        return config('nina.plans.' . config($this->onPaidPlan() ? 'nina.billing.paid-plan' : 'nina.billing.free-plan')) ?? [];
    }

    /*
     * A limit from their plan. A parameter named in nina.billing.limit-overrides lets
     * an admin give one person something different
     * @param string $key Limit
     * @return mixed
     */
    public function limit($key) {
        if(($parameter = config('nina.billing.limit-overrides.' . $key)) && ($granted = $this->getParameterValue($parameter)) !== null) {
            return (int) $granted;
        }

        return $this->plan()['limits'][$key] ?? null;
    }

    /*
     * How many times they have done something this month
     * @param string $action Action
     * @return integer
     */
    public function usedThisMonth($action) {
        return UsageEvent::where('user_id', $this->id)
                            ->where('action', $action)
                            ->where('created_at', '>=', now()->startOfMonth())
                            ->count();
    }

    /*
     * Check whether they can do something again this month, where no limit means they can
     * @param string $action Action
     * @param string $limit Limit
     * @return boolean
     */
    public function hasAllowance($action, $limit) {
        $allowed = $this->limit($limit);

        return $allowed === null || $this->usedThisMonth($action) < $allowed;
    }

    public function recordUsage($action) {
        return UsageEvent::create(['user_id' => $this->id, 'action' => $action]);
    }

    /*
     * Use up part of an allowance, locked so that two requests at once cannot both take the last.
     * Delete what this returns if the work then fails
     * @param string $action Action
     * @param string $limit Limit
     * @return \MrJohnMain\Nina\Models\UsageEvent|null
     */
    public function reserveUsage($action, $limit) {
        return DB::transaction(function() use ($action, $limit) {
            static::lockForUpdate()->find($this->id);

            return $this->hasAllowance($action, $limit) ? $this->recordUsage($action) : null;
        });
    }
}
