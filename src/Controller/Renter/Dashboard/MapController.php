<?php

namespace App\Controller\Renter\Dashboard;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;

class MapController extends AbstractController
{
    /**
     * @Route("/renter/map", name="renter_map")
     */
    public function indexAction()
    {
        return $this->render('renter/page/map/index.html.twig');
    }
}