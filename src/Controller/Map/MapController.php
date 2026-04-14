<?php

namespace App\Controller\Map;

use App\Entity\Vendor\Vendor;
use App\Form\Vendor\VendorFormType;
use App\Repository\Vendor\VendorCategoryRepository;
use App\Repository\Vendor\VendorRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Security;
use Symfony\Component\Routing\Annotation\Route;

class MapController extends AbstractController
{
    private $vendorRepository;
    private $vendorCategoryRepository;

    public function __construct(
        VendorRepository $vendorRepository,
        VendorCategoryRepository $vendorCategoryRepository
    ) {
        $this->vendorRepository = $vendorRepository;
        $this->vendorCategoryRepository = $vendorCategoryRepository;
    }

    /**
     * @Route("/map", name="map_view")
     *
     *
     * @param Request $request
     * @param Security $security
     * @return Response
     */
    public function mapAction(Request $request, Security $security)
    {
        return $this->render('map/index.html.twig');
    }

    /**
     * @Route("/map/fetch-vendors", name="map_fetch_vendors")
     *
     */
    public function fetchVendorsAction(): JsonResponse
    {
        $vendors = $this->vendorRepository->findAll();

        $vendors = array_map(function (Vendor $vendor) {
            return $vendor->jsonSerialize();
        }, $vendors);

        $categories = ['All'];
        $categories = array_merge($categories, array_values($this->vendorCategoryRepository->getAllCategories()));

        return new JsonResponse([
            'hits' => $vendors,
            'categories' => $categories
        ]);
    }
}