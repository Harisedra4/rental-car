<?php

declare(strict_types=1);

namespace App\Controller\Admin\Partner;

use App\DTO\Pagination\Pagination;
use App\Entity\Partner\Partner;
use App\Form\Partner\PartnerFormType;
use App\Model\Pagination\Criteria;
use App\Repository\Partner\PartnerRepository;
use Doctrine\ORM\EntityManagerInterface;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/partners", name="admin_partner_")
 * @IsGranted("ROLE_ADMIN")
 */
class PartnerController extends AbstractController
{

    /**
     * @var EntityManagerInterface $entityManager
     */
    protected $entityManager;

    /**
     * @var PartnerRepository
     */
    private $repository;

    public function __construct(
        PartnerRepository $repository,
        EntityManagerInterface $entityManager
    ) {
        $this->repository = $repository;
        $this->entityManager = $entityManager;
    }

    /**
     * @Route("/{page<\d+>?1}", name="list")
     */
    public function indexAction(int $page): Response
    {

        $criteria = Criteria::fromArray([]);

        $paginatedCollection = $this->repository->paginateCollection(
            $criteria,
            $page,
            Pagination::ITEM_PER_PAGE,
            'admin_partner_list'
        );

        return $this->render('admin/page/partner/partner/list.html.twig', [
            'pagination' => $paginatedCollection
        ]);
    }

    /**
     * @Route("/new", name="new")
     * @Route("/{partner}/edit", name="edit")
     */
    public function createAction(Request $request, ?Partner $partner = null)
    {
        $entity = $partner ?? new Partner();
        $form = $this->createForm(PartnerFormType::class, $entity);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->entityManager->persist($entity);
            $this->entityManager->flush();

            $this->addFlash('success', 'Partner saved successfully');

            return $this->redirectToRoute('admin_partner_list');
        }

        return $this->render('admin/page/partner/partner/form.html.twig', [
            'form' => $form->createView()
        ]);
    }

    /**
     * @Route("/{partner}/show", name="show")
     */
    public function showAction(Partner $partner): Response
    {
        return $this->render('admin/page/partner/partner/show.html.twig', [
            'entity' => $partner
        ]);
    }

    /**
     * @Route("/{partner}/delete", name="delete")
     */
    public function deleteAction(Partner $partner): RedirectResponse
    {
        $this->entityManager->remove($partner);
        $this->entityManager->flush();

        $this->addFlash('success', 'Partner deleted successfully');

        return $this->redirectToRoute('admin_partner_list');
    }
}
