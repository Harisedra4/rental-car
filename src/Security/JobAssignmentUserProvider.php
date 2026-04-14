<?php

namespace App\Security;

use App\Entity\User\User;
use App\Entity\Vehicle\BusinessLead;
use App\Repository\UserRepository;
use App\Repository\Vehicle\BusinessLeadRepository;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;
use Symfony\Component\Security\Core\Exception\UsernameNotFoundException;

/**
 * UserProvider composite qui peut gérer à la fois les User (Admin) et les BusinessLead (RCFA)
 * pour les routes job-assignments
 */
class JobAssignmentUserProvider implements UserProviderInterface
{
    private $userRepository;
    private $businessLeadRepository;

    public function __construct(
        UserRepository $userRepository,
        BusinessLeadRepository $businessLeadRepository
    ) {
        $this->userRepository = $userRepository;
        $this->businessLeadRepository = $businessLeadRepository;
    }

    public function loadUserByUsername($username)
    {
        return $this->loadUserByIdentifier($username);
    }

    public function loadUserByIdentifier(string $identifier): UserInterface
    {
        // Essayer d'abord avec BusinessLead
        $businessLead = $this->businessLeadRepository->findOneBy(['name' => $identifier]);
        if ($businessLead) {
            return $businessLead;
        }

        // Si non trouvé, essayer avec User (Admin)
        $user = $this->userRepository->findOneActiveByUsernameOrEmail($identifier);
        if ($user) {
            return $user;
        }

        throw new UsernameNotFoundException(sprintf('User "%s" not found.', $identifier));
    }

    public function refreshUser(UserInterface $user): UserInterface
    {
        if ($user instanceof BusinessLead) {
            $identifier = method_exists($user, 'getUserIdentifier') ? $user->getUserIdentifier() : $user->getUsername();
            $refreshedUser = $this->businessLeadRepository->findOneBy(['name' => $identifier]);
            if (!$refreshedUser) {
                throw new UsernameNotFoundException(sprintf('Business Lead "%s" not found.', $identifier));
            }
            return $refreshedUser;
        }

        if ($user instanceof User) {
            $identifier = $user->getUsername();
            $refreshedUser = $this->userRepository->findOneActiveByUsernameOrEmail($identifier);
            if (!$refreshedUser) {
                throw new UsernameNotFoundException(sprintf('User "%s" not found.', $identifier));
            }
            return $refreshedUser;
        }

        throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', get_class($user)));
    }

    public function supportsClass($class): bool
    {
        return BusinessLead::class === $class 
            || is_subclass_of($class, BusinessLead::class)
            || User::class === $class
            || is_subclass_of($class, User::class);
    }
}

