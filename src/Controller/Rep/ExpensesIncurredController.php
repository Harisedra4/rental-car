<?php

namespace App\Controller\Rep;


use App\DTO\Pagination\Pagination;
use App\Entity\ExpensesIncurred;
use App\Form\expenses\ExpensesFormType;
use App\Model\Pagination\Criteria as PagerCriteria;
use App\Repository\ExpensesIncurredRepository;
use App\Service\Booking\MergedBookingService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


class ExpensesIncurredController extends AbstractController
{

    private $expensesIncurredRepository;

    private $entityManager;


    private $mergedBookingService;

    public function __construct(
        ExpensesIncurredRepository $expensesIncurredRepository,
        EntityManagerInterface $entityManager,
        MergedBookingService $mergedBookingService
    ){
        $this->expensesIncurredRepository = $expensesIncurredRepository;
        $this->entityManager = $entityManager;
        $this->mergedBookingService = $mergedBookingService;
    }

     /**
      * @Route("/rep/expenses", name="expenses_incurred_list")
     */
    public function list(
        Request                 $request
    ): Response {
        $reference = trim((string)$request->query->get('reference', ''));
        $page = (int)($request->get('page', 1));

        $expensesCriteriaData = [];
        $expensesCriteriaData['assignedRep'] = $this->getUser();
        if ($reference !== '') {
            $expensesCriteriaData['bookingRef'] = $reference;
        }



        $expensesCriteria = PagerCriteria::fromArray($expensesCriteriaData);

        $expensesList =  $this->expensesIncurredRepository->paginateCollection(
            $expensesCriteria,
            $page,
            Pagination::ITEM_PER_PAGE,
            'rep_job_assignment_list'
        );
        $filters = [
            'reference'           => $reference,
        ];

        return $this->render('rep/page/expenses/list.html.twig',[
            'expensesList' => $expensesList,
            'filters'         => $filters

        ]);

    }
     /**
     * @Route("/rep/expenses/add", name="expenses_incurred_new")
      * @Route("/expenses/{expensesIncurred}/edit", name="expenses_incurred_edit")
     */
    public function formAction(Request $request, ExpensesIncurred $expensesIncurred = null): Response
    {
         $entity = $expensesIncurred ?? new ExpensesIncurred();

        $bookingChoices = $this->mergedBookingService->getBookingByRep($this->getUser());

        $form = $this->createForm(ExpensesFormType::class, $entity, [
            'booking_choices' => $bookingChoices
        ]);
        $entity->setAssignedRep($this->getUser());

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $this->entityManager->persist($entity);
            $this->entityManager->flush();

            $this->addFlash('success', 'Expenses saved successfully');

            return $this->redirectToRoute('expenses_incurred_list');
        }

        return $this->render('rep/page/expenses/form.html.twig', [
            'form' => $form->createView(),
            'expensesIncurred'=> $expensesIncurred

        ]);
    }
       /**
     * @Route("/rep/expenses/{expensesIncurred}/delete", name="expenses_incurred_delete")
     */
    public function deleteAction(ExpensesIncurred $expensesIncurred): RedirectResponse
    {
        $this->entityManager->remove($expensesIncurred);
        $this->entityManager->flush();

        $this->addFlash('success', 'Expenses deleted successfully');

        return $this->redirectToRoute('expenses_incurred_list');
    }



}
