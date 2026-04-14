<?php

namespace App\Command;

use App\Constant\WhatsappNotificationTemplate as WhatsappNotificationTemplateConstant;
use App\Entity\Template\Notification\Whatsapp;
use App\Repository\Template\Notification\WhatsappRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use function Symfony\Component\String\u;

class LoadPaymentLinkWhatsappTemplateCommand extends Command
{
    protected static $defaultName = 'app:load-payment-link-whatsapp-template';
    protected static $defaultDescription = 'Load Payment Link WhatsApp notification template';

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

        $templateName = WhatsappNotificationTemplateConstant::PAYMENT_LINK_NOTIFICATION;
        $this->createPaymentLinkWhatsappTemplate($templateName);

        $this->manager->flush();

        $io->success('Payment Link WhatsApp notification template loaded successfully');

        return 0;
    }

    private function createPaymentLinkWhatsappTemplate(string $templateName)
    {
        $template = $this->repository->findOneBy(['name' => $templateName]) ?? new Whatsapp();
        $template
            ->setName($templateName)
            ->setTitle(u($templateName)->replace('_', ' ')->title()->toString())
            ->setContent("
IDRIVE MAURITIUS
Hello [renter.fullName],

Your payment link is ready for booking reference: [payment.booking_ref]
Invoice Number: [payment.invoice_number]

Please click the link below to complete your payment:
[payment.url]

If you have any questions or need assistance, please don't hesitate to contact us.

Thank you for choosing our service!
");

        $this->manager->persist($template);
    }
}