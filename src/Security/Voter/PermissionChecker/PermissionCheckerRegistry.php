<?php

namespace App\Security\Voter\PermissionChecker;

class PermissionCheckerRegistry
{
    /**
     * @var PermissionCheckerInterface[]
     */
    private $checkers = [];

    /**
     * @param iterable|PermissionCheckerInterface[] $checkers
     */
    public function __construct(iterable $checkers)
    {
        foreach ($checkers as $checker) {
            $this->addChecker($checker);
        }
    }

    public function addChecker(PermissionCheckerInterface $checker): void
    {
        $this->checkers[] = $checker;
    }

    public function getChecker($user, $subject): ?PermissionCheckerInterface
    {
        foreach ($this->checkers as $checker) {
            if ($checker->supports($user, $subject)) {
                return $checker;
            }
        }

        return null;
    }
}