<?php

namespace App\Controller\Admin\Vehicle;


use App\DTO\Pagination\Pagination;
use App\Entity\Vehicle\Supplier;
use App\Form\Vehicle\SupplierFormType;
use App\Model\Pagination\Criteria;
use App\Repository\Vehicle\SupplierRepository;
use Doctrine\ORM\EntityManagerInterface;
use Ramsey\Uuid\Uuid;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


/**
 * @Route("/suppliers", name="admin_supplier_")
 * @IsGranted("ROLE_ADMIN")
 */
class SupplierController extends AbstractController
{

    /**
     * @var EntityManagerInterface $entityManager
     */
    protected $entityManager;


    /**
     * @var SupplierRepository
     */
    private $supplierRepository;

    /**
     * VehicleController constructor.
     *
     * @param SupplierRepository $supplierRepository
     * @param EntityManagerInterface $entityManager
     */
    public function __construct(
        SupplierRepository $supplierRepository,
        EntityManagerInterface $entityManager
    ) {
        $this->supplierRepository = $supplierRepository;
        $this->entityManager = $entityManager;
    }

    /**
     * @Route("/{page<\d+>?1}", name="list")
     */
    public function indexAction($page): Response
    {

        $criteria = Criteria::fromArray([]);

        $paginatedCollection = $this->supplierRepository->paginateCollection(
            $criteria,
            $page,
            Pagination::ITEM_PER_PAGE,
            'admin_vehicle_list'
        );

        return $this->render('admin/page/vehicle/supplier/list.html.twig', [
          'pagination' => $paginatedCollection
        ]);
    }

    /**
     * @Route("/new", name="new")
     * @Route("/{supplier}/edit", name="edit")
     */
    public function createAction(Request $request, ?Supplier $supplier = null)
    {
        $entity = $supplier ?? new Supplier();
        $form = $this->createForm(SupplierFormType::class, $entity);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entity->setUuid(Uuid::uuid4()->toString());

            $this->entityManager->persist($entity);
            $this->entityManager->flush();

            $this->addFlash('success', 'Supplier saved successfully');

            return $this->redirectToRoute('admin_supplier_list');
        }

        return $this->render('admin/page/vehicle/supplier/form.html.twig', [
          'form' => $form->createView()
        ]);
    }

    /**
     * @Route("/{supplier}/show", name="show")
     */
    public function showAction(Supplier $supplier): Response
    {
        return $this->render('admin/page/vehicle/supplier/show.html.twig', [
            'entity' => $supplier
        ]);
    }

    /**
     * @Route("/{supplier}/delete", name="delete")
     */
    public function deleteAction(Supplier $supplier): RedirectResponse
    {
        $this->entityManager->remove($supplier);
        $this->entityManager->flush();

        $this->addFlash('success', 'Supplier deleted successfully');

        return $this->redirectToRoute('admin_vehicle_list');
    }
}
