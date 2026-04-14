<?php

namespace App\EventListener;

use App\Entity\UuidableInterface;
use Doctrine\Common\EventSubscriber;
use Doctrine\ORM\Event\LifecycleEventArgs;
use Doctrine\ORM\Event\PrePersistEventArgs;
use Doctrine\ORM\Events;
use Ramsey\Uuid\Uuid;

/**
 * Event Subscriber pour la génération automatique d'UUID
 * 
 * Ce subscriber écoute l'événement prePersist de Doctrine et génère
 * automatiquement un UUID v4 pour toutes les entités qui implémentent
 * UuidableInterface et qui n'ont pas encore d'UUID.
 */
class UuidSubscriber implements EventSubscriber
{
    public function getSubscribedEvents(): array
    {
        return [
            Events::prePersist,
        ];
    }

    public function prePersist(PrePersistEventArgs $args): void
    {
        $entity = $args->getObject();

        // Vérifier si l'entité implémente UuidableInterface
        if (!$entity instanceof UuidableInterface) {
            return;
        }

        // Générer un UUID seulement si l'entité n'en a pas déjà un
        if (null === $entity->getUuid() || '' === trim($entity->getUuid())) {
            $uuid = Uuid::uuid4()->toString();
            $entity->setUuid($uuid);
        }
    }
}
