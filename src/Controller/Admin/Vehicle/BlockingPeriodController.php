<?php

namespace App\Controller\Admin\Vehicle;


use App\DTO\Pagination\Pagination;
use App\Entity\Vehicle\Vehicle;
use App\Entity\Vehicle\VehicleBlockingPeriod;
use App\Form\Vehicle\VehicleBlockingPeriodFormType;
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
 * @Route("/vehicle/blocking-period", name="admin_vehicle_blocking_period_")
 */
class BlockingPeriodController extends AbstractController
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
     * @Route("/new", name="new")
     * @Route("/{item}/edit", name="edit")
     */
    public function formAction(Request $request, ?VehicleBlockingPeriod $item = null)
    {
        $vehicleId = $request->get('vehicle');
        $vehicle = $vehicleId ? $this->vehicleRepository->findOneBy(['id' => $vehicleId]) : null;

        $entity = $item ?? new VehicleBlockingPeriod();
        
        // Pré-remplir le véhicule si fourni en paramètre
        if ($vehicle && !$entity->getId()) {
            $entity->setVehicle($vehicle);
        }
        
        $form = $this->createForm(VehicleBlockingPeriodFormType::class, $entity);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            
            $this->entityManager->persist($entity);
            $this->entityManager->flush();

            $this->addFlash('success', 'Vehicle blocking period saved successfully');

            // Rediriger vers le formulaire de véhicule si on vient de là
            if ($vehicle) {
                return $this->redirectToRoute('admin_vehicle_edit', ['vehicle' => $vehicle->getId()]);
            }

            return $this->redirectToRoute('admin_vehicle_inventory_index');
        }

        return $this->render('admin/page/vehicle/blocking_period/form.html.twig', [
          'form' => $form->createView(),
          'vehicle' => $vehicle
        ]);
    }

    /**
     * @Route("/{item}/show", name="show")
     */
    public function showAction(Request $request, VehicleBlockingPeriod $item): Response
    {
        return $this->render('admin/page/vehicle/blocking_period/show.html.twig', [
          'item' => $item
        ]);
    }

    /**
     * @Route("/{item}/delete", name="delete")
     */
    public function deleteAction(VehicleBlockingPeriod $item): RedirectResponse
    {
        $this->entityManager->remove($item);
        $this->entityManager->flush();

        $this->addFlash('success', 'Vehicle blocking period deleted successfully');

        return $this->redirectToRoute('admin_vehicle_inventory_index');
    }
}
