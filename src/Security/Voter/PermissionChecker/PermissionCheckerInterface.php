<?php

namespace App\Security\Voter\PermissionChecker;

use App\Entity\JobAssignment;

interface PermissionCheckerInterface
{
    public function supports($user, $subject): bool;

    public function canCreate($user): bool;

    public function canView($user): bool;

}