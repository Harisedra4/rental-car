<?php

namespace App\Service\WhatsApp;

use App\Service\WhatsApp\Exception\InvalidPhoneNumberException;
use App\Service\WhatsApp\Exception\WhatsAppNotConfiguredException;
use App\Service\WhatsApp\Exception\WhatsAppSendException;
use Psr\Log\LoggerInterface;
use App\Service\WhatsApp\Sender\WhatsAppSenderResolver;
use App\Service\WhatsApp\Template\WhatsAppTemplateRenderer;
use App\Service\WhatsApp\Sender\WhatsAppTransportException;

class WhatsAppService
{
    private $logger;
    private $senderResolver;
    private $phoneNumberNormalizer;
    private $templateRenderer;

    public function __construct(
        WhatsAppSenderResolver $senderResolver,
        PhoneNumberNormalizer $phoneNumberNormalizer,
        WhatsAppTemplateRenderer $templateRenderer,
        LoggerInterface $logger
    )
    {
        $this->logger = $logger;
        $this->senderResolver = $senderResolver;
        $this->phoneNumberNormalizer = $phoneNumberNormalizer;
        $this->templateRenderer = $templateRenderer;
    }

    /**
     * @throws InvalidPhoneNumberException
     */
    public function sendMessage(string $toPhone, string $message): bool
    {
        if (!$this->senderResolver->isConfigured()) {
            $this->logger->warning('WhatsApp service is not configured or enabled');
            return false;
        }

        try {
            $formattedPhone = $this->phoneNumberNormalizer->normalize($toPhone);
            $this->senderResolver->send($formattedPhone, $message);

            return true;
        } catch (InvalidPhoneNumberException $e) {
            // Conserver le contrat historique: “invalid phone” est une exception typée.
            throw $e;
        } catch (WhatsAppTransportException $e) {
            $this->logger->error('Failed to send WhatsApp message', [
                'to' => $toPhone,
                'error' => $e->getMessage(),
            ]);

            return false;

        }
    }

    public function sendPickupNotification(string $customerPhone, string $message): bool
    {
        return $this->sendMessage($customerPhone, $message);
    }

    public function sendReturnNotification(string $customerPhone, string $message): bool
    {
        return $this->sendMessage($customerPhone, $message);
    }

    public function isConfigured(): bool
    {
        return $this->senderResolver->isConfigured();
    }

    /**
     * Render and send WhatsApp notification using template or fallback to Twig
     *
     * @param string $toPhone Phone number to send to
     * @param string $templateName WhatsApp template name
     * @param array $templateData Data to replace in template (for simple placeholders)
     * @param string|null $fallbackTwigTemplate Fallback Twig template if WhatsApp template not found
     * @param array $fallbackTwigParams Parameters for Twig template
     * @param callable|null $customRenderer Custom function to render WhatsApp template content
     * @return void
     * @throws WhatsAppNotConfiguredException
     * @throws TemplateNotFoundException
     * @throws InvalidPhoneNumberException
     * @throws WhatsAppSendException
     */
    public function sendNotificationWithTemplate(
        string $toPhone,
        string $templateName,
        array $templateData = [],
        ?string $fallbackTwigTemplate = null,
        array $fallbackTwigParams = [],
        ?callable $customRenderer = null
    ): void
    {
        if (!$this->isConfigured()) {
            throw new WhatsAppNotConfiguredException();
        }

        $message = $this->templateRenderer->render(
            $templateName,
            $templateData,
            $fallbackTwigTemplate,
            $fallbackTwigParams,
            $customRenderer
        );

        $success = $this->sendMessage($toPhone, $message);

        if (!$success) {
            throw new WhatsAppSendException();
        }
    }
}
