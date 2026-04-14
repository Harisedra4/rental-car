<?php

namespace App\Command;

use App\Constant\WhatsappNotificationTemplate as WhatsappNotificationTemplateConstant;
use App\Constant\WhatsappNotificationTemplate;
use App\Entity\Template\Notification\Whatsapp;
use App\Repository\Template\Notification\WhatsappRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use function Symfony\Component\String\u;

class LoadWhatsappNofiticationTemplateCommand extends Command
{
    protected static $defaultName = 'app:load-whatsapp-nofitication-template';
    protected static $defaultDescription = 'Load Whatsapp notification template';

    /**
     * @var EntityManagerInterface
     */
    private $manager;

    /**
     * @var WhatsappRepository
     */
    private $repository;

    public function __construct(EntityManagerInterface $manager, WhatsappRepository $repository)
    {
        parent::__construct();

        $this->manager = $manager;
        $this->repository = $repository;
    }

    protected function configure(): void
    {
        $this
            ->setDescription(self::$defaultDescription)
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        foreach (WhatsappNotificationTemplateConstant::ALL as $templateName) {
            $this->createWhatsappNotificationTemplate($templateName);
        }

        $this->manager->flush();

        $io->success('Whatsapp notification template loaded successfully');

        return 0;
    }

    private function createWhatsappNotificationTemplate(string $templateName)
    {
        $template = $this->repository->findOneBy(['name' => $templateName]) ?? new Whatsapp();
        $template
            ->setName($templateName)
            ->setTitle(u($templateName)->replace('_', ' ')->title()->toString())
            ->setContent($this->getDefaultTemplateContent($templateName));

        $this->manager->persist($template);
    }

    private function getDefaultTemplateContent(string $templateName): string
    {
        // Specific content for pickup reminder template
        if ($templateName === WhatsappNotificationTemplate::PICKUP_REMINDER_NOTIFICATION) {
            return "IDRIVE MAURITIUS\n\n"
                . "Dear [renter.fullName],\n\n"
                . "This is a reminder for your upcoming vehicle pickup.\n\n"
                . "Booking reference: [booking.reference]\n"
                . "Pickup date & time: [booking.pickupDate]\n"
                . "Return date & time: [booking.returnDate]\n"
                . "Pickup location: [booking.pickupLocation]\n\n"
                . "If you need to change your booking or have any questions, please contact us as soon as possible.\n\n"
                . "Thank you for choosing IDRIVE Mauritius.";
        }

        // Specific content for automated return reminder template
        if ($templateName === WhatsappNotificationTemplate::RETURN_REMINDER_AUTOMATED_NOTIFICATION) {
            return "IDRIVE MAURITIUS\n\n"
                . "Dear [renter.fullName],\n\n"
                . "This is a reminder for your upcoming vehicle return.\n\n"
                . "Booking reference: [booking.reference]\n"
                . "Return date & time: [booking.returnDate]\n"
                . "Return location: [booking.returnLocation]\n\n"
                . "Please make sure the vehicle is refueled and cleaned before returning it.\n\n"
                . "If you need to change your booking or have any questions, please contact us as soon as possible.\n\n"
                . "Thank you for choosing IDRIVE Mauritius.";
        }

        // Specific content for pickup date change template
        if ($templateName === WhatsappNotificationTemplate::PICKUP_DATE_CHANGE_NOTIFICATION) {
            return "IDRIVE MAURITIUS\n\n"
                . "Dear [renter.fullName],\n\n"
                . "We would like to inform you about a change to your vehicle booking.\n\n"
                . "Booking reference: [booking.reference]\n\n"
                . "The pickup date and time have been updated:\n"
                . "Previous pickup date & time: [oldPickupDate]\n"
                . "New pickup date & time: [newPickupDate]\n"
                . "Pickup location: [booking.pickupLocation]\n\n"
                . "Please review this change and contact us if you have any questions.\n\n"
                . "Thank you for your understanding.";
        }

        // Specific content for return date change template
        if ($templateName === WhatsappNotificationTemplate::RETURN_DATE_CHANGE_NOTIFICATION) {
            return "IDRIVE MAURITIUS\n\n"
                . "Dear [renter.fullName],\n\n"
                . "We would like to inform you about a change to your vehicle booking.\n\n"
                . "Booking reference: [booking.reference]\n\n"
                . "The return date and time have been updated:\n"
                . "Previous return date & time: [oldReturnDate]\n"
                . "New return date & time: [newReturnDate]\n"
                . "Return location: [booking.returnLocation]\n\n"
                . "Please review this change and contact us if you have any questions.\n\n"
                . "Thank you for your understanding.";
        }

        // Default content for other templates
        return "IDRIVE MAURITIUS\n"
            . "Dear [renter.fullName],\n\n"
            . "Here are your booking details:\n"
            . "Booking reference: [booking.reference]\n"
            . "Pickup date: [booking.pickupDate]\n"
            . "Return date: [booking.returnDate]\n\n"
            . "If you need to extend your booking or have any questions, please contact us as soon as possible.";
    }
}
