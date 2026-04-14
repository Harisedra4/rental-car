<?php

namespace App\Command;

use App\Service\Notification\BookingReminderNotificationService;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Lock\LockFactory;

class SendBookingRemindersCommand extends Command
{
    protected static $defaultName = 'app:send-booking-reminders';
    protected static $defaultDescription = 'Send pickup and return reminders (WhatsApp + Email) at precise minute intervals J+N (manual + legacy; see config/packages/booking_reminder.yaml)';

    private $bookingReminderNotificationService;
    private $lockFactory;

    public function __construct(
        BookingReminderNotificationService $bookingReminderNotificationService,
        LockFactory $lockFactory
    ) {
        parent::__construct();
        $this->bookingReminderNotificationService = $bookingReminderNotificationService;
        $this->lockFactory = $lockFactory;
    }

    protected function configure(): void
    {
        $this->setDescription(self::$defaultDescription);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        // Acquérir un lock avec timeout de 5 minutes pour éviter exécutions concurrentes
        $lock = $this->lockFactory->createLock('booking_reminders_execution', 300);

        if (!$lock->acquire()) {
            $io->warning('Another instance is already running. Skipping execution.');
            return 0;
        }

        try {
            $io->title('Booking reminders (minute-precise execution)');

            $pickupStats = $this->bookingReminderNotificationService->sendPickupReminders();
            $returnStats = $this->bookingReminderNotificationService->sendReturnReminders();

            $io->section('Pickup reminders');
            $io->listing([
                sprintf('Processed: %d', $pickupStats['processed']),
                sprintf('Email sent: %d', $pickupStats['email_sent']),
                sprintf('WhatsApp sent: %d', $pickupStats['whatsapp_sent']),
                sprintf('Skipped: %d', $pickupStats['skipped']),
                sprintf('Failed: %d', $pickupStats['failed']),
            ]);

            $io->section('Return reminders');
            $io->listing([
                sprintf('Processed: %d', $returnStats['processed']),
                sprintf('Email sent: %d', $returnStats['email_sent']),
                sprintf('WhatsApp sent: %d', $returnStats['whatsapp_sent']),
                sprintf('Skipped: %d', $returnStats['skipped']),
                sprintf('Failed: %d', $returnStats['failed']),
            ]);

            return 0;
        } finally {
            $lock->release();
        }
    }
}

