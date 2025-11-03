<?php

namespace App\EventListener;

use Doctrine\Persistence\Event\LifecycleEventArgs;

class UserLoginListener
{
    public function prePersist(LifecycleEventArgs $args): void
    {
        $entity = $args->getObject();

        // Si l'entité a un champ createdAt et qu'il n'est pas déjà défini
        if (method_exists($entity, 'setCreatedAt') && method_exists($entity, 'getCreatedAt')) {
            if ($entity->getCreatedAt() === null) {
                $entity->setCreatedAt(new \DateTime());
            }
        }

        // Si l'entité a un champ updatedAt
        if (method_exists($entity, 'setUpdatedAt')) {
            $entity->setUpdatedAt(new \DateTime());
        }
    }

    public function preUpdate(LifecycleEventArgs $args): void
    {
        $entity = $args->getObject();

        // Si l'entité a un champ updatedAt
        if (method_exists($entity, 'setUpdatedAt')) {
            $entity->setUpdatedAt(new \DateTime());
        }
    }
}
