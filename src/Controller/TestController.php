<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\WhatsApp\WhatsAppService;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\StreamedResponse;
use PHPExcel;

/**
 * @Route("/test")
 */
class TestController extends AbstractController
{
    /**
     * @Route("/whatsapp")
     */
    public function index(WhatsAppService $whatsappService): Response
    {
        $whatsappService->sendMessage('+261348825548', 'Hello from WhatsApp');
        return new Response('Hello from whatsapp');
    }

    /**
     * @Route("/mail")
     */
    public function mail(MailerInterface $mailer): Response
    {
        $email = (new Email())
            ->from('idrive@rentalcars-mauritius.com')
            ->to('andrianirijanyavo@gmail.com')
            ->subject('Email Rental Cars Mauritius')
            ->html('Hello from Rental Cars Mauritius');

        $mailer->send($email);
        return $this->render('test/mail.html.twig');
    }
    /**
     * @Route("/exel")
     */
    public function exel(): StreamedResponse
    {
        $response = new StreamedResponse(function() {
            $objPHPExcel = new \PHPExcel();
            $objPHPExcel->setActiveSheetIndex(0)
                        ->setCellValue('A1', 'Bonjour')
                        ->setCellValue('B1', 'Monde')
                        ->setCellValue('A2', 'Hello!')
                        ->setCellValue('B2', 'World!');

            $objWriter = \PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
            $objWriter->save('php://output'); // contenu envoyé directement
        });

        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment;filename="mon_fichier.xlsx"');
        $response->headers->set('Cache-Control', 'max-age=0');

        return $response;
    }
}
