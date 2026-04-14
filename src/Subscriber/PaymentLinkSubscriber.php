<?php

namespace App\Subscriber;

use App\Entity\PaymentLink;
use App\Service\Booking\MergedBookingService;
use App\Service\Booking\PaymentLinkService;
use App\Service\Payment\InvoiceNumberGeneratorService;
use Doctrine\Bundle\DoctrineBundle\EventSubscriber\EventSubscriberInterface;
use Doctrine\ORM\Event\PrePersistEventArgs;
use Doctrine\ORM\Event\PreUpdateEventArgs;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;

class PaymentLinkSubscriber implements EventSubscriberInterface
{
    /**
     * @var MergedBookingService
     */
    private $mergedBookingService;
    /**
     * @var InvoiceNumberGeneratorService
     */
    private $invoiceNumberGeneratorService;
    /**
     * @var PaymentLinkService
     */
    private $paymentLinkService;

    public function __construct(MergedBookingService $mergedBookingService, InvoiceNumberGeneratorService $invoiceNumberGeneratorService, PaymentLinkService $paymentLinkService)
    {
        $this->mergedBookingService = $mergedBookingService;
        $this->invoiceNumberGeneratorService = $invoiceNumberGeneratorService;
        $this->paymentLinkService = $paymentLinkService;
    }


    public function getSubscribedEvents(): array
    {
        return [
            Events::postLoad,
            Events::prePersist,
            Events::preUpdate,
        ];
    }

    public function postLoad(LifecycleEventArgs $args): void
    {
        $entity = $args->getObject();

        if (!$entity instanceof PaymentLink) {
            return;
        }

        $bookingInfo = $this->mergedBookingService->getBookingInfo($entity->getBookingRef());
        $entity->setBooking($bookingInfo);
        $this->paymentLinkService->fillAmountField($entity);
    }



    public function prePersist(PrePersistEventArgs $args): void
    {
        $entity = $args->getObject();

        if ($entity instanceof PaymentLink) {
            $this->invoiceNumberGeneratorService->assignInvoiceNumberToPaymentLink($entity);
        }
    }

    public function preUpdate(PreUpdateEventArgs $args): void
    {
        $entity = $args->getObject();

        if ($entity instanceof PaymentLink) {
            $this->invoiceNumberGeneratorService->assignInvoiceNumberToPaymentLink($entity);
        }
    }
}