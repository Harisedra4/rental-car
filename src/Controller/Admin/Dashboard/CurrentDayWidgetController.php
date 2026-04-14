<?php

namespace App\Controller\Admin\Dashboard;


use App\Service\Pickup\RetrievePickupManager;
use App\Service\Returns\RetrieveReturnsManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class CurrentDayWidgetController extends AbstractController
{
    /**
     * @var \App\Service\Pickup\RetrievePickupManager
     */
    private $retrievePickupManager;

    /**
     * @var \App\Service\Returns\RetrieveReturnsManager
     */
    private $retrieveReturnsManager;

    public function __construct(
        RetrievePickupManager $retrievePickupManager,
        RetrieveReturnsManager $retrieveReturnsManager
    ){
        $this->retrievePickupManager = $retrievePickupManager;
        $this->retrieveReturnsManager = $retrieveReturnsManager;
    }

    public function pickupAndReturnWidgetAction()
    {
        $pickup = $this->retrievePickupManager->getPickup();

        $return = $this->retrieveReturnsManager->getReturns();

        return $this->render('admin/page/dashboard/widget/currentDayWidget/pickupAndReturnWidget.html.twig', [
            'pickups' => $pickup,
            'returns' => $return
        ]);
    }
}