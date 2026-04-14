<?php

namespace App\Security\Voter\PermissionChecker;

use App\Entity\JobAssignment;
use App\Entity\Vehicle\BusinessLead;

class RcfaJobAssignmentPermissionChecker implements JobAssignmentPermissionCheckerInterface
{
    public function supports($user, $subject): bool
    {
        return $subject instanceof JobAssignment && $user instanceof BusinessLead;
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
        if ($subject->getBookingRef()){
            return false;
        }

        return true;
    }

    public function canDelete($user, JobAssignment $subject): bool
    {
        // RCFA can delete job assignments
        // Similar to canEdit, you can add specific business rules here
        return true;
    }

    public function canSendNotification($user, JobAssignment $subject): bool
    {
        // RCFA can send notifications for job assignments
        return true;
    }

    public function canGeneratePdf($user): bool
    {
        // RCFA can generate PDFs
        return true;
    }
}