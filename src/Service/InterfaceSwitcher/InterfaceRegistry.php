<?php

namespace App\Service\InterfaceSwitcher;

use App\DTO\InterfaceSwitcher\InterfaceDefinition;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * Registry service that manages all application interfaces
 * Single Responsibility: Manages the collection of available interfaces
 * Open/Closed: Can accept new providers without modification
 */
class InterfaceRegistry
{
    /**
     * @var InterfaceProviderInterface[]
     */
    private $providers = [];

    /**
     * @var InterfaceDefinition[]|null
     */
    private $cachedInterfaces = null;

    /**
     * Constructor injection of providers (Dependency Inversion Principle)
     *
     * @param iterable $providers
     */
    public function __construct(iterable $providers)
    {
        foreach ($providers as $provider) {
            $this->addProvider($provider);
        }
    }

    /**
     * Add a provider to the registry
     *
     * @param InterfaceProviderInterface $provider
     */
    public function addProvider(InterfaceProviderInterface $provider)
    {
        $this->providers[] = $provider;
        $this->cachedInterfaces = null; // Invalidate cache
    }

    /**
     * Get all registered interfaces
     *
     * @return InterfaceDefinition[]
     */
    public function getAllInterfaces(): ?array
    {
        if ($this->cachedInterfaces === null) {
            $this->cachedInterfaces = $this->loadInterfaces();
        }

        return $this->cachedInterfaces;
    }

    /**
     * Get interfaces accessible by the given user
     *
     * @param UserInterface $user
     * @return InterfaceDefinition[]
     */
    public function getAccessibleInterfaces(UserInterface $user): array
    {
        $userRoles = $user->getRoles();
        $interfaces = $this->getAllInterfaces();

        return array_filter($interfaces, function (InterfaceDefinition $interface) use ($userRoles) {
            return $interface->isAccessibleByRoles($userRoles);
        });
    }

    public function getInterfaceByCode(string $code): ?InterfaceDefinition
    {
        foreach ($this->getAllInterfaces() as $interface) {
            if ($interface->getCode() === $code) {
                return $interface;
            }
        }

        return null;
    }

    /**
     * Detect current interface based on route name
     *
     * @param string $currentRoute
     * @return InterfaceDefinition|null
     */
    public function detectCurrentInterface(string $currentRoute): ?InterfaceDefinition
    {
        foreach ($this->getAllInterfaces() as $interface) {
            // Check if current route starts with the interface route prefix
            $routePrefix = explode('_', $interface->getRouteName())[0];
            if (strpos($currentRoute, $routePrefix) === 0) {
                return $interface;
            }
        }

        return null;
    }

    /**
     * Load all interfaces from providers and sort by priority
     *
     * @return InterfaceDefinition[]
     */
    private function loadInterfaces(): array
    {
        $interfaces = [];

        foreach ($this->providers as $provider) {
            foreach ($provider->getInterfaces() as $interface) {
                $interfaces[] = $interface;
            }
        }

        // Sort by priority (highest first)
        usort($interfaces, function (InterfaceDefinition $a, InterfaceDefinition $b) {
            return $b->getPriority() <=> $a->getPriority();
        });

        return $interfaces;
    }
}