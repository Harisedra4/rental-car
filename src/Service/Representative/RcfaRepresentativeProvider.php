<?php

namespace App\Service\Representative;

use App\Entity\Vehicle\BusinessLead;
use Symfony\Component\Security\Core\User\UserInterface;

class RcfaRepresentativeProvider implements RepresentativeProviderInterface
{
    public function supports(?UserInterface $currentUser): bool
    {
        return $currentUser instanceof BusinessLead;
    }

    public function getRepresentatives(?UserInterface $currentUser): array
    {
        if (!$currentUser instanceof BusinessLead) {
            return [];
        }

        return $currentUser->getRepresentatives()->toArray();
    }
}

