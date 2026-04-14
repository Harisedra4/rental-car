<?php

namespace App\Entity;

/**
 * Interface UuidableInterface
 * 
 * Cette interface indique qu'une entité doit recevoir automatiquement un UUID
 * lors de sa création via l'Event Subscriber UuidSubscriber.
 */
interface UuidableInterface
{
    /**
     * Retourne l'UUID de l'entité
     * 
     * @return string|null
     */
    public function getUuid(): ?string;

    /**
     * Définit l'UUID de l'entité
     * 
     * @param string $uuid
     * @return self
     */
    public function setUuid(?string $uuid);
}
