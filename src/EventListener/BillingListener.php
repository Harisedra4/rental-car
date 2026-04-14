<?php

namespace App\EventListener;

use App\Entity\Booking\Billing;
use App\Service\Booking\MergedBookingService;
use App\Service\Payment\BillingPaymentSyncScheduler;
use App\Service\Payment\PaymentBillingSyncService;
use Doctrine\ORM\Event\PreUpdateEventArgs;
use Doctrine\ORM\Event\PostUpdateEventArgs;

class BillingListener
{
    /**
     * @var PaymentBillingSyncService
     */
    private $syncService;

    /**
     * @var BillingPaymentSyncScheduler
     */
    private $scheduler;

    public function __construct(
        PaymentBillingSyncService $syncService,
        BillingPaymentSyncScheduler $scheduler
    ) {
        $this->syncService = $syncService;
        $this->scheduler = $scheduler;
    }

    public function preUpdate(Billing $billing, PreUpdateEventArgs $args): void
    {
        $changeSet = $args->getEntityChangeSet();
        if (!$this->syncService->hasRelevantBillingChanges($changeSet)) {
            return;
        }

        $billing->__needsPaymentSync = true;
    }

    public function postUpdate(Billing $billing, PostUpdateEventArgs $args): void
    {
        if (!isset($billing->__needsPaymentSync) || !$billing->__needsPaymentSync) {
            return;
        }

        unset($billing->__needsPaymentSync);
        $this->scheduler->schedule($billing);
    }
}