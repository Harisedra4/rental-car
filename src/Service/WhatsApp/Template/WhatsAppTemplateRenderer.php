<?php

namespace App\Service\WhatsApp\Template;

use App\Repository\Template\Notification\WhatsappRepository;
use App\Service\DomService;
use App\Service\WhatsApp\Exception\TemplateNotFoundException;
use Twig\Environment;

class WhatsAppTemplateRenderer
{
    private $whatsappRepository;
    private $twig;

    public function __construct(
        WhatsappRepository $whatsappRepository,
        Environment $twig
    ) {
        $this->whatsappRepository = $whatsappRepository;
        $this->twig = $twig;
    }

    /**
     * @return string Message final prêt à être envoyé
     *
     * @throws TemplateNotFoundException
     */
    public function render(
        string $templateName,
        array $templateData,
        ?string $fallbackTwigTemplate,
        array $fallbackTwigParams,
        ?callable $customRenderer
    ): string {
        $whatsappTemplate = $this->whatsappRepository->findOneBy(['name' => $templateName]);

        if ($whatsappTemplate && $whatsappTemplate->getContent()) {
            if ($customRenderer) {
                return $customRenderer($whatsappTemplate->getContent(), $templateData);
            }

            return $this->renderTemplateWithPlaceholders($whatsappTemplate->getContent(), $templateData);
        }

        if ($fallbackTwigTemplate) {
            $message = $this->twig->render($fallbackTwigTemplate, $fallbackTwigParams);
            return DomService::getTextContent($message);
        }

        throw new TemplateNotFoundException($templateName);
    }

    private function renderTemplateWithPlaceholders(string $content, array $data): string
    {
        // Historique: support de placeholders {key}
        foreach ($data as $key => $value) {
            $placeholder = '{' . $key . '}';
            $content = str_replace($placeholder, (string) $value, $content);
        }

        return $content;
    }
}

