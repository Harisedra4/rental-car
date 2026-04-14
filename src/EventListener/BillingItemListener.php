<?php

namespace App\EventListener;

use App\Entity\Booking\BillingItem;
use App\Service\Payment\BillingPaymentSyncScheduler;
use Doctrine\ORM\Event\LifecycleEventArgs;

class BillingItemListener
{
    /**
     * @var BillingPaymentSyncScheduler
     */
    private $scheduler;

    public function __construct(BillingPaymentSyncScheduler $scheduler)
    {
        $this->scheduler = $scheduler;
    }

    public function postPersist(BillingItem $item, LifecycleEventArgs $args): void
    {
        $billing = $item->getBilling();
        if ($billing) {
            $this->scheduler->schedule($billing);
        }
    }

    public function postUpdate(BillingItem $item, LifecycleEventArgs $args): void
    {
        $billing = $item->getBilling();
        if ($billing) {
            $this->scheduler->schedule($billing);
        }
    }

    public function preRemove(BillingItem $item, LifecycleEventArgs $args): void
    {
        $billing = $item->getBilling();
        if ($billing) {
            $this->scheduler->schedule($billing);
        }
    }
}
