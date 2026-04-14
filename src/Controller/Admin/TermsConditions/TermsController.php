<?php

namespace App\Controller\Admin\TermsConditions;


use App\Entity\TermsConditions\Terms;
use App\Form\TermsConditions\TermsFormType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;

class TermsController extends AbstractController
{
    /**
     * @Route("/terms_conditions", name="admin_terms_conditions")
     * @return Response
     */
    public function indexAction()
    {
        $terms = $this->getDoctrine()->getRepository(Terms::class)->findAll();

        return $this->render('admin/page/terms_conditions/list.html.twig', [
          'terms'  => $terms
        ]);
    }

    /**
     * @Route("/terms_conditions/new", name="admin_terms_conditions_new")
     * @IsGranted("ROLE_SUPER_ADMIN")
     */
    public function createAction(Request $request)
    {
        $term = new Terms();
        $form = $this->createForm(TermsFormType::class, $term);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->getDoctrine()->getManager()->persist($term);
            $this->getDoctrine()->getManager()->flush();

            $this->addFlash('success', 'Term created successful');

            return $this->redirectToRoute('admin_terms_conditions');
        }

        return $this->render('admin/page/terms_conditions/new.html.twig', [
            'form' => $form->createView()
        ]);
    }

    /**
     * @Route("/terms_conditions/edit/{term}", name="admin_terms_conditions_edit")
     * @IsGranted("ROLE_SUPER_ADMIN")
     */
    public function editAction(Request $request, Terms $term)
    {
        $form = $this->createForm(TermsFormType::class, $term);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->getDoctrine()->getManager()->flush();

            $this->addFlash('success', 'Term updated successful');

            return $this->redirectToRoute('admin_terms_conditions');
        }

        return $this->render('admin/page/terms_conditions/edit.html.twig', [
          'form' => $form->createView()
        ]);
    }

    /**
     * @Route("/terms_conditions/delete/{term}", name="admin_terms_conditions_delete")
     * @IsGranted("ROLE_SUPER_ADMIN")
     */
    public function deleteAction(Request $request, Terms $term)
    {
        $this->getDoctrine()->getManager()->remove($term);
        $this->getDoctrine()->getManager()->flush();

        $this->addFlash('success', 'Term deleted successful');

        return $this->redirectToRoute('admin_terms_conditions');
    }
}