<?php

namespace App\Service\InterfaceSwitcher;

use App\DTO\InterfaceSwitcher\InterfaceDefinition;

/**
 * Interface for providers that register application interfaces
 * Following the Open/Closed Principle: open for extension, closed for modification
 */
interface InterfaceProviderInterface
{
    /**
     * Returns an array of InterfaceDefinition objects
     *
     * @return InterfaceDefinition[]
     */
    public function getInterfaces(): array;
}