<?php

namespace App\Controller\Admin\Dashboard;


use App\Legacy\Repository\Renter\RenterRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class SearchWidgetController extends AbstractController
{
    /**
     * @var \App\Legacy\Repository\Renter\RenterRepository
     */
    private $renterRepository;

    public function __construct(
        RenterRepository $renterRepository
    ) {
        $this->renterRepository = $renterRepository;
    }

    public function searchWidgetAction()
    {
        /**
         * Find renters
         */
        $renters = $this->renterRepository->findAllRenters();

        return $this->render('admin/page/dashboard/widget/searchWidget/searchWidget.html.twig', [
          'renters'   => $renters
        ]);
    }
}