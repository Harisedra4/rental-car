<?php

namespace App\Controller\Renter\Dashboard;

use App\Repository\Transaction\TransactionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Security;
use Symfony\Component\Routing\Annotation\Route;

class TransactionsController extends AbstractController
{
    /**
     * @var TransactionRepository
     */
    private $transactionRepository;

    public function __construct(
        TransactionRepository $transactionRepository
    ) {
        $this->transactionRepository = $transactionRepository;
    }

    /**
     * @Route("/renter/transactions", name="renter_transactions")
     *
     * @param Request $request
     * @param Security $security
     * @return Response
     */
    public function indexAction(Request $request, Security $security)
    {
        $email = $security->getUser()->getEmail();

        $transactions = $this->transactionRepository->findBy(['customerEmail' => $email]);

        return $this->render('renter/page/transaction/list.html.twig', [
            'transactions' => $transactions
        ]);
    }
}