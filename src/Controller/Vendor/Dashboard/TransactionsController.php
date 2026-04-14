<?php

namespace App\Controller\Vendor\Dashboard;

use App\Repository\Transaction\TransactionRepository;
use App\Repository\Vendor\VendorRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Security;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Translation\Exception\NotFoundResourceException;

class TransactionsController extends AbstractController
{
    /**
     * @var TransactionRepository
     */
    private $transactionRepository;

    /**
     * @var VendorRepository
     */
    private $vendorRepository;

    /**
     * @var Security
     */
    private $security;

    public function __construct(
        TransactionRepository $transactionRepository,
        VendorRepository $vendorRepository,
        Security $security
    ) {
        $this->transactionRepository = $transactionRepository;
        $this->vendorRepository = $vendorRepository;
        $this->security = $security;
    }

    /**
     * @Route("/vendor/transactions", name="vendor_transactions")
     *
     * @param Request $request
     * @param Security $security
     * @return Response
     */
    public function indexAction(Request $request, Security $security)
    {
        /** Find vendor */
        $vendor = $this->vendorRepository->findOneBy(['code' => $this->security->getUser()->getVendorCode()]);
        if (!$vendor) {
            throw new NotFoundResourceException('Vendor not found');
        }

        $transactions = $this->transactionRepository->findBy(['vendor' => $vendor], ['createdAt' => 'DESC']);

        return $this->render('vendor/page/transaction/list.html.twig', [
            'transactions' => $transactions
        ]);
    }

    /**
     * @Route("/vendor/transactions/download", name="vendor_transactions_download")
     *
     * @param Request $request
     * @param Security $security
     * @return Response
     */
    public function downloadAction(Request $request, Security $security)
    {
        /** Find vendor */
        $vendor = $this->vendorRepository->findOneBy(['code' => $this->security->getUser()->getVendorCode()]);
        if (!$vendor) {
            throw new NotFoundResourceException('Vendor not found');
        }

        $transactions = $this->transactionRepository->findBy(['vendor' => $vendor]);

        $data = [];
        $data[] = implode(',', ['Date/Time', 'Customer',  'Customer Email', 'Invoice Number', 'Amount Before Discount', 'Discounted Amount', 'Net Payable Amount']);

        foreach ($transactions as $transaction) {
            $row = [
                $transaction->getCreatedAt()->format('Y-m-d H:i:s'),
                $transaction->getCustomerFullName(),
                $transaction->getCustomerEmail(),
                $transaction->getInvoiceNumber(),
                $transaction->getAmount(),
                $transaction->getDiscountAmount(),
                $transaction->getNetPayableAmount()
            ];

            $data[] = implode(',', $row);

        }

        $file = implode("\n", $data);

        $now = new \DateTime('now');
        $filename = sprintf('transactions-%s', $now->format('d-m-Y'));

        return new Response(
            $file, \Symfony\Component\HttpFoundation\Response::HTTP_OK, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => sprintf('attachment; filename="%s.csv"', $filename),
            ]
        );

    }
}
