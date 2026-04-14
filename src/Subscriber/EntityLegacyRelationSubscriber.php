<?php

namespace App\Subscriber;

use App\Entity\Interfacable\HasLegacyRelationInterface;
use Doctrine\Bundle\DoctrineBundle\EventSubscriber\EventSubscriberInterface;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Doctrine\Persistence\ManagerRegistry;

class EntityLegacyRelationSubscriber implements EventSubscriberInterface
{
    /**
     * @var EntityManagerInterface
     */
    private $em;

    public function __construct(ManagerRegistry $registry)
    {
        $this->em = $registry->getManager('wp'); // Récupère l'Entity Manager "wp"
    }


    public function getSubscribedEvents(): array
    {
        return [
            Events::postLoad,
        ];
    }

    public function postLoad(LifecycleEventArgs $args): void
    {
        $entity = $args->getObject();

        if ($entity instanceof HasLegacyRelationInterface) {
            foreach ($entity->getFields() as $field) {
                $repository = $this->em->getRepository($field->getEntityClass());

                $getter = 'get' . ucfirst($field->getLegacyField());
                if (!method_exists($entity, $getter)) {
                    continue; // Ignore ce champ si le getter n'existe pas
                }

                $legacyFieldValue = call_user_func([$entity, $getter]);

                if ($field->isMultiple()) {
                    $legacyFieldValue = explode(',', $legacyFieldValue);
                    $relatedEntity = $repository->findBy([$field->getEntityClassIdentifier() => $legacyFieldValue]);
                    $relatedEntity = count($relatedEntity) > 0 ? $relatedEntity : null;
                } else {
                    $relatedEntity = $repository->findOneBy([$field->getEntityClassIdentifier() => $legacyFieldValue]);
                }

                if ($relatedEntity) {
                    $setter = 'set' . ucfirst($field->getDestinationField());

                    if (!method_exists($entity, $setter)) {
                        continue; // Ignore ce champ si le setter n'existe pas
                    }

                    call_user_func([$entity, $setter], $relatedEntity);
                }
            }
        }
    }


}