<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\SpecialRoute;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<SpecialRoute>
 */
final class SpecialRouteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SpecialRoute::class);
    }

    /**
     * @return SpecialRoute[]
     * @throws \Exception
     */
    public function findForDashboard(): array
    {
        $today = new \DateTime();
        $today->setTime(0, 0);
        $query_builder = $this->getEntityManager()
            ->createQueryBuilder()
            ->select('s')
            ->from(SpecialRoute::class, 's')
            ->andWhere('s.public = TRUE')
            ->andWhere('(s.start_date >= :today AND s.end_date IS NULL) OR s.end_date >= :today')
            ->setParameter('today', \DateTimeImmutable::createFromMutable($today), Types::DATETIME_IMMUTABLE)
            ->addOrderBy('s.start_date', 'ASC');
        return $query_builder->getQuery()->getResult();
    }
}
