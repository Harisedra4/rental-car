<?php

namespace App\Security\Voter;

use App\Entity\JobAssignment;
use App\Entity\User\User;
use App\Entity\Vehicle\BusinessLead;
use App\Security\Voter\PermissionChecker\PermissionCheckerRegistry;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class JobAssignmentVoter extends Voter
{
    const CREATE = 'CREATE';
    const VIEW = 'VIEW';
    const EDIT = 'EDIT';
    const DELETE = 'DELETE';
    const SEND_NOTIFICATION = 'SEND_NOTIFICATION';
    const GENERATE_PDF = 'GENERATE_PDF';

    public const SUPPORTED_ATTRIBUTES = [
        self::CREATE,
        self::VIEW,
        self::EDIT,
        self::DELETE,
        self::SEND_NOTIFICATION,
        self::GENERATE_PDF,
    ];

    /**
     * @var PermissionCheckerRegistry
     */
    private $permissionCheckerRegistry;

    public function __construct(PermissionCheckerRegistry $permissionCheckerRegistry)
    {
        $this->permissionCheckerRegistry = $permissionCheckerRegistry;
    }

    protected function supports($attribute, $subject): bool
    {
        if (!in_array($attribute, self::SUPPORTED_ATTRIBUTES)) {
            return false;
        }

        // For CREATE, VIEW, GENERATE_PDF, subject can be null (class-level permission)
        // For EDIT, DELETE, SEND_NOTIFICATION, subject must be a JobAssignment instance
        if (in_array($attribute, [self::EDIT, self::DELETE, self::SEND_NOTIFICATION])) {
            return $subject instanceof JobAssignment;
        }

        return true;
    }

    protected function voteOnAttribute($attribute, $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        if (!$user instanceof User && !$user instanceof BusinessLead) {
            return false;
        }

        $checker = $this->permissionCheckerRegistry->getChecker($user, $subject);
        if (!$checker) {
            return false;
        }

        $methodName = $this->convertAttributeToMethodName($attribute);
        if (!method_exists($checker, $methodName)) {
            return false;
        }

        $reflection = new \ReflectionMethod($checker, $methodName);
        $requiredParams = $reflection->getNumberOfRequiredParameters();

        if ($requiredParams === 1) {
            return $checker->$methodName($user);
        } else {
            return $checker->$methodName($user, $subject);
        }
    }

    private function convertAttributeToMethodName(string $attribute): string
    {
        $parts = explode('_', strtolower($attribute));
        $pascalCase = array_map('ucfirst', $parts);
        
        return 'can' . implode('', $pascalCase);
    }
}