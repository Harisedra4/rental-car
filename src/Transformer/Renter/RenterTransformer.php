<?php

namespace App\Transformer\Renter;

use App\Entity\Interfacable\CommonRenterInfoInterface;

class RenterTransformer
{
    /**
     * Transform a renter (legacy or CRM) to form data array
     *
     * @param CommonRenterInfoInterface $renter
     * @param string $prefix
     * @return array
     */
    public function toForm(CommonRenterInfoInterface $renter, string $prefix = 'renter_'): array
    {
        return [
            $prefix . 'first_name' => $renter->getFirstName(),
            $prefix . 'last_name' => $renter->getLastName(),
            $prefix . 'address' => $renter->getStreet(),
            $prefix . 'city' => $renter->getCity(),
            $prefix . 'country' => $renter->getCountry(),
            $prefix . 'phone' => $renter->getPhone(),
            $prefix . 'email' => $renter->getEmail(),
        ];
    }
}