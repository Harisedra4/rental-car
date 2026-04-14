<?php

namespace App\Security\Voter\PermissionChecker;

use App\Entity\JobAssignment;

interface JobAssignmentPermissionCheckerInterface extends PermissionCheckerInterface
{
    public function canEdit($user, JobAssignment $subject): bool;
    public function canDelete($user, JobAssignment $subject): bool;
    public function canSendNotification($user, JobAssignment $subject): bool;
    public function canGeneratePdf($user): bool;
}