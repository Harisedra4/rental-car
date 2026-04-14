<?php


namespace App\Service\Booking\AgreementEmail;

use App\Model\Booking\BookingInfo;
use App\Service\Pdf\PdfGeneratorService;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use App\Service\Booking\Closure\BookingAgreementDataProvider;

class BookingSendAgreementEmailService
{
    /**
     * @var PdfGeneratorService
     */
    private $pdfGeneratorService;

    /**
     * @var MailerInterface
     */
    private $mailer;

    /**
     * @var BookingAgreementDataProvider
     */
    private $dataProvider;

    /**
     * @var string
     */
    private $fromAddress;

    public function __construct(
        PdfGeneratorService          $pdfGeneratorService,
        MailerInterface              $mailer,
        BookingAgreementDataProvider $dataProvider,
        string                       $fromAddress
    )
    {
        $this->pdfGeneratorService = $pdfGeneratorService;
        $this->mailer = $mailer;
        $this->dataProvider = $dataProvider;
        $this->fromAddress = $fromAddress;
    }

    /**
     * Envoie l'email avec le PDF de l'agreement au client
     *
     * @param BookingInfo $bookingInfo
     * @throws TransportExceptionInterface
     */
    public function sendAgreementEmail(BookingInfo $bookingInfo): void
    {
        $customerEmail = $bookingInfo->getRenter()->getEmail();

        if (!$customerEmail) {
            return;
        }

        $customerName = $bookingInfo->getRenter()->getFullName();
        $bookingRef = $bookingInfo->getReference();
        $commonBooking = $bookingInfo->getCommonBooking();

        // Générer le PDF
        $pdfData = $this->dataProvider->provideData($bookingInfo);
        $pdfResponse = $this->pdfGeneratorService->generateFromTemplate(
            'admin/page/bookings/agreement_pdf.html.twig',
            $pdfData,
            'agreement_' . $bookingRef . '.pdf'
        );

        $pdfContent = $pdfResponse->getContent();

        // Envoyer l'email
        $email = (new TemplatedEmail())
            ->from($this->fromAddress)
            ->to($customerEmail)
            ->subject('Rental Agreement - Booking ' . $bookingRef)
            ->htmlTemplate('admin/page/bookings/agreement_email_pickup.html.twig')
            ->context([
                'customerName' => $customerName,
                'bookingRef' => $bookingRef,
                'bookingInfo' => $bookingInfo,
                'commonBooking' => $commonBooking,
            ])
            ->attach($pdfContent, 'agreement_' . $bookingRef . '.pdf', 'application/pdf');

        $this->mailer->send($email);
    }
}
