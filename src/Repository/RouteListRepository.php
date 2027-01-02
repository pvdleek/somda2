<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\RouteList;
use App\Entity\TrainTableFirstLast;
use App\Entity\TrainTableYear;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\NoResultException;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<RouteList>
 */
class RouteListRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RouteList::class);
    }

    public function findForRouteNumber(TrainTableYear $train_table_year, int $route_number): ?RouteList
    {
        $query_builder = $this->getEntityManager()
            ->createQueryBuilder()
            ->select('r')
            ->from(RouteList::class, 'r')
            ->andWhere('r.train_table_year = :train_table_year')
            ->setParameter('train_table_year', $train_table_year->id, Types::INTEGER)
            ->andWhere(':route_number BETWEEN r.first_number AND r.last_number')
            ->setParameter('route_number', $route_number)
            ->setMaxResults(1);
        try {
            return $query_builder->getQuery()->getSingleResult();
        } catch (NonUniqueResultException | NoResultException) {
            return null;
        }
    }

    /**
     * @return RouteList[]
     */
    public function findForOverview(TrainTableYear $train_table_year): array
    {
        $query_builder = $this->getEntityManager()
            ->createQueryBuilder()
            ->select('r')
            ->from(RouteList::class, 'r')
            ->andWhere('r.train_table_year = :train_table_year')
            ->setParameter('train_table_year', $train_table_year->id, Types::INTEGER)
            ->join('r.routes', 'routes')
            ->addOrderBy('r.first_number', 'ASC');
        return $query_builder->getQuery()->getResult();
    }

    /**
     * Returns the most used section (first and last location) for every route-list in the given train-table-year
     * @return array<int, string> Indexed by the route-list id
     */
    public function findMostUsedSections(TrainTableYear $train_table_year): array
    {
        $query_builder = $this->getEntityManager()
            ->createQueryBuilder()
            ->select('r.id AS route_list_id')
            ->addSelect('fl.name AS first_location')
            ->addSelect('ll.name AS last_location')
            ->addSelect('COUNT(f.day_number) AS number_of_occurrences')
            ->from(RouteList::class, 'r')
            ->join('r.routes', 'rt')
            ->join(
                TrainTableFirstLast::class,
                'f',
                'WITH',
                'f.route = rt AND f.train_table_year = r.train_table_year'
            )
            ->join('f.first_location', 'fl')
            ->join('f.last_location', 'll')
            ->andWhere('r.train_table_year = :train_table_year')
            ->setParameter('train_table_year', $train_table_year->id, Types::INTEGER)
            ->addGroupBy('r.id')
            ->addGroupBy('fl.name')
            ->addGroupBy('ll.name');

        // Count both directions of a section together, display the direction that is used the most
        /** @var array<int, array<string, array{total: int, direction_count: int, display: string}>> $sections */
        $sections = [];
        foreach ($query_builder->getQuery()->getArrayResult() as $result) {
            $locations = [(string) $result['first_location'], (string) $result['last_location']];
            sort($locations);
            $key = implode('|', $locations);
            $route_list_id = (int) $result['route_list_id'];
            $occurrences = (int) $result['number_of_occurrences'];
            $display = $result['first_location'].'-'.$result['last_location'];

            if (!isset($sections[$route_list_id][$key])) {
                $sections[$route_list_id][$key] = ['total' => 0, 'direction_count' => 0, 'display' => $display];
            }
            $sections[$route_list_id][$key]['total'] += $occurrences;
            if ($occurrences > $sections[$route_list_id][$key]['direction_count']) {
                $sections[$route_list_id][$key]['direction_count'] = $occurrences;
                $sections[$route_list_id][$key]['display'] = $display;
            }
        }

        $most_used_sections = [];
        foreach ($sections as $route_list_id => $route_list_sections) {
            $most_used = null;
            foreach ($route_list_sections as $section) {
                if (null === $most_used || $section['total'] > $most_used['total']) {
                    $most_used = $section;
                }
            }
            if (null !== $most_used) {
                $most_used_sections[$route_list_id] = $most_used['display'];
            }
        }
        return $most_used_sections;
    }
}
