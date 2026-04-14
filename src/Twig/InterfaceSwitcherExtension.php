<?php

namespace App\Twig;

use App\DTO\InterfaceSwitcher\InterfaceDefinition;
use App\Service\InterfaceSwitcher\InterfaceRegistry;
use Symfony\Component\Security\Core\Security;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Twig extension for interface switching functionality
 */
class InterfaceSwitcherExtension extends AbstractExtension
{
    /** @var InterfaceRegistry */
    private $interfaceRegistry;

    /** @var Security */
    private $security;

    /**
     * @param InterfaceRegistry $interfaceRegistry
     * @param Security $security
     */
    public function __construct(InterfaceRegistry $interfaceRegistry, Security $security)
    {
        $this->interfaceRegistry = $interfaceRegistry;
        $this->security = $security;
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('get_available_interfaces', [$this, 'getAvailableInterfaces']),
            new TwigFunction('get_current_interface', [$this, 'getCurrentInterface']),
            new TwigFunction('has_multiple_interfaces', [$this, 'hasMultipleInterfaces']),
        ];
    }

    /**
     * Get all interfaces available for the current user
     *
     * @return InterfaceDefinition[]
     */
    public function getAvailableInterfaces(): array
    {
        $user = $this->security->getUser();

        if (!$user) {
            return [];
        }

        return $this->interfaceRegistry->getAccessibleInterfaces($user);
    }

    /**
     * Get the current interface based on the current route
     *
     * @param string $currentRoute
     * @return InterfaceDefinition|null
     */
    public function getCurrentInterface(string $currentRoute): ?InterfaceDefinition
    {
        return $this->interfaceRegistry->detectCurrentInterface($currentRoute);
    }

    /**
     * Check if the current user has access to multiple interfaces
     *
     * @return bool
     */
    public function hasMultipleInterfaces(): bool
    {
        $availableInterfaces = $this->getAvailableInterfaces();

        return count($availableInterfaces) > 1;
    }
}