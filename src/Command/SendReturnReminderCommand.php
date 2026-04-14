<?php

namespace App\Command;

use App\Service\Notification\BookingReminderNotificationService;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

class SendReturnReminderCommand extends Command
{
    protected static $defaultName = 'app:send-return-reminder';
    protected static $defaultDescription = 'Send return reminders (WhatsApp + Email) for the calendar return day J+N (see booking_reminder config; cron should run at batch hour in booking_reminder.timezone)';

    private $bookingReminderNotificationService;

    public function __construct(BookingReminderNotificationService $bookingReminderNotificationService)
    {
        parent::__construct();
        $this->bookingReminderNotificationService = $bookingReminderNotificationService;
    }

    protected function configure(): void
    {
        $this->setDescription(self::$defaultDescription);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $stats = $this->bookingReminderNotificationService->sendReturnReminders();

        $io->section('Résumé');
        $io->text([
            sprintf('Traités: %d', $stats['processed']),
            sprintf('Emails envoyés: %d', $stats['email_sent']),
            sprintf('WhatsApp envoyés: %d', $stats['whatsapp_sent']),
            sprintf('Ignorés: %d', $stats['skipped']),
            sprintf('Échecs: %d', $stats['failed']),
        ]);

        return Command::SUCCESS;
    }
}

