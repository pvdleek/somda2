<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\ForumForum;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Exception as DBALException;
use Doctrine\DBAL\Driver\Exception as DBALDriverException;
use Doctrine\DBAL\ParameterType;
use Doctrine\Persistence\ManagerRegistry;
use ErrorException;

/**
 * @extends ServiceEntityRepository<ForumForum>
 */
class ForumForumRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ForumForum::class);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function findAllAndGetArray(?int $user_id = null): array
    {
        $query = '
            SELECT `c`.`catid` AS `categoryId`, `c`.`name` AS `categoryName`, `c`.`volgorde` AS `categoryOrder`,
                `f`.`forumid` AS `id`, `f`.`name` AS `name`, `f`.`description` AS `description`, `f`.`type` AS `type`, `f`.`volgorde` AS `order`,
                IF(`m`.`uid` = :user_id, TRUE, FALSE) AS `user_is_moderator`,
                COUNT(DISTINCT(`d`.`discussionid`)) AS `number_of_discussions`
            FROM `forum_forum` `f`
            JOIN `forum_category` `c` ON `c`.`catid` = `f`.`catid`
            LEFT JOIN `forum_discussion` `d` ON `d`.`forumid` = `f`.`forumid`
            LEFT JOIN `forum_forum_user` `m` ON `m`.`forumid` = `f`.`forumid` AND `m`.`uid` = :user_id
            GROUP BY `f`.`forumid`';

        $connection = $this->getEntityManager()->getConnection();
        try {
            $statement = $connection->prepare($query);
            $statement->bindValue('user_id', $user_id, ParameterType::INTEGER);
            return $statement->executeQuery()->fetchAllAssociative();
        } catch (DBALException | DBALDriverException) {
            return [];
        }
    }

    /**
     * Returns unread discussion counts keyed by forum ID in a single query.
     * @param int[] $forum_ids
     * @return array<int, int>
     */
    public function getUnreadDiscussionCountsByForum(array $forum_ids, User $user): array
    {
        if (empty($forum_ids)) {
            return [];
        }
        $ids_sql = \implode(',', \array_map('intval', $forum_ids));
        $max_query = "
            SELECT p.discussionid AS disc_id, MAX(p.timestamp) AS max_date_time
            FROM forum_post p
            JOIN forum_discussion d ON d.discussionid = p.discussionid
            WHERE d.forumid IN ({$ids_sql})
            GROUP BY disc_id";
        $query = "
            SELECT d.forumid, SUM(IF(IFNULL(r.postid, 0) < p_max.postid, 1, 0)) AS unread_count
            FROM forum_discussion d
            JOIN forum_post p_max ON p_max.discussionid = d.discussionid
            LEFT JOIN forum_last_read r ON r.uid = :user_id AND r.discussionid = d.discussionid
            INNER JOIN ({$max_query}) m ON m.disc_id = d.discussionid
            WHERE d.forumid IN ({$ids_sql}) AND p_max.timestamp = m.max_date_time
            GROUP BY d.forumid";
        $connection = $this->getEntityManager()->getConnection();
        try {
            $statement = $connection->prepare($query);
            $statement->bindValue('user_id', $user->id, ParameterType::INTEGER);
            $rows = $statement->executeQuery()->fetchAllAssociative();

            return \array_column($rows, 'unread_count', 'forumid');
        } catch (DBALException | DBALDriverException | ErrorException) {
            return [];
        }
    }

    public function getNumberOfUnreadDiscussionsInForum(int $forum_id, User $user): int
    {
        $max_query = '
            SELECT `p`.`discussionid` AS `disc_id`, MAX(`p`.`timestamp`) AS `max_date_time`
            FROM `forum_post` `p`
            JOIN `forum_discussion` `d` ON `d`.`discussionid` = `p`.`discussionid`
            WHERE `d`.`forumid` = :forum_id
            GROUP BY `disc_id`';
        $query = '
            SELECT SUM(IF(IFNULL(`r`.`postid`, 0) < `p_max`.`postid`, 1, 0)) AS `number_of_discussions_unread`
            FROM `forum_discussion` `d`
            JOIN `user` `a` ON `a`.`uid` = `d`.`authorid`
            JOIN `forum_post` `p_max` ON `p_max`.`discussionid` = `d`.`discussionid`
            LEFT JOIN `forum_last_read` `r` ON `r`.`uid` = :user_id AND `r`.`discussionid` = `d`.`discussionid`
            INNER JOIN ('.$max_query.') `m` ON `m`.`disc_id` = `d`.`discussionid`
            WHERE `d`.`forumid` = :forum_id AND `p_max`.`timestamp` = `m`.`max_date_time`
            GROUP BY `d`.`forumid`';
        $connection = $this->getEntityManager()->getConnection();
        try {
            $statement = $connection->prepare($query);
            $statement->bindValue('forum_id', $forum_id, ParameterType::INTEGER);
            $statement->bindValue('user_id', $user->id, ParameterType::INTEGER);
            return (int) $statement->executeQuery()->fetchOne();
        } catch (DBALException | DBALDriverException | ErrorException) {
            return 0;
        }
    }
}
