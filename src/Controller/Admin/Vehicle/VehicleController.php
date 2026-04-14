<?php

namespace App\Controller\Admin\Vehicle;


use App\DTO\Pagination\Pagination;
use App\Entity\Vehicle\Vehicle;
use App\Form\Vehicle\VehicleFormType;
use App\Model\Pagination\Criteria;
use App\Repository\Vehicle\BusinessLeadRepository;
use App\Repository\Vehicle\SupplierRepository;
use App\Repository\Vehicle\VehicleRepository;
use App\Utils\CriteriaBuilder;
use App\Wp\Entity\IdriveCarRentalItems;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Ramsey\Uuid\Uuid;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @IsGranted("ROLE_ADMIN")
 */
class VehicleController extends AbstractController
{

    /**
     * @var EntityManagerInterface $entityManager
     */
    protected $entityManager;


    /**
     * @var VehicleRepository
     */
    private $vehicleRepository;

    /**
     * @var SupplierRepository
     */
    private $supplierRepository;

    /**
     * @var BusinessLeadRepository
     */
    private $businessLeadRepository;

    /**
     * @var ManagerRegistry
     */
    private $managerRegistry;

    /**
     * VehicleController constructor.
     *
     * @param VehicleRepository $vehicleRepository
     * @param SupplierRepository $supplierRepository
     * @param BusinessLeadRepository $businessLeadRepository
     * @param EntityManagerInterface $entityManager
     * @param ManagerRegistry $managerRegistry
     */
    public function __construct(
        VehicleRepository $vehicleRepository,
        SupplierRepository $supplierRepository,
        BusinessLeadRepository $businessLeadRepository,
        EntityManagerInterface $entityManager,
        ManagerRegistry $managerRegistry
    ) {
        $this->vehicleRepository = $vehicleRepository;
        $this->supplierRepository = $supplierRepository;
        $this->businessLeadRepository = $businessLeadRepository;
        $this->entityManager = $entityManager;
        $this->managerRegistry = $managerRegistry;
    }

    /**
     * @Route("/vehicles/{page<\d+>?1}", name="admin_vehicle_list")
     */
    public function indexAction($page, Request $request): Response
    {
        $modelInput = $request->get('filter-model');
        $numberInput = $request->get('number');
        $rcfaInput = $request->get('filter-rcfa');
        $supplierInput = $request->get('filter-supplier');

        $criteriaArray = [
            'number' => $numberInput ? CriteriaBuilder::like($numberInput) : null,
            'supplier' => $supplierInput ? (int) $supplierInput : null,
            'businessLead' => $rcfaInput ? (int) $rcfaInput : null,
        ];

        if ($modelInput !== null && $modelInput !== '') {
            $criteriaArray['modelItemIds'] = [(string) $modelInput];
        }

        $criteria = Criteria::fromArray(array_filter($criteriaArray, static function ($v) {
            return $v !== null && $v !== '';
        }));

        $paginatedCollection = $this->vehicleRepository->paginateCollection(
            $criteria,
            $page,
            Pagination::ITEM_PER_PAGE,
            'admin_vehicle_list'
        );

        $legacyModels = $this->getLegacyModelChoices();
        $suppliers = $this->supplierRepository->findBy([], ['name' => 'ASC']);
        $businessLeads = $this->businessLeadRepository->findBy([], ['name' => 'ASC']);

        return $this->render('admin/page/vehicle/list.html.twig', [
            'pagination' => $paginatedCollection,
            'legacyModels' => $legacyModels,
            'suppliers' => $suppliers,
            'businessLeads' => $businessLeads,
            'filters' => [
                'modelId' => $modelInput,
                'number' => $numberInput,
                'rcfaId' => $rcfaInput,
                'supplierId' => $supplierInput,
            ],
        ]);
    }

    /**
     * Retourne les choix de modèles legacy (IdriveCarRentalItems) pour le filtre et le formulaire.
     * Format: [ itemId => "Manufacturer - ModelName", ... ]
     *
     * @return array<int|string, string>
     */
    private function getLegacyModelChoices(): array
    {
        $wpEm = $this->managerRegistry->getManager('wp');
        /** @var \Doctrine\ORM\EntityRepository $wpRepo */
        $wpRepo = $wpEm->getRepository(IdriveCarRentalItems::class);
        $models = $wpRepo->findAll();

        $choices = [];
        foreach ($models as $model) {
            $label = $model->getManufacturer()
                ? $model->getManufacturer()->getManufacturerTitle() . ' - ' . $model->getModelName()
                : $model->getModelName();
            $choices[$model->getItemId()] = $label;
        }

        asort($choices, SORT_FLAG_CASE);

        return $choices;
    }

    /**
     * @Route("/vehicles/new", name="admin_vehicle_new")
     * @Route("/vehicles/{vehicle}/edit", name="admin_vehicle_edit")
     */
    public function formAction(Request $request, ?Vehicle $vehicle = null)
    {
        $entity = $vehicle ?? new Vehicle();
        $originalBusinessLead = null;

        // Sauvegarder le business lead original si c'est une édition
        if ($vehicle && $vehicle->getId()) {
            $originalBusinessLead = $vehicle->getBusinessLead();
        }

        $form = $this->createForm(VehicleFormType::class, $entity);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Générer un UUID seulement pour les nouveaux véhicules
            if (!$entity->getId()) {
                $entity->setUuid(Uuid::uuid4()->toString());
            }

            $this->entityManager->persist($entity);
            $this->entityManager->flush();

            $this->addFlash('success', 'Vehicle saved successfully');

            return $this->redirectToRoute('admin_vehicle_list');
        }

        return $this->render('admin/page/vehicle/form.html.twig', [
            'form' => $form->createView(),
            'vehicle' => $vehicle
        ]);
    }

    /**
     * @Route("/vehicles/{vehicle}/show", name="admin_vehicle_show")
     */
    public function showAction(Request $request, Vehicle $vehicle): Response
    {
        return $this->render('admin/page/vehicle/show.html.twig', [
          'entity' => $vehicle
        ]);
    }

    /**
     * @Route("/vehicles/{vehicle}/update-status/{status}", name="admin_vehicle_change_status")
     */
    public function toggleStatusAction(Request $request, Vehicle $vehicle, $status): RedirectResponse
    {
        $vehicle->setStatus($status);
        $this->entityManager->persist($vehicle);
        $this->entityManager->flush();

        $this->addFlash('success', 'Vehicle status updated successfully');

        return $this->redirectToRoute('admin_vehicle_list');
    }

    /**
     * @Route("/vehicles/{vehicle}/delete", name="admin_vehicle_delete")
     */
    public function deleteAction(Vehicle $vehicle): RedirectResponse
    {
        $this->entityManager->remove($vehicle);
        $this->entityManager->flush();

        $this->addFlash('success', 'Vehicle deleted successfully');

        return $this->redirectToRoute('admin_vehicle_list');
    }
}
