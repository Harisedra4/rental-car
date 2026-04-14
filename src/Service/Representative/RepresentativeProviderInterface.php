<?php

namespace App\Service\Representative;

use App\Entity\User\User;
use Symfony\Component\Security\Core\User\UserInterface;

interface RepresentativeProviderInterface
{
    public function supports(?UserInterface $currentUser): bool;

    public function getRepresentatives(?UserInterface $currentUser): array;
}

