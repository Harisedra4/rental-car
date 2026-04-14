<?php

namespace App\Controller\Admin\Transaction;


use App\DTO\Criteria\TransactionCriteria;
use App\DTO\Pagination\Pagination;
use App\Repository\Transaction\TransactionRepository;
use App\Repository\Vendor\VendorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TransactionController extends AbstractController
{
    /**
     * @var EntityManagerInterface
     */
    private $entityManager;

    /**
     * @var TransactionRepository
     */
    private $transactionRepository;

    /**
     * @var VendorRepository
     */
    private $vendorRepository;

    public function __construct(
        EntityManagerInterface $entityManager,
        TransactionRepository $transactionRepository,
        VendorRepository $vendorRepository
    ){
        $this->entityManager = $entityManager;
        $this->transactionRepository = $transactionRepository;
        $this->vendorRepository = $vendorRepository;
    }

    /**
     * @Route("/transaction/list/{page<\d+>?1}", name="admin_transaction_list")
     */
    public function indexAction($page, Request $request)
    {
        $criteria = [];
        $criteria[TransactionCriteria::CRITERIA_DATE_FROM] =  $request->get('filter-date-from');
        $criteria[TransactionCriteria::CRITERIA_DATE_TO]   =  $request->get('filter-date-to');
        $criteria[TransactionCriteria::CRITERIA_VENDOR]    =  $request->get('filter-vendor');

        $transactionCriteria = TransactionCriteria::fromArray($criteria);

        $paginatedTransactions = $this->transactionRepository->paginateTransactions(
            $transactionCriteria,
            $page,
            Pagination::ITEM_PER_PAGE
        );

        $action = $request->get('action', 'Search');

        if ($action === 'Search') {
            $vendors = $this->vendorRepository->findAll();

            return $this->render('admin/page/transaction/list.html.twig', [
                'transactions' => $paginatedTransactions,
                'criteria' => $criteria,
                'vendors' => $vendors
            ]);
        } else {
            $data = [];
            $data[] = implode(',', ['Date/Time', 'Merchant', 'Customer', 'Invoice Number', 'Amount Before Discount', 'Discounted Amount', 'Net Payable Amount']);

            foreach ($paginatedTransactions->getItems() as $paginatedTransaction) {
                $row = [
                    $paginatedTransaction->getCreatedAt()->format('Y-m-d H:i:s'),
                    $paginatedTransaction->getVendor()->getName(),
                    $paginatedTransaction->getCustomerFullName(),
                    $paginatedTransaction->getInvoiceNumber(),
                    $paginatedTransaction->getAmount(),
                    $paginatedTransaction->getDiscountAmount(),
                    $paginatedTransaction->getNetPayableAmount()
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
}
