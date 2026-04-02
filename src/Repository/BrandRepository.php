<?php

declare(strict_types=1);

namespace App\Repository;

use Sylius\Bundle\ResourceBundle\Doctrine\ORM\EntityRepository;
use Sylius\Resource\Doctrine\Persistence\RepositoryInterface;

final class BrandRepository extends EntityRepository implements RepositoryInterface
{
    public function findEnabled(): array
    {
        return $this->createQueryBuilder('o')
            ->andWhere('o.enabled = true')
            ->getQuery()
            ->getResult()
        ;
    }
}
