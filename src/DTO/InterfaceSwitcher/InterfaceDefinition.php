<?php

namespace App\DTO\InterfaceSwitcher;

/**
 * Value Object representing an application interface
 */
class InterfaceDefinition
{
    /** @var string */
    private $code;

    /** @var string */
    private $label;

    /** @var string */
    private $routeName;

    /** @var array */
    private $requiredRoles;

    /** @var int */
    private $priority;

    /**
     * @param string $code
     * @param string $label
     * @param string $routeName
     * @param array $requiredRoles
     * @param int $priority
     */
    public function __construct(
        string $code,
        string $label,
        string $routeName,
        array  $requiredRoles,
        int $priority = 0
    ) {
        $this->code = $code;
        $this->label = $label;
        $this->routeName = $routeName;
        $this->requiredRoles = $requiredRoles;
        $this->priority = $priority;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getRouteName(): string
    {
        return $this->routeName;
    }

    public function getRequiredRoles(): array
    {
        return $this->requiredRoles;
    }

    public function getPriority(): int
    {
        return $this->priority;
    }

    /**
     * Check if user has at least one of the required roles
     *
     * @param array $userRoles
     * @return bool
     */
    public function isAccessibleByRoles(array $userRoles): bool
    {
        foreach ($this->requiredRoles as $requiredRole) {
            if (in_array($requiredRole, $userRoles, true)) {
                return true;
            }
        }

        return false;
    }
}