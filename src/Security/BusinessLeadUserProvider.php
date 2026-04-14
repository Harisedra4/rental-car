<?php

namespace App\Security;

use App\Entity\Vehicle\BusinessLead;
use App\Repository\Vehicle\BusinessLeadRepository;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\Exception\UsernameNotFoundException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

class BusinessLeadUserProvider implements UserProviderInterface
{
    private $businessLeadRepository;

    public function __construct(BusinessLeadRepository $businessLeadRepository)
    {
        $this->businessLeadRepository = $businessLeadRepository;
    }

    public function loadUserByUsername($username)
    {
        return $this->loadUserByIdentifier($username);
    }

    public function loadUserByIdentifier(string $identifier): UserInterface
    {
        $businessLead = $this->businessLeadRepository->findOneBy(['name' => $identifier]);

        if (!$businessLead) {
            throw new UsernameNotFoundException(sprintf('Business Lead "%s" not found.', $identifier));
        }

        return $businessLead;
    }

    public function refreshUser(UserInterface $user): UserInterface
    {
        if (!$user instanceof BusinessLead) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', get_class($user)));
        }

        return $this->loadUserByIdentifier($user->getUserIdentifier());
    }

    public function supportsClass($class): bool
    {
        return BusinessLead::class === $class || is_subclass_of($class, BusinessLead::class);
    }
}