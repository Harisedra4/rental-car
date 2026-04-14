<?php
namespace App\Subscriber;

use App\Entity\Booking\BookingStatus as BookingStatusEntity;
use App\Constant\BookingStatus as BookingStatusConstant;

use App\Service\Booking\Closure\BookingClosureEmailService;
use App\Service\Booking\Closure\BookingClosureValidator;
use App\Entity\Booking\Booking;
use App\Service\Booking\MergedBookingService;
use Doctrine\Bundle\DoctrineBundle\EventSubscriber\EventSubscriberInterface;
use Doctrine\ORM\Event\PostUpdateEventArgs;
use Doctrine\ORM\Event\PreUpdateEventArgs;
use Doctrine\ORM\Events;


class BookingClosureSubscriber implements EventSubscriberInterface
{


    /** @var BookingClosureValidator */
    private $validator;

    /** @var BookingClosureEmailService */
    private $emailService;

    /** @var MergedBookingService */
    private $mergedBookingService;

    public function __construct(
        BookingClosureValidator $validator,
        BookingClosureEmailService $emailService,
        MergedBookingService $mergedBookingService
    ) {
        $this->validator = $validator;
        $this->emailService = $emailService;
        $this->mergedBookingService = $mergedBookingService;
    }

    public function getSubscribedEvents(): array
    {
        return [
            Events::preUpdate,
            Events::postUpdate,
        ];
    }

    public function preUpdate(PreUpdateEventArgs $args): void
    {

        $entity = $args->getObject();

        if (!$entity instanceof BookingStatusEntity) {

            return;
        }

        if (!$args->hasChangedField('status')) {
            return;
        }

        $newStatus = $args->getNewValue('status');

        if ($newStatus !== BookingStatusConstant::STATUS_CLOSED) {
            return;
        }

        $bookingInfo = $this->mergedBookingService->getBookingInfo($entity->getBookingReference());

        $validation = $this->validator->validate($bookingInfo);

        if (!$validation['valid']) {
            throw new \DomainException($validation['error']);
        }
    }

    public function postUpdate(PostUpdateEventArgs $args): void
    {
        $entity = $args->getObject();


        if (!$entity instanceof BookingStatusEntity) {
            return;
        }


        if ($entity->getStatus() !== BookingStatusConstant::STATUS_CLOSED) {
            return;
        }

        $bookingInfo = $this->mergedBookingService->getBookingInfo($entity->getBookingReference());

        $this->emailService->sendAgreementEmail($bookingInfo);
    }
}
