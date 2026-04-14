<?php

namespace App\Entity\Interfacable;

use DateTimeInterface;

interface TimeTraceableInterface
{
    public function initTime();

    public function getCreatedAt(): ?DateTimeInterface;

    public function setCreatedAt(DateTimeInterface $createdAt);

    public function getUpdatedAt(): ?DateTimeInterface;

    public function setUpdatedAt(DateTimeInterface $updatedAt);
}