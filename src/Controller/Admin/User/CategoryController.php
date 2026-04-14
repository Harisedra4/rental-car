<?php

namespace App\Controller\Admin\User;


use App\DTO\Pagination\Pagination;
use App\Entity\User\UserCategory;
use App\Form\User\UserCategoryFormType;
use App\Model\Pagination\Criteria;
use App\Repository\User\UserCategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


/**
 * @Route("/user-category", name="admin_user_category_")
 * @IsGranted("ROLE_ADMIN")
 */
class CategoryController extends AbstractController
{

    /**
     * @var EntityManagerInterface $entityManager
     */
    protected $entityManager;


    /**
     * @var UserCategoryRepository
     */
    private $repository;

    public function __construct(
        UserCategoryRepository $repository,
        EntityManagerInterface $entityManager
    )
    {
        $this->repository = $repository;
        $this->entityManager = $entityManager;
    }

    /**
     * @Route("/{page<\d+>?1}", name="list")
     */
    public function indexAction($page): Response
    {

        $criteria = Criteria::fromArray([]);

        $paginatedCollection = $this->repository->paginateCollection(
            $criteria,
            $page,
            Pagination::ITEM_PER_PAGE,
            'admin_user_category_list'
        );

        return $this->render('admin/page/user/category/list.html.twig', [
            'collection' => $paginatedCollection
        ]);
    }

    /**
     * @Route("/new", name="new")
     * @Route("/{item}/edit", name="edit")
     */
    public function createAction(Request $request, ?UserCategory $item = null)
    {
        $entity = $item ?? new UserCategory();
        $form = $this->createForm(UserCategoryFormType::class, $entity);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($entity);
            $this->entityManager->flush();

            $this->addFlash('success', 'User category saved successfully');

            return $this->redirectToRoute('admin_user_category_list');
        }

        return $this->render('admin/page/user/category/form.html.twig', [
            'form' => $form->createView()
        ]);
    }

    /**
     * @Route("/{item}/show", name="show")
     */
    public function showAction(UserCategory $item): Response
    {
        return $this->render('admin/page/user/category/show.html.twig', [
            'item' => $item
        ]);
    }

    /**
     * @Route("/{item}/delete", name="delete")
     */
    public function deleteAction(UserCategory $item): RedirectResponse
    {
        $this->entityManager->remove($item);
        $this->entityManager->flush();

        $this->addFlash('success', 'User category deleted successfully');

        return $this->redirectToRoute('admin_user_category_list');
    }
}