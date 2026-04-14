<?php

namespace App\Controller\Admin\Vehicle;


use App\DTO\Pagination\Pagination;
use App\Entity\Vehicle\Vehicle;
use App\Form\Vehicle\VehicleFormType;
use App\Model\Pagination\Criteria;
use App\Repository\Vehicle\VehicleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Ramsey\Uuid\Uuid;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @IsGranted("ROLE_ADMIN")
 * @Route("/vehicle/inventory", name="admin_vehicle_inventory_")
 */
class InventoryController extends AbstractController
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
     * VehicleController constructor.
     *
     * @param VehicleRepository $vehicleRepository
     * @param EntityManagerInterface $entityManager
     */
    public function __construct(
        VehicleRepository $vehicleRepository,
        EntityManagerInterface $entityManager
    ) {
        $this->vehicleRepository = $vehicleRepository;
        $this->entityManager = $entityManager;
    }

    /**
     * @Route("/{page<\d+>?1}", name="index")
     */
    public function indexAction($page, Request $request): Response
    {
        $number = $request->get('number');
        $status = $request->get('status');
        $date = $request->get('date');

        $filters = [
            'number' => $number,
            'status' => $status,
            'date' => $date,
        ];

        $paginatedCollection = $this->vehicleRepository->findVehiclesWithAvailability(
            $filters,
            $page,
            15,
            'admin_vehicle_inventory_index'
        );

        return $this->render('admin/page/vehicle/inventory/index.html.twig', [
            'pagination' => $paginatedCollection,
            'filters' => $filters
        ]);
    }
}
