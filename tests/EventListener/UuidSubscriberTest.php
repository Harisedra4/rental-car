<?php

namespace App\Tests\EventListener;

use App\Entity\PaymentLink;
use App\Entity\UuidableInterface;
use App\EventListener\UuidSubscriber;
use Doctrine\ORM\Event\LifecycleEventArgs;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

/**
 * Test pour l'Event Subscriber UuidSubscriber
 */
class UuidSubscriberTest extends TestCase
{
    private UuidSubscriber $subscriber;

    protected function setUp(): void
    {
        $this->subscriber = new UuidSubscriber();
    }

    public function testGetSubscribedEvents(): void
    {
        $events = $this->subscriber->getSubscribedEvents();
        
        $this->assertContains('prePersist', $events);
    }

    public function testPrePersistWithUuidableInterface(): void
    {
        // Créer une entité PaymentLink (qui implémente UuidableInterface)
        $entity = new PaymentLink();
        $entity->setBookingRef('TEST-REF');
        $entity->setIsActive(true);
        
        // Vérifier que l'UUID est null au début
        $this->assertNull($entity->getUuid());

        // Créer un mock de LifecycleEventArgs
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $args = new LifecycleEventArgs($entity, $entityManager);

        // Appeler prePersist
        $this->subscriber->prePersist($args);

        // Vérifier qu'un UUID a été généré
        $this->assertNotNull($entity->getUuid());
        $this->assertIsString($entity->getUuid());
        
        // Vérifier que c'est un UUID valide
        $this->assertTrue(Uuid::isValid($entity->getUuid()));
    }

    public function testPrePersistWithExistingUuid(): void
    {
        // Créer une entité avec un UUID existant
        $existingUuid = Uuid::uuid4()->toString();
        $entity = new PaymentLink();
        $entity->setUuid($existingUuid);
        $entity->setBookingRef('TEST-REF');
        $entity->setIsActive(true);

        // Créer un mock de LifecycleEventArgs
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $args = new LifecycleEventArgs($entity, $entityManager);

        // Appeler prePersist
        $this->subscriber->prePersist($args);

        // Vérifier que l'UUID existant n'a pas été modifié
        $this->assertEquals($existingUuid, $entity->getUuid());
    }

    public function testPrePersistWithNonUuidableEntity(): void
    {
        // Créer une entité qui n'implémente pas UuidableInterface
        $entity = new \stdClass();

        // Créer un mock de LifecycleEventArgs
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $args = new LifecycleEventArgs($entity, $entityManager);

        // Appeler prePersist - ne doit pas lever d'exception
        $this->subscriber->prePersist($args);

        // Si on arrive ici, c'est que l'exception n'a pas été levée
        $this->assertTrue(true);
    }
}
