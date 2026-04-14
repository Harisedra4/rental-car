<?php

namespace App\Controller\Admin\Vehicle;


use App\DTO\Pagination\Pagination;
use App\Entity\Vehicle\BusinessLead;
use App\Form\Vehicle\BusinessLeadChangePasswordFormType;
use App\Form\Vehicle\BusinessLeadFormType;
use App\Model\Pagination\Criteria;
use App\Repository\Vehicle\BusinessLeadRepository;
use Doctrine\ORM\EntityManagerInterface;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


/**
 * @Route("/business-lead", name="admin_business_lead_")
 * @IsGranted("ROLE_ADMIN")
 */
class BusinessLeadController extends AbstractController
{

    /**
     * @var EntityManagerInterface $entityManager
     */
    protected $entityManager;


    /**
     * @var BusinessLeadRepository
     */
    private $repository;

    /**
     * @var UserPasswordEncoderInterface
     */
    private $passwordEncoder;

    public function __construct(
        BusinessLeadRepository $repository,
        EntityManagerInterface $entityManager,
        UserPasswordEncoderInterface $passwordEncoder
    ) {
        $this->repository = $repository;
        $this->entityManager = $entityManager;
        $this->passwordEncoder = $passwordEncoder;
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
            'admin_business_lead_list'
        );

        return $this->render('admin/page/vehicle/business-lead/list.html.twig', [
          'collection' => $paginatedCollection
        ]);
    }

    /**
     * @Route("/new", name="new")
     * @Route("/{item}/edit", name="edit")
     */
    public function createAction(Request $request, ?BusinessLead $item = null)
    {
        $entity = $item ?? new BusinessLead();
        $form = $this->createForm(BusinessLeadFormType::class, $entity, [
            'is_edit' => (bool) $item,
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();
            if (null !== $plainPassword && '' !== $plainPassword) {
                $entity->setPassword($this->passwordEncoder->encodePassword($entity, $plainPassword));
            }
            $this->entityManager->persist($entity);
            $this->entityManager->flush();

            $this->addFlash('success', 'Business Lead saved successfully');

            return $this->redirectToRoute('admin_business_lead_list');
        }

        return $this->render('admin/page/vehicle/business-lead/form.html.twig', [
          'form' => $form->createView()
        ]);
    }

    /**
     * @Route("/{item}/show", name="show")
     */
    public function showAction(BusinessLead $item): Response
    {
        return $this->render('admin/page/vehicle/business-lead/show.html.twig', [
            'item' => $item
        ]);
    }

    /**
     * @Route("/{item}/password-change", name="change_password")
     */
    public function changePasswordAction(Request $request, BusinessLead $item): Response
    {
        $form = $this->createForm(BusinessLeadChangePasswordFormType::class, $item);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();
            $item->setPassword($this->passwordEncoder->encodePassword($item, $plainPassword));
            $this->entityManager->flush();

            $this->addFlash('success', 'RCFA password updated successfully');

            return $this->redirectToRoute('admin_business_lead_list');
        }

        return $this->render('admin/page/vehicle/business-lead/change-password.html.twig', [
            'form' => $form->createView(),
            'item' => $item,
        ]);
    }

    /**
     * @Route("/{item}/delete", name="delete")
     */
    public function deleteAction(BusinessLead $item): RedirectResponse
    {
        $this->entityManager->remove($item);
        $this->entityManager->flush();

        $this->addFlash('success', 'Business Lead deleted successfully');

        return $this->redirectToRoute('admin_business_lead_list');
    }
}
