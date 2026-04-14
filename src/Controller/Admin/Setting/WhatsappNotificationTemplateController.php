<?php

declare(strict_types=1);

namespace App\Controller\Admin\Setting;

use App\DTO\Pagination\Pagination;
use App\Entity\Template\Notification\Whatsapp;
use App\Form\Template\Notification\WhatsappFormType;
use App\Model\Pagination\Criteria;
use App\Repository\Template\Notification\WhatsappRepository;
use App\Service\WhatsApp\Template\WhatsappTemplateService;
use Doctrine\ORM\EntityManagerInterface;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


/**
 * @Route("/setting/whatsapp-notification-template", name="admin_whatsapp_notification_template_")
 */
class WhatsappNotificationTemplateController extends AbstractController
{

    /**
     * @Route("/list/{page<\d+>?1}", name="list")
     */
    public function index(int $page, WhatsappRepository $repository): Response
    {
        $criteria = Criteria::fromArray([]);

        $paginatedCollection = $repository->paginateCollection(
            $criteria,
            $page,
            Pagination::ITEM_PER_PAGE,
            'admin_whatsapp_notification_template_list'
        );

        return $this->render('admin/page/setting/whatsapp_notification_template.html.twig', [
            'pagination' => $paginatedCollection,
        ]);
    }


    /**
     * @Route("/edit/{item}", name="edit")
     * @IsGranted("ROLE_SUPER_ADMIN")
     */
    public function editAction(Request $request, Whatsapp $item, EntityManagerInterface $entityManager, WhatsappTemplateService $variableService)
    {
        $form = $this->createForm(WhatsappFormType::class, $item);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($item);
            $entityManager->flush();

            $this->addFlash('success', 'Whatsapp notification template updated successful');

            return $this->redirectToRoute('admin_whatsapp_notification_template_list');
        }

        return $this->render('admin/page/setting/whatsapp_notification_template/edit.html.twig', [
            'form' => $form->createView(),
            'item' => $item,
        ]);
    }
}
