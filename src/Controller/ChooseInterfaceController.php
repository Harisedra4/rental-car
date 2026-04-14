<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ChooseInterfaceController extends AbstractController
{
    /**
     * @Route("/choose-interface", name="choose_interface")
     */
    public function choose(): Response
    {
        return $this->render('choose_interface/index.html.twig');
    }
}


