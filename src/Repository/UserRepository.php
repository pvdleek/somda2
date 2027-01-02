<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\NoResultException;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<User>
 */
final class UserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    /**
     * @return array<array{username: string, name: string|null}>
     */
    public function findActiveForStaticData(): array
    {
        $query_builder = $this->getEntityManager()
            ->createQueryBuilder()
            ->select('u.username')
            ->addSelect('u.name')
            ->from(User::class, 'u')
            ->andWhere('u.active = TRUE');
        return $query_builder->getQuery()->getResult();
    }

    public function countActive(): int
    {
        $query_builder = $this->getEntityManager()
            ->createQueryBuilder()
            ->select('COUNT(u.id)')
            ->from(User::class, 'u')
            ->andWhere('u.active = TRUE');
        try {
            return (int) $query_builder->getQuery()->getSingleScalarResult();
        } catch (NonUniqueResultException | NoResultException) {
            return 0;
        }
    }

    /**
     * @throws \Exception
     */
    public function countBirthdays(): int
    {
        $today = new \DateTimeImmutable();
        $query_builder = $this->getEntityManager()
            ->createQueryBuilder()
            ->select('COUNT(u.id)')
            ->from(User::class, 'u')
            ->andWhere('u.active = TRUE')
            ->join('u.info', 'i')
            ->andWhere('MONTH(i.birth_date) = :month')
            ->setParameter('month', (int) $today->format('n'), Types::INTEGER)
            ->andWhere('DAY(i.birth_date) = :day')
            ->setParameter('day', (int) $today->format('j'), Types::INTEGER);
        try {
            return (int) $query_builder->getQuery()->getSingleScalarResult();
        } catch (NonUniqueResultException | NoResultException) {
            return 0;
        }
    }

    /**
     * @return User[]
     */
    public function findBanned(): array
    {
        $query_builder = $this->getEntityManager()
            ->createQueryBuilder()
            ->select('u')
            ->from(User::class, 'u')
            ->andWhere('u.ban_expire_timestamp IS NOT NULL');
        return $query_builder->getQuery()->getResult();
    }

    /**
     * @return User[]
     */
    public function findNonActivated(): array
    {
        $query_builder = $this->getEntityManager()
            ->createQueryBuilder()
            ->select('u')
            ->from(User::class, 'u')
            ->andWhere('u.active = FALSE')
            ->andWhere('u.activation_key IS NOT NULL')
            ->andWhere('u.register_timestamp >= :minimumDate')
            ->andWhere('u.register_timestamp < :maximumDate')
            ->setParameter('minimumDate', new \DateTimeImmutable('2016-01-01'), Types::DATETIME_IMMUTABLE)
            ->setParameter('maximumDate', new \DateTimeImmutable('-5 days'), Types::DATETIME_IMMUTABLE);
        return $query_builder->getQuery()->getResult();
    }
}
