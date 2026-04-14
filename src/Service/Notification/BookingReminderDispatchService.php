<?php

namespace App\Service\Notification;

use App\Entity\Booking\Booking;
use App\Entity\Booking\ManualBooking;
use App\Util\DateTimeImmutableHelper;
use App\Model\Booking\BookingInfo;
use App\Service\Booking\MergedBookingService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;

/**
 * Envoi unique des rappels pickup/return (email + WhatsApp) + mise à jour des flags CRM.
 * Utilisé par le batch planifié et les envois instantanés.
 */
class BookingReminderDispatchService
{
    private $mergedBookingService;
    private $notificationChannelResolver;
    private $entityManager;
    private $logger;

    public function __construct(
        MergedBookingService $mergedBookingService,
        NotificationChannelResolver $notificationChannelResolver,
        EntityManagerInterface $entityManager,
        LoggerInterface $logger
    ) {
        $this->mergedBookingService = $mergedBookingService;
        $this->notificationChannelResolver = $notificationChannelResolver;
        $this->entityManager = $entityManager;
        $this->logger = $logger;
    }

    /**
     * @return array{email_sent:bool,whatsapp_sent:bool,skipped:bool,failed:bool}
     */
    public function dispatchForReference(
        string $reference,
        string $notificationType,
        \DateTimeImmutable $windowStart,
        \DateTimeImmutable $windowEnd,
        \DateTimeImmutable $runAt,
        bool $enforceWindow
    ): array {
        $result = ['email_sent' => false, 'whatsapp_sent' => false, 'skipped' => false, 'failed' => false];

        try {
            $bookingInfo = $this->mergedBookingService->getBookingInfo($reference);
            if (!$bookingInfo) {
                $result['skipped'] = true;

                return $result;
            }

            if ($enforceWindow) {
                if (!$this->isBookingInTargetWindow($bookingInfo, $notificationType, $windowStart, $windowEnd, $runAt)) {
                    $result['skipped'] = true;

                    return $result;
                }
            } elseif (!$this->isEligibleForInstantReminder($bookingInfo, $notificationType, $runAt)) {
                $result['skipped'] = true;

                return $result;
            }

            $commonBooking = $bookingInfo->getCommonBooking();
            if (!$commonBooking) {
                $result['failed'] = true;
                $this->logger->error('Missing commonBooking for reminder', [
                    'reference' => $reference,
                    'notificationType' => $notificationType,
                ]);

                return $result;
            }

            $bookingForTemplate = $notificationType === 'pickup_reminder'
                ? $bookingInfo->getPickupInfo()
                : $bookingInfo->getReturnInfo();

            $renter = $bookingInfo->getRenter();
            $customerName = $renter && method_exists($renter, 'getFullName') ? $renter->getFullName() : null;
            $customerEmail = $renter && method_exists($renter, 'getEmail') ? $renter->getEmail() : null;
            $customerPhone = $renter && method_exists($renter, 'getPhone') ? $renter->getPhone() : null;

            $context = [
                'booking' => $bookingForTemplate,
                'reference' => $reference,
                'customerName' => $customerName,
                'customerEmail' => $customerEmail,
                'customerPhone' => $customerPhone,
                'notificationType' => $notificationType,
            ];

            $sentAt = new \DateTimeImmutable();

            if ($customerEmail && $this->shouldSendEmail($commonBooking, $notificationType)) {
                $this->notificationChannelResolver->resolve('email', $notificationType)->send($context);
                $this->markEmailSent($commonBooking, $notificationType, $sentAt);
                $result['email_sent'] = true;
            }

            if ($customerPhone && $this->shouldSendWhatsapp($commonBooking, $notificationType)) {
                $this->notificationChannelResolver->resolve('whatsapp', $notificationType)->send($context);
                $this->markWhatsappSent($commonBooking, $notificationType, $sentAt);
                $result['whatsapp_sent'] = true;
            }

            $this->syncManualReminderFlags(
                $bookingInfo,
                $notificationType,
                $result['email_sent'] || $result['whatsapp_sent'],
                $sentAt
            );
        } catch (\Throwable $e) {
            $result['failed'] = true;
            $this->logger->error('Error sending booking reminder', [
                'reference' => $reference,
                'notificationType' => $notificationType,
                'error' => $e->getMessage(),
            ]);
        }

        return $result;
    }

    public function clearPickupReminderFlags($commonBooking, ?ManualBooking $manualBooking): void
    {
        $commonBooking->setPickupReminderEmailSentAt(null);
        $commonBooking->setPickupReminderWhatsappSentAt(null);
        if ($manualBooking) {
            $manualBooking->setPickupReminderSentAt(null);
        }
    }

    public function clearReturnReminderFlags($commonBooking, ?ManualBooking $manualBooking): void
    {
        $commonBooking->setReturnReminderEmailSentAt(null);
        $commonBooking->setReturnReminderWhatsappSentAt(null);
        if ($manualBooking) {
            $manualBooking->setReturnReminderSentAt(null);
        }
    }

    /**
     * Hors batch : pickup futur pour pickup_reminder ; retour avec prise en charge déjà passée pour return_reminder.
     */
    public function isEligibleForInstantReminder(
        BookingInfo $bookingInfo,
        string $notificationType,
        \DateTimeImmutable $runAt
    ): bool {
        $runTs = $runAt->getTimestamp();

        if ($notificationType === 'pickup_reminder') {
            $pickup = $bookingInfo->getPickupDate();
            if (!$pickup instanceof \DateTimeInterface) {
                return false;
            }

            return DateTimeImmutableHelper::fromInterface($pickup)->getTimestamp() > $runTs;
        }elseif ($notificationType === 'return_reminder') {
            $return = $bookingInfo->getReturnDate();
            if (!$return instanceof \DateTimeInterface) {
                return false;
            }

            return DateTimeImmutableHelper::fromInterface($return)->getTimestamp() > $runTs;
        }

        return false;
    }

    public function isBookingInTargetWindow(
        BookingInfo $bookingInfo,
        string $notificationType,
        \DateTimeImmutable $windowStart,
        \DateTimeImmutable $windowEnd,
        \DateTimeImmutable $runAt
    ): bool {
        if ($notificationType === 'pickup_reminder') {
            $pickup = $bookingInfo->getPickupDate();
            if (!$pickup instanceof \DateTimeInterface) {
                return false;
            }
            $t = DateTimeImmutableHelper::fromInterface($pickup)->getTimestamp();

            return $t >= $windowStart->getTimestamp() && $t <= $windowEnd->getTimestamp();
        } elseif ($notificationType === 'return_reminder') {
            $return = $bookingInfo->getReturnDate();
            if (!$return instanceof \DateTimeInterface) {
                return false;
            }
            $t = DateTimeImmutableHelper::fromInterface($return)->getTimestamp();

            return $t >= $windowStart->getTimestamp() && $t <= $windowEnd->getTimestamp();
        }

        return false;
    }

    private function shouldSendEmail(Booking $commonBooking, string $notificationType): bool
    {
        if ($notificationType === 'pickup_reminder') {
            return $commonBooking->getPickupReminderEmailSentAt() === null;
        }

        return $commonBooking->getReturnReminderEmailSentAt() === null;
    }

    private function shouldSendWhatsapp(Booking $commonBooking, string $notificationType): bool
    {
        if ($notificationType === 'pickup_reminder') {
            return $commonBooking->getPickupReminderWhatsappSentAt() === null;
        }

        return $commonBooking->getReturnReminderWhatsappSentAt() === null;
    }

    private function markEmailSent(Booking $commonBooking, string $notificationType, \DateTimeImmutable $sentAt): void
    {
        if ($notificationType === 'pickup_reminder') {
            $commonBooking->setPickupReminderEmailSentAt($sentAt);

            return;
        }
        $commonBooking->setReturnReminderEmailSentAt($sentAt);
    }

    private function markWhatsappSent(Booking $commonBooking, string $notificationType, \DateTimeImmutable $sentAt): void
    {
        if ($notificationType === 'pickup_reminder') {
            $commonBooking->setPickupReminderWhatsappSentAt($sentAt);

            return;
        }
        $commonBooking->setReturnReminderWhatsappSentAt($sentAt);
    }

    private function syncManualReminderFlags(
        BookingInfo $bookingInfo,
        string $notificationType,
        bool $anyChannelSent,
        \DateTimeImmutable $sentAt
    ): void {
        if (!$anyChannelSent) {
            return;
        }

        $booking = $bookingInfo->getBooking();
        if (!$booking instanceof ManualBooking) {
            return;
        }

        if ($notificationType === 'pickup_reminder') {
            $booking->setPickupReminderSentAt($sentAt);

            return;
        }

        $booking->setReturnReminderSentAt($sentAt);
    }
}
