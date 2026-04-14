<?php

namespace App\EventListener;

use App\Entity\Booking\Billing;
use App\Service\Booking\MergedBookingService;
use App\Service\Payment\BillingPaymentSyncScheduler;
use App\Service\Payment\PaymentBillingSyncService;
use Doctrine\Common\EventSubscriber;
use Doctrine\ORM\Event\PostFlushEventArgs;
use Doctrine\ORM\Events;
/**
 * Exécute la sync facture → paiement une fois par flush (Billing + BillingItem).
 */
class BillingPaymentPostFlushSyncSubscriber implements EventSubscriber
{
    /**
     * @var PaymentBillingSyncService
     */
    private $syncService;

    /**
     * @var MergedBookingService
     */
    private $mergedBookingService;

    /**
     * @var BillingPaymentSyncScheduler
     */
    private $scheduler;

    public function __construct(
        PaymentBillingSyncService $syncService,
        MergedBookingService $mergedBookingService,
        BillingPaymentSyncScheduler $scheduler
    ) {
        $this->syncService = $syncService;
        $this->mergedBookingService = $mergedBookingService;
        $this->scheduler = $scheduler;
    }

    public function getSubscribedEvents()
    {
        return [
            Events::postFlush => 'postFlush',
        ];
    }

    public function postFlush(PostFlushEventArgs $args): void
    {
        $pending = $this->scheduler->drain();
        if (empty($pending)) {
            return;
        }

        $em = $args->getEntityManager();
        $needsFlush = false;
        foreach ($pending as $billing) {
            if (!$billing instanceof Billing || !$em->contains($billing)) {
                continue;
            }
            $manualBooking = $billing->getManualBooking();
            if (!$manualBooking) {
                continue;
            }
            $bookingInfo = $this->mergedBookingService->getBookingInfo($manualBooking->getReference());
            if (!$bookingInfo) {
                continue;
            }
            $booking = $bookingInfo->getCommonBooking();
            if (!$booking || !$booking->getPayment()) {
                continue;
            }
            $this->syncService->syncPaymentFromBilling($booking->getPayment(), $billing);
            $needsFlush = true;
        }
        if ($needsFlush) {
            $em->flush();
        }
    }
}
