<?php

namespace App\Controller\Admin\Dashboard;


use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    /**
     * @Route("/", name="admin_dashboard")
     * @return Response
     */
    public function indexAction()
    {
        return $this->render('admin/page/dashboard/index.html.twig');
    }
}
