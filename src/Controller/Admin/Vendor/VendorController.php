<?php

namespace App\Controller\Admin\Vendor;


use App\DTO\Criteria\VendorCriteria;
use App\DTO\Pagination\Pagination;
use App\Entity\Vendor\Vendor;
use App\Form\Vendor\VendorFormType;
use App\Repository\Vendor\VendorCategoryRepository;
use App\Repository\Vendor\VendorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class VendorController extends AbstractController
{
    /**
     * @var VendorRepository
     */
    private $vendorRepository;

    /**
     * @var EntityManagerInterface
     */
    private $entityManager;

    /**
     * @var VendorCategoryRepository
     */
    private $vendorCategoryRepository;

    public function __construct(
        VendorRepository $vendorRepository,
        VendorCategoryRepository $vendorCategoryRepository,
        EntityManagerInterface $entityManager
    ){
        $this->vendorRepository = $vendorRepository;
        $this->entityManager = $entityManager;
        $this->vendorCategoryRepository = $vendorCategoryRepository;
    }

    /**
     * @Route("/vendors/list/{page<\d+>?1}", name="admin_vendor_list")
     */
    public function indexAction($page): Response
    {
        $vendorCriteria = VendorCriteria::fromArray([]);

        $paginatedVendors = $this->vendorRepository->paginateVendors(
            $vendorCriteria,
            $page,
            Pagination::ITEM_PER_PAGE
        );

        return $this->render('admin/page/vendor/list.html.twig', [
            'vendors' => $paginatedVendors
        ]);
    }

    /**
     * @Route("/vendors/new", name="admin_vendor_new")
     */
    public function createAction(Request $request)
    {
        $categories = $this->vendorCategoryRepository->getAllCategories();

        $vendor = new Vendor();
        $form = $this->createForm(VendorFormType::class, $vendor, [
            'categories' => $categories
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $vendor->setCode($this->vendorRepository->generateVendorCode());

            $this->entityManager->persist($vendor);
            $this->entityManager->flush();

            $this->addFlash('success', sprintf('Vendor %s created successfully', $vendor->getCode()));

            return $this->redirectToRoute('admin_vendor_list');
        }

        return $this->render('admin/page/vendor/new.html.twig', [
            'form' => $form->createView()
        ]);
    }

    /**
     * @Route("/vendors/edit/{vendor}", name="admin_vendor_edit")
     */
    public function editAction(Request $request, Vendor $vendor)
    {
        $categories = $this->vendorCategoryRepository->getAllCategories();

        $form = $this->createForm(VendorFormType::class, $vendor, [
            'categories' => $categories,
            'activity' => $vendor->getActivity()
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush();

            $this->addFlash('success', sprintf('Vendor %s updated successfully', $vendor->getCode()));

            return $this->redirectToRoute('admin_vendor_list');
        }

        return $this->render('admin/page/vendor/edit.html.twig', [
            'form' => $form->createView()
        ]);
    }

    /**
     * @Route("/vendors/view/{vendor}", name="admin_vendor_view")
     */
    public function viewAction(Request $request, Vendor $vendor)
    {
        return $this->render('admin/page/vendor/view.html.twig', [
            'vendor' => $vendor
        ]);
    }

    /**
     * @Route("/vendors/delete/{vendor}", name="admin_vendor_delete")
     * @IsGranted("ROLE_SUPER_ADMIN")
     */
    public function deleteAction(Request $request, Vendor $vendor)
    {
        $form = $this->createFormBuilder([])
            ->getForm()
        ;

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $vendorCode = $vendor->getCode();

            foreach ($vendor->getTransactions() as $transaction) {
                $this->entityManager->remove($transaction);
            }
            $this->entityManager->remove($vendor);
            $this->entityManager->flush();

            $this->addFlash('success', sprintf('Vendor %s deleted successfully', $vendorCode));

            return $this->redirectToRoute('admin_vendor_list');
        }

        return $this->render('admin/page/vendor/delete.html.twig', [
            'vendor' => $vendor,
            'form'   => $form->createView()
        ]);
    }

    /**
     * @Route("/vendors/status/{vendor}", name="admin_vendor_toogle_status")
     */
    public function toogleStatusAction(Request $request, Vendor $vendor)
    {
        if ($vendor->isActive()) {
            $vendor->setIsActivated(false);
            $message = sprintf('Vendor %s is blocked', $vendor->getCode());
        } else {
            $vendor->setIsActivated(true);
            $message = sprintf('Vendor %s is activated', $vendor->getCode());
        }

        $this->entityManager->flush();

        $this->addFlash('success', $message);

        return $this->redirectToRoute('admin_vendor_list');
    }
}
