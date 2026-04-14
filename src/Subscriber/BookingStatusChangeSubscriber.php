<?php

namespace App\Subscriber;

use App\Constant\BookingStatus;
use App\Entity\Equipment\Equipment;
use App\Entity\Pickup\Pickup;
use App\Entity\Returns\Returns;
use App\Service\Booking\MergedBookingService;
use Doctrine\Bundle\DoctrineBundle\EventSubscriber\EventSubscriberInterface;
use Doctrine\ORM\Event\PostPersistEventArgs;
use Doctrine\ORM\Event\PostUpdateEventArgs;
use Doctrine\ORM\Events;

class BookingStatusChangeSubscriber implements EventSubscriberInterface
{
    /**
     * @var MergedBookingService
     */
    private $mergedBookingService;

    public function __construct(MergedBookingService $mergedBookingService)
    {
        $this->mergedBookingService = $mergedBookingService;
    }
    /**
     * {@inheritdoc}
     */
    public function getSubscribedEvents(): array
    {
        return [
            Events::postPersist,
            Events::postUpdate,
        ];
    }

    public function postUpdate(PostUpdateEventArgs $args): void
    {
        $entity = $args->getObject();

        if ($entity instanceof Pickup) {
            $this->handleChangeBookingStatus($entity->getBooking()->getReference());
        }

        if ($entity instanceof Equipment) {
            $reference = null;
            $status = null;
            if ($entity->getPickup()) {
                $reference = $entity->getPickup()->getBooking()->getReference();
                $status = BookingStatus::STATUS_CHECKED_OUT;
            } elseif ($entity->getReturns()) {
                $reference = $entity->getReturns()->getBooking()->getReference();
                $status = BookingStatus::STATUS_CHECKED_IN;
            }
            if ($reference) {
                $this->handleChangeBookingStatus($reference, $status);
            }
        }

        if ($entity instanceof Returns) {
            $this->handleChangeBookingStatus($entity->getBooking()->getReference(), BookingStatus::STATUS_CHECKED_IN);
        }
    }

    public function postPersist(PostPersistEventArgs $args): void
    {
        $entity = $args->getObject();

        if ($entity instanceof Pickup) {
            $this->handleChangeBookingStatus($entity->getBooking()->getReference());
        }

        if ($entity instanceof Equipment) {
            $reference = null;
            $status = null;
            if ($entity->getPickup()){
                $reference = $entity->getPickup()->getBooking()->getReference();
                $status = BookingStatus::STATUS_CHECKED_OUT;
            }elseif ($entity->getReturns()){
                $reference = $entity->getReturns()->getBooking()->getReference();
                $status = BookingStatus::STATUS_CHECKED_IN;
            }
            if ($reference){
                $this->handleChangeBookingStatus($reference, $status);
            }
        }

        if ($entity instanceof Returns) {
            $this->handleChangeBookingStatus($entity->getBooking()->getReference(), BookingStatus::STATUS_CHECKED_IN);
        }
    }

    private function handleChangeBookingStatus($reference,?string $status = BookingStatus::STATUS_CHECKED_OUT): void
    {
        $this->mergedBookingService->changeStatus($reference, $status);
    }
}
