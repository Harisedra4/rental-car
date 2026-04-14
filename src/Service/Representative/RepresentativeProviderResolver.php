<?php

namespace App\Service\Representative;

use App\Entity\User\User;
use Symfony\Component\Security\Core\User\UserInterface;

class RepresentativeProviderResolver
{
    private $providers;

    public function __construct(iterable $providers)
    {
        $this->providers = $providers instanceof \Traversable 
            ? iterator_to_array($providers) 
            : (array) $providers;
    }

    public function getRepresentatives(?UserInterface $currentUser): array
    {
        foreach ($this->providers as $provider) {
            if ($provider->supports($currentUser)) {
                return $provider->getRepresentatives($currentUser);
            }
        }

        return [];
    }
}

