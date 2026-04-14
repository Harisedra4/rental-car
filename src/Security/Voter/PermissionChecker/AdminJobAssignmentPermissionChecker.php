<?php

namespace App\Security\Voter\PermissionChecker;

use App\Entity\JobAssignment;
use App\Entity\User\User;
use Symfony\Component\Security\Core\Security;

class AdminJobAssignmentPermissionChecker implements JobAssignmentPermissionCheckerInterface
{
    private $security;

    public function __construct(Security $security)
    {
        $this->security = $security;
    }

    public function supports($user, $subject): bool
    {
        return $subject instanceof JobAssignment 
            && $user instanceof User 
            && $this->security->isGranted('ROLE_ADMIN');
    }

    public function canCreate($user): bool
    {
        return true;
    }

    public function canView($user): bool
    {
        return true;
    }

    public function canEdit($user, JobAssignment $subject): bool
    {
        return true;
    }

    public function canDelete($user, JobAssignment $subject): bool
    {
        return true;
    }

    public function canSendNotification($user, JobAssignment $subject): bool
    {
        return true;
    }

    public function canGeneratePdf($user): bool
    {
        return true;
    }
}