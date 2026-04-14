<?php

namespace App\Service\Representative;

use App\Entity\Vehicle\BusinessLead;
use App\Repository\UserRepository;
use Symfony\Component\Security\Core\User\UserInterface;

class AdminRepresentativeProvider implements RepresentativeProviderInterface
{
    private $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function supports(?UserInterface $currentUser): bool
    {
        if (!$currentUser || $currentUser instanceof BusinessLead) {
            return false;
        }

        $roles = $currentUser->getRoles();
        return in_array('ROLE_ADMIN', $roles, true) || in_array('ROLE_SUPER_ADMIN', $roles, true);
    }

    public function getRepresentatives(?UserInterface $currentUser): array
    {
        return $this->userRepository->findByRoles(['ROLE_REP']);
    }
}

