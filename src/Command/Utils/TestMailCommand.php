<?php

namespace App\Command\Utils;


use App\Service\Booking\RetrieveBookingManager;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;

class TestMailCommand extends Command
{
    protected static $defaultName = 'crm:test:mail';

    /**
     * @var RetrieveBookingManager
     */
    private $retrieveBookingManager;
    /**
     * @var MailerInterface
     */
    private $mailer;
    /**
     * @var string
     */
    private $fromAddress;

    public function __construct(
        RetrieveBookingManager $retrieveBookingManager,
        MailerInterface $mailer,
        string $fromAddress
    ){
        parent::__construct();
        $this->retrieveBookingManager = $retrieveBookingManager;
        $this->mailer = $mailer;
        $this->fromAddress = $fromAddress;
    }


    protected function configure()
    {
        $this
            ->setDescription('Test mail')
            ->addArgument(
                'booking',
                InputArgument::REQUIRED
            )
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $bookingReference = $input->getArgument('booking');

        $booking = $this->retrieveBookingManager->getBooking($bookingReference);

        $email = (new TemplatedEmail())
            ->from($this->fromAddress)
            ->to('mnrosun@gmail.com')
            ->cc('cris@zone88.biz')
            ->subject(sprintf('Online Checkin for booking reference %s', $bookingReference))
            ->htmlTemplate('renter/email/online-checkin.html.twig')
            ->context([
                'booking' => $booking
            ])
        ;

        try {
            $this->mailer->send($email);
            $output->writeln('Email Sent');
        }catch (TransportExceptionInterface $exception) {
            $output->writeln(sprintf('Error sending mail for reference %s with error {%s}', $bookingReference, $exception->getMessage()));
        }

        $output->writeln('Finish!');
    }
}
