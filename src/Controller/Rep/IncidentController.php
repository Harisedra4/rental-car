<?php

namespace App\Controller\Rep;

use App\DTO\Pagination\Pagination;
use App\Entity\Incident;
use App\Form\Incident\IncidentFormType;
use App\Repository\IncidentRepository;
use App\Service\Booking\MergedBookingService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use App\Model\Pagination\Criteria as PagerCriteria;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;

class IncidentController extends AbstractController
{

    private $mergedBookingService;
    private $entityManager;
    private $incidentRepository;

    public function __construct(
        MergedBookingService $mergedBookingService,
        EntityManagerInterface $entityManager,
        IncidentRepository $incidentRepository
    )
    {
        $this->mergedBookingService = $mergedBookingService;
        $this->entityManager = $entityManager;
        $this->incidentRepository = $incidentRepository;
    }

         /**
      * @Route("/rep/incident", name="incident_list")
     */
    public function list(
        Request                 $request
    ): Response {
        $reference = trim((string)$request->query->get('reference', ''));
        $page = (int)($request->get('page', 1));

        $incidentCriteriaData = [];
        $incidentCriteriaData['assignedRep'] = $this->getUser();
        if ($reference !== '') {
            $incidentCriteriaData['bookingRef'] = $reference;
        }



        $incidentCriteria = PagerCriteria::fromArray($incidentCriteriaData);

        $incidentList =  $this->incidentRepository->paginateCollection(
            $incidentCriteria,
            $page,
            Pagination::ITEM_PER_PAGE,
            'rep_job_assignment_list'
        );
        $filters = [
            'reference'           => $reference,
        ];

        return $this->render('rep/page/Incident/list.html.twig',[
            'incidentList' => $incidentList,
            'filters'         => $filters

        ]);

    }
    /**
     * @Route("/rep/incident/new", name="new_incident")
     * @Route("/rep/incident/{incident}/edit", name="incident_edit")
     */
    public function formAction(Request $request, incident $incident = null):Response
    {
        $entity = $incident ?? new Incident();
        $bookingChoices = $this->mergedBookingService->getBookingByRep($this->getUser());

        $form = $this->createForm(IncidentFormType::class, $entity, [
            'booking_choices' => $bookingChoices
        ]);

        $form->handleRequest($request);




        if ($form->isSubmitted() && $form->isValid()) {

             $bookingRef = $form->get('bookingRef')->getData();

            $bookingInfo = $this->mergedBookingService->getBookingInfo($bookingRef);

            $firstName = $bookingInfo->getRenter()->getFirstName();
            $lastName = $bookingInfo->getRenter()->getLastName();

            $name = $firstName . ' ' . $lastName;


            $entity->setCustomerName($name);
            $entity->setAssignedRep($this->getUser());


            $this->entityManager->persist($entity);
            $this->entityManager->flush();

            $this->addFlash('success', 'Incident saved successfully');

            return $this->redirectToRoute('incident_sign', [
                'incident' => $entity->getId()
            ]);
                    }
          return $this->render('rep/page/Incident/incident-form.html.twig', [
            'form' => $form->createView(),

        ]);

    }
     /**
     * @Route("/rep/incident/{incident}/sign", name="incident_sign")
     */
    public function signAction(incident $incident): Response
    {
        $bookingRef = $incident->getBookingRef();
        $foundIncident = $this->incidentRepository->findOneBy(['bookingRef' => $bookingRef]);
        return $this->render('rep/page/Incident/create-sign.html.twig', [
            'foundIncident' => $foundIncident
        ]);
    }
     /**
     * @Route("/rep/incident/{incident}/delete", name="incident_view")
     */
    public function viewAction(incident $incident): Response
    {
        return $this->render('rep/page/Incident/view.html.twig', [
            'incident' => $incident
        ]);
    }
     /**
     * @Route("/rep/incident/{incident}/delete", name="incident_delete")
     */
    public function deleteAction(incident $incident): RedirectResponse
    {
        $this->entityManager->remove($incident);
        $this->entityManager->flush();

        $this->addFlash('success', 'Incident deleted successfully');

        return $this->redirectToRoute('incident_list');
    }


 /**
     * @Route("/incident/{bookingRef}/signature/save/{signatureType}",
     *        name="rep_incident_signature_save",
     *        methods={"POST"})
     */
    public function saveSignature(Request $request, string $bookingRef, string $signatureType): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $signature = $data['signature'] ?? null;

        if (!$signature) {
            return new JsonResponse([
                'success' => false,
                'message' => 'No signature received'
            ], 400);
        }

        $foundIncident = $this->incidentRepository->findOneBy(['bookingRef' => $bookingRef]);
        if (!$foundIncident) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Incident not found'
            ], 404);
        }

        if ($signatureType === 'customer') {
            $foundIncident->setSignatureCustomer($signature);
        } elseif ($signatureType === 'representative') {
            $foundIncident->setSignatureRepresentative($signature);
        } else {
            return new JsonResponse([
                'success' => false,
                'message' => 'Invalid signature type'
            ], 400);
        }

        $this->entityManager->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Signature saved successfully',
        ]);
    }

    /**
     * @Route("/incident/{bookingRef}/signature/get/{signatureType}",
     *        name="rep_incident_signature_get",
     *        methods={"GET"})
     */
       public function getSignature(string $bookingRef, string $signatureType): JsonResponse
    {
        $foundIncident = $this->incidentRepository->findOneBy(['bookingRef' => $bookingRef]);
        if (!$foundIncident) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Incident not found'
            ], 404);
        }

        if ($signatureType === 'customer') {
            $signature = $foundIncident->getSignatureCustomer();
        } elseif ($signatureType === 'representative') {
            $signature = $foundIncident->getSignatureRepresentative();
        } else {
            return new JsonResponse([
                'success' => false,
                'message' => 'Invalid signature type'
            ], 400);
        }

        return new JsonResponse([
            'success' => true,
            'signature' => $signature,
        ]);
    }

}