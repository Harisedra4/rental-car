<?php

namespace App\Controller\Admin\Vendor;

use App\DTO\Criteria\VendorCategoryCriteria;
use App\DTO\Pagination\Pagination;
use App\Entity\Vendor\VendorCategory;
use App\Form\Vendor\VendorCategoryFormType;
use App\Repository\Vendor\VendorCategoryRepository;
use App\Repository\Vendor\VendorRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class VendorCategoryController extends AbstractController
{
    /**
     * @var EntityManagerInterface
     */
    private $entityManager;

    /**
     * @var VendorCategoryRepository
     */
    private $vendorCategoryRepository;

    public function __construct(
        EntityManagerInterface $entityManager,
        VendorCategoryRepository $vendorCategoryRepository
    ){
        $this->entityManager = $entityManager;
        $this->vendorCategoryRepository = $vendorCategoryRepository;
    }

    /**
     * @Route("/vendors/category/list/{page<\d+>?1}", name="admin_vendor_category_list")
     */
    public function indexAction($page): Response
    {
        $vendorCategoryCriteria = VendorCategoryCriteria::fromArray([]);

        $paginatedVendorCategories = $this->vendorCategoryRepository->paginateVendorCategories(
            $vendorCategoryCriteria,
            $page,
            Pagination::ITEM_PER_PAGE
        );

        return $this->render('admin/page/vendor/category/list.html.twig', [
            'categories' => $paginatedVendorCategories
        ]);
    }

    /**
     * @Route("/vendors/category/new", name="admin_vendor_category_new")
     */
    public function createAction(Request $request)
    {
        $category = new VendorCategory();
        $form = $this->createForm(VendorCategoryFormType::class, $category);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $this->entityManager->persist($category);
            $this->entityManager->flush();

            $this->addFlash('success', sprintf('Vendor Category %s created successfully', $category->getName()));

            return $this->redirectToRoute('admin_vendor_category_list');
        }

        return $this->render('admin/page/vendor/category/new.html.twig', [
            'form' => $form->createView()
        ]);
    }

    /**
     * @Route("/vendors/category/edit/{category}", name="admin_vendor_category_edit")
     */
    public function editAction(Request $request, VendorCategory $category)
    {
        $form = $this->createForm(VendorCategoryFormType::class, $category);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->flush();

            $this->addFlash('success', sprintf('Vendor Category %s updated successfully', $category->getName()));

            return $this->redirectToRoute('admin_vendor_category_list');
        }

        return $this->render('admin/page/vendor/category/edit.html.twig', [
            'form' => $form->createView()
        ]);
    }

    /**
     * @Route("/vendors/category/view/{category}", name="admin_vendor_category_view")
     */
    public function viewAction(Request $request, VendorCategory $category)
    {
        $categories = $this->vendorCategoryRepository->findBy(['name' => $category]);

        return $this->render('admin/page/vendor/category/view.html.twig', [
            'category' => $category,
            'categories' => $categories
        ]);
    }
}
