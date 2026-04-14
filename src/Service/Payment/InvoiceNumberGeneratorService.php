<?php

namespace App\Service\Payment;

use App\Entity\PaymentLink;
use App\Repository\PaymentLinkRepository;
use Doctrine\ORM\EntityManagerInterface;

class InvoiceNumberGeneratorService
{
    /**
     * @var PaymentLinkRepository
     */
    private $paymentLinkRepository;

    /**
     * @var EntityManagerInterface
     */
    private $entityManager;

    public function __construct(
        PaymentLinkRepository $paymentLinkRepository,
        EntityManagerInterface $entityManager
    ) {
        $this->paymentLinkRepository = $paymentLinkRepository;
        $this->entityManager = $entityManager;
    }

    /**
     * Génère un numéro de facture incrémental pour une année donnée
     * Format: INV-YYXXXXXX (INV- + 2 chiffres année + 6 chiffres séquentiels)
     */
    public function generateInvoiceNumber(string $year = null): string
    {
        $year = $year ?? date('Y');
        $yearShort = substr($year, -2);
        
        // Récupérer le dernier numéro de facture pour cette année
        $lastInvoiceNumber = $this->getLastInvoiceNumberForYear($year);
        $nextSequence = $lastInvoiceNumber + 1;
        
        // Limiter à 6 chiffres (999999 max)
        if ($nextSequence > 999999) {
            $nextSequence = 1; // Redémarrer à 1 si on dépasse 999999
        }
        
        $sequence = str_pad($nextSequence, 6, '0', STR_PAD_LEFT);
        return 'INV-' . $yearShort . $sequence;
    }

    /**
     * Génère et assigne un numéro de facture à un PaymentLink
     */
    public function assignInvoiceNumberToPaymentLink(PaymentLink $paymentLink): void
    {
        if (empty($paymentLink->getInvoiceNumber())) {
            $invoiceNumber = $this->generateInvoiceNumber();
            $paymentLink->setInvoiceNumber($invoiceNumber);
        }
    }

    /**
     * Récupère le dernier numéro de séquence utilisé pour une année donnée
     */
    private function getLastInvoiceNumberForYear(string $year): int
    {
        $yearShort = substr($year, -2);
        
        // Rechercher tous les numéros de facture pour cette année
        $qb = $this->entityManager->createQueryBuilder();
        $qb->select('pl.invoiceNumber')
           ->from(PaymentLink::class, 'pl')
           ->where('pl.invoiceNumber LIKE :pattern')
           ->setParameter('pattern', 'INV-' . $yearShort . '%')
           ->orderBy('pl.invoiceNumber', 'DESC')
           ->setMaxResults(1);

        $result = $qb->getQuery()->getOneOrNullResult();
        
        if (!$result || !isset($result['invoiceNumber'])) {
            return 0;
        }

        $lastInvoiceNumber = $result['invoiceNumber'];
        
        // Extraire le numéro de séquence (les 6 derniers chiffres)
        $sequence = substr($lastInvoiceNumber, -6);
        
        return (int) $sequence;
    }

    /**
     * Vérifie si un numéro de facture existe déjà
     */
    public function invoiceNumberExists(string $invoiceNumber): bool
    {
        $existing = $this->paymentLinkRepository->findOneBy(['invoiceNumber' => $invoiceNumber]);
        return $existing !== null;
    }
}
