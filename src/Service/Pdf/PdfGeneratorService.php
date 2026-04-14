<?php

namespace App\Service\Pdf;

use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Component\HttpFoundation\Response;
use Twig\Environment;

class PdfGeneratorService
{
    private $twig;

    public function __construct(Environment $twig)
    {
        $this->twig = $twig;
    }

    /**
     * Generate PDF from HTML string
     *
     * @param string $html HTML content
     * @param string $fileName PDF filename
     * @param string $orientation Paper orientation (portrait or landscape)
     * @param string $paperSize Paper size (A4, Letter, etc.)
     * @return Response
     */
    public function generateFromHtml(
        string $html,
        string $fileName,
        string $orientation = 'portrait',
        string $paperSize = 'A4'
    ): Response
    {
        // S'assurer que le HTML contient la balise meta charset UTF-8
        if (stripos($html, '<meta') === false || stripos($html, 'charset') === false) {
            $html = '<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8"></head><body>' . $html . '</body></html>';
        }

        // Nettoyer les caractères invalides UTF-8 de manière plus robuste
        $html = $this->cleanInvalidUtf8($html);

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Helvetica'); // Utiliser Helvetica au lieu de DejaVu Sans
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', true);
        $options->set('isFontSubsettingEnabled', false); // Désactiver le subsetting de police
        $options->set('debugKeepTemp', false);
        $options->set('logOutputFile', false);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper($paperSize, $orientation);
        
        // Supprimer les erreurs/warnings de police avec @
        @$dompdf->render();

        $output = $dompdf->output();

        $response = new Response($output);
        $response->headers->set('Content-Type', 'application/pdf');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $fileName . '"');

        return $response;
    }

    /**
     * Generate PDF from Twig template
     *
     * @param string $template Template path
     * @param array $context Template context
     * @param string $fileName PDF filename
     * @param string $orientation Paper orientation (portrait or landscape)
     * @param string $paperSize Paper size (A4, Letter, etc.)
     * @return Response
     */
    public function generateFromTemplate(
        string $template,
        array $context,
        string $fileName,
        string $orientation = 'portrait',
        string $paperSize = 'A4'
    ): Response
    {
        $html = $this->twig->render($template, $context);
        return $this->generateFromHtml($html, $fileName, $orientation, $paperSize);
    }

    /**
     * Clean invalid UTF-8 characters from string
     *
     * @param string $string
     * @return string
     */
    private function cleanInvalidUtf8(string $string): string
    {
        // Méthode 1: Utiliser iconv avec IGNORE pour supprimer les caractères invalides
        $cleaned = @iconv('UTF-8', 'UTF-8//IGNORE', $string);
        
        // Si iconv échoue, utiliser mb_convert_encoding
        if ($cleaned === false) {
            $cleaned = mb_convert_encoding($string, 'UTF-8', 'UTF-8');
        }
        
        // Méthode 2: Supprimer les caractères de contrôle invalides
        $cleaned = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $cleaned);
        
        return $cleaned;
    }
}
