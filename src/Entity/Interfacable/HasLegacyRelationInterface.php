<?php

namespace App\Entity\Interfacable;

use App\Model\EntityLegacyRelationModel;

interface HasLegacyRelationInterface
{
    /**
     * @return EntityLegacyRelationModel[]
     */
    public function getFields(): array;
}