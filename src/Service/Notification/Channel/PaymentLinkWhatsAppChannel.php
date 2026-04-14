<?php

namespace App\Service\Notification\Channel;

use App\Constant\WhatsappNotificationTemplate as WhatsappTemplateNames;
use App\Repository\Template\Notification\WhatsappRepository;
use App\Service\Notification\NotificationChannelInterface;
use App\Service\WhatsApp\Template\WhatsappTemplateService;
use App\Service\WhatsApp\WhatsAppService;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class PaymentLinkWhatsAppChannel implements NotificationChannelInterface
{
    private $whatsappService;
    private $whatsappTemplateService;
    private $whatsappRepository;
    private $urlGenerator;

    public function __construct(
        WhatsAppService $whatsappService,
        WhatsappTemplateService $whatsappTemplateService,
        WhatsappRepository $whatsappRepository,
        UrlGeneratorInterface $urlGenerator
    ) {
        $this->whatsappService = $whatsappService;
        $this->whatsappTemplateService = $whatsappTemplateService;
        $this->whatsappRepository = $whatsappRepository;
        $this->urlGenerator = $urlGenerator;
    }

    public function send(array $context): void
    {
        if (!$this->whatsappService->isConfigured()) {
            throw new \Exception('WhatsApp service is not configured');
        }

        $paymentLink = $context['paymentLink'];
        $booking = $context['booking'];
        $customerPhone = $context['customerPhone'];
        $customerName = $context['customerName'];

        // Try to get WhatsApp template from database
        $whatsappTemplate = $this->whatsappRepository->findOneBy(['name' => WhatsappTemplateNames::PAYMENT_LINK_NOTIFICATION]);

        if ($whatsappTemplate && $whatsappTemplate->getContent()) {
            // Use template from database with variable substitution
            $message = $this->whatsappTemplateService->renderTemplateContent($whatsappTemplate->getContent(), $booking);
            // Add payment link URL to the message
            $paymentUrl = $this->urlGenerator->generate('public_payment_link', ['uuid' => $paymentLink->getUuid()], UrlGeneratorInterface::ABSOLUTE_URL);
            $message = str_replace('[payment.url]', $paymentUrl, $message);
            $message = str_replace('[payment.invoice_number]', $paymentLink->getInvoiceNumber(), $message);
            $message = str_replace('[payment.booking_ref]', $paymentLink->getBookingRef(), $message);
        } else {
            // Fallback to hardcoded message
            $paymentUrl = $this->urlGenerator->generate('public_payment_link', ['uuid' => $paymentLink->getUuid()], UrlGeneratorInterface::ABSOLUTE_URL);
            $message = "Hello {$customerName},\n\n";
            $message .= "Your payment link is ready for booking reference: {$paymentLink->getBookingRef()}\n";
            $message .= "Invoice Number: {$paymentLink->getInvoiceNumber()}\n";
            $message .= "Please click the link below to complete your payment:\n";
            $message .= "{$paymentUrl}\n\n";
            $message .= "Thank you for choosing our service!";
        }

        $success = $this->whatsappService->sendMessage($customerPhone, $message);

        if (!$success) {
            throw new \Exception('Failed to send WhatsApp message');
        }
    }

    public function supports(string $channelName, string $notificationType): bool
    {
        return $channelName === 'whatsapp' && $notificationType === 'payment_link';
    }
}
