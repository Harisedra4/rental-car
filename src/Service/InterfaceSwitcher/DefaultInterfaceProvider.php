<?php

namespace App\Service\InterfaceSwitcher;

use App\DTO\InterfaceSwitcher\InterfaceDefinition;

/**
 * Default provider for application interfaces
 * This can be extended or replaced with other providers in the future
 */
class DefaultInterfaceProvider implements InterfaceProviderInterface
{
    /**
     * @return InterfaceDefinition[]
     */
    public function getInterfaces(): array
    {
        return [
            new InterfaceDefinition(
                'admin',
                'Admin',
                'admin_dashboard',
                ['ROLE_ADMIN', 'ROLE_SUPER_ADMIN'],
                100
            ),
            new InterfaceDefinition(
                'rep',
                'Representative',
                'rep_job_assignment_list',
                ['ROLE_REP'],
                50
            ),
            // Future interfaces can be added here:
            // new InterfaceDefinition(
            //     'vendor',
            //     'Vendor Interface',
            //     'vendor_dashboard',
            //     ['ROLE_VENDOR'],
            //     30
            // ),
        ];
    }
}