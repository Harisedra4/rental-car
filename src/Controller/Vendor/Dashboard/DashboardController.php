<?php

namespace App\Controller\Vendor\Dashboard;


use App\Entity\Transaction\Transaction;
use App\Form\Transaction\TransactionFormType;
use App\Repository\Vendor\VendorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use App\Legacy\Repository\Renter\RenterRepository as LegacyRenterRepository;
use Symfony\Component\Security\Core\Security;

class DashboardController extends AbstractController
{
    /**
     * @var LegacyRenterRepository
     */
    private $legacyRenterRepository;

    /**
     * @var VendorRepository
     */
    private $vendorRepository;

    /**
     * @var Security
     */
    private $security;

    /**
     * @var EntityManagerInterface
     */
    private $entityManager;

    public function __construct(
        LegacyRenterRepository $legacyRenterRepository,
        VendorRepository $vendorRepository,
        EntityManagerInterface $entityManager,
        Security $security
    ) {
        $this->legacyRenterRepository = $legacyRenterRepository;
        $this->vendorRepository = $vendorRepository;
        $this->security = $security;
        $this->entityManager = $entityManager;
    }

    /**
     * @Route("/vendor/dashboard", name="vendor_dashboard")
     * @param Request $request
     */
    public function dashboardAction(Request $request){
        return $this->render('vendor/page/dashboard/index.html.twig', []);
    }

    /**
     * @Route("/vendor/transaction/add/{renterId}", name="vendor_transaction_add")
     * @param Request $request
     */
    public function addTransaction(Request $request, $renterId)
    {
        /** Find renter */
        $renterId = (int) base64_decode($renterId);
        $renter = $this->legacyRenterRepository->findRenter($renterId);
        if (!$renter) {
            die('Renter not found');
        }

        /** Find vendor */
        $vendor = $this->vendorRepository->findOneBy(['code' => $this->security->getUser()->getVendorCode()]);
        if (!$vendor) {
            die('Vendor not found');
        }

        $transaction = (new Transaction())
            ->setCustomerFirstname($renter->getFirstName())
            ->setCustomerReference($renterId)
            ->setCustomerLastname($renter->getLastName())
            ->setCustomerEmail($renter->getEmail())
            ->setVendor($vendor)
        ;

        $form = $this->createForm(TransactionFormType::class, $transaction);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($transaction);
            $this->entityManager->flush();

            return $this->redirectToRoute('vendor_transaction_success', ['transaction' => $transaction->getId()]);
        }

        return $this->render('vendor/page/transaction/new.html.twig', [
            'form' => $form->createView(),
            'renter' => $renter,
            'vendor' => $vendor
        ]);
    }

    /**
     * @Route("/vendor/transaction/success/{transaction}", name="vendor_transaction_success")
     * @param Request $request
     */
    public function transactionAddedAction(Request $request, Transaction $transaction)
    {
        return $this->render('vendor/page/transaction/success.html.twig', [
            'transaction' => $transaction,
            'vendor' => $transaction->getVendor()
        ]);
    }

    /**
     * @Route("/vendor/transaction/edit/{transaction}", name="vendor_transaction_edit")
     * @param Request $request
     */
    public function editTransaction(Request $request, Transaction $transaction)
    {
        $form = $this->createForm(TransactionFormType::class, $transaction);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush();

            return $this->redirectToRoute('vendor_transaction_success', ['transaction' => $transaction->getId()]);
        }

        return $this->render('vendor/page/transaction/edit.html.twig', [
            'form' => $form->createView(),
            'transaction' => $transaction,
            'vendor' => $transaction->getVendor()
        ]);
    }
}
