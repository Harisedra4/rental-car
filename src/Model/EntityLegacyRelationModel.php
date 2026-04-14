<?php

namespace App\Model;

class EntityLegacyRelationModel
{
    private $destinationField;
    private $legacyField;

    private $entityClass;

    private $entityClassIdentifier;
    private $isMultiple = false;

    private $separator = ',';

    public function __construct(string $destinationField, string $legacyField, string $entityClass, string $entityClassIdentifier, ?bool $isMultiple = false, ?string $separator = null)
    {
        $this->destinationField = $destinationField;
        $this->legacyField = $legacyField;
        $this->entityClass = $entityClass;
        $this->entityClassIdentifier = $entityClassIdentifier;
        $this->isMultiple = $isMultiple ?? $this->isMultiple;
        $this->separator = $separator ?? $this->separator;
    }

    public function getDestinationField(): string
    {
        return $this->destinationField;
    }

    public function setDestinationField(string $destinationField): EntityLegacyRelationModel
    {
        $this->destinationField = $destinationField;
        return $this;
    }

    public function getLegacyField(): string
    {
        return $this->legacyField;
    }

    public function setLegacyField(string $legacyField): EntityLegacyRelationModel
    {
        $this->legacyField = $legacyField;
        return $this;
    }

    public function getEntityClass(): string
    {
        return $this->entityClass;
    }

    public function setEntityClass(string $entityClass): EntityLegacyRelationModel
    {
        $this->entityClass = $entityClass;
        return $this;
    }

    public function getEntityClassIdentifier(): string
    {
        return $this->entityClassIdentifier;
    }

    public function setEntityClassIdentifier(string $entityClassIdentifier): EntityLegacyRelationModel
    {
        $this->entityClassIdentifier = $entityClassIdentifier;
        return $this;
    }

    public function isMultiple(): bool
    {
        return $this->isMultiple;
    }

    public function setIsMultiple(bool $isMultiple): EntityLegacyRelationModel
    {
        $this->isMultiple = $isMultiple;
        return $this;
    }

    public function getSeparator(): string
    {
        return $this->separator;
    }

    public function setSeparator(string $separator): EntityLegacyRelationModel
    {
        $this->separator = $separator;
        return $this;
    }


}