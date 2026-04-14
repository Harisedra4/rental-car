<?php

namespace App\Subscriber;

use App\Entity\Booking\BookingStatus;
use App\Entity\Booking\ManualBooking;
use App\Legacy\Entity\Booking\Booking;
use App\Repository\Booking\BookingStatusRepository;
use Doctrine\Bundle\DoctrineBundle\EventSubscriber\EventSubscriberInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Event\PostFlushEventArgs;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;

class ManualBookingSubscriber implements EventSubscriberInterface
{
    private $toPersist = [];

    /**
     * @var BookingStatusRepository
     */
    private $bookingStatusRepository;
    /**
     * @var EntityManagerInterface
     */
    private $entityManager;

    public function __construct(BookingStatusRepository $bookingStatusRepository, EntityManagerInterface $entityManager)
    {
        $this->bookingStatusRepository = $bookingStatusRepository;
        $this->entityManager = $entityManager;
    }

    public function getSubscribedEvents(): array
    {
        return [
            Events::postLoad,
            Events::postFlush
        ];
    }

    public function postLoad(LifecycleEventArgs $args): void
    {
        $entity = $args->getObject();

        if (!$entity instanceof ManualBooking && !$entity instanceof Booking) {
            return;
        }

        $bookingStatus = $this->bookingStatusRepository->findOneBy([
            'bookingReference' => $entity->getReference()
        ]);

        if ($bookingStatus) {
            if (method_exists($entity, 'setBookingStatus')) {
                $entity->setBookingStatus($bookingStatus);
            }

            return;
        }

        $bookingStatus = method_exists($entity, 'getBookingStatus') && $entity->getBookingStatus() ? $entity->getBookingStatus() : new BookingStatus();
        $bookingStatus->setBookingReference($entity->getReference())
            ->setStatus('pending')
            ->setBookingType('manual')
        ;

        if (method_exists($entity, 'setBookingStatus')) {
            $entity->setBookingStatus($bookingStatus);
        }

        $this->toPersist[] = $bookingStatus;
    }

    public function postFlush(PostFlushEventArgs $args): void
    {
        if (empty($this->toPersist)) {
            return;
        }

        $em = $args->getObjectManager();

        foreach ($this->toPersist as $entity) {
            $em->persist($entity);
        }

        $this->toPersist = [];
        $em->flush();
    }
}
