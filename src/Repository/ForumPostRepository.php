<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\ForumDiscussion;
use App\Entity\ForumPost;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Exception as DBALException;
use Doctrine\DBAL\Driver\Exception as DBALDriverException;
use Doctrine\DBAL\Types\Types;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ForumPost>
 */
final class ForumPostRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ForumPost::class);
    }

    /**
     * Fetch a paginated page of posts with author, text and editor eagerly loaded,
     * avoiding N+1 queries when rendering discussion pages.
     *
     * @return ForumPost[]
     */
    public function findByDiscussionWithRelations(
        ForumDiscussion $discussion,
        string $order_direction,
        int $limit,
        int $offset
    ): array {
        return $this->createQueryBuilder('p')
            ->addSelect('author', 'postText', 'editor')
            ->join('p.author', 'author')
            ->join('p.text', 'postText')
            ->leftJoin('p.editor', 'editor')
            ->where('p.discussion = :discussion')
            ->setParameter('discussion', $discussion->id, Types::INTEGER)
            ->addOrderBy('p.timestamp', $order_direction)
            ->setMaxResults($limit)
            ->setFirstResult($offset)
            ->getQuery()
            ->getResult();
    }

    /**
     * @param User $user
     * @return array<int, array<string, mixed>>
     */
    public function findByFavorites(User $user): array
    {
        $max_query = '
            SELECT p.discussionid AS disc_id, MAX(p.timestamp) AS max_date_time
            FROM forum_post p
            INNER JOIN forum_post_favorite f ON f.postid = p.postid AND f.uid = :user_id
            GROUP BY disc_id';
        $query = '
            SELECT `p`.`postid` AS `id`, `t`.`text` AS `text`,
                `d`.`discussionid` AS `disc_id`, `d`.`title` AS `title`,
                `a`.`uid` AS `author_id`, `a`.`username` AS `author_username`,
                `p_max`.`timestamp` AS `max_post_timestamp`
            FROM forum_post p
            JOIN forum_post_text t ON t.postid = p.postid
            JOIN forum_discussion d ON d.discussionid = p.discussionid
            JOIN `user` a ON a.uid = p.authorid
            JOIN forum_post p_max ON p_max.discussionid = d.discussionid
            INNER JOIN forum_post_favorite f ON f.postid = p.postid AND f.uid = :user_id
            INNER JOIN ('.$max_query.') m ON m.disc_id = d.discussionid
            WHERE p_max.timestamp = m.max_date_time
            GROUP BY `id`, `disc_id`, `title`, `author_id`, `author_username`, `locked`, `max_post_timestamp`
            ORDER BY m.max_date_time DESC';
        $connection = $this->getEntityManager()->getConnection();
        try {
            $statement = $connection->prepare($query);
            $statement->bindValue('user_id', $user->id);
            return $statement->executeQuery()->fetchAllAssociative();
        } catch (DBALException | DBALDriverException) {
            return [];
        }
    }
}
