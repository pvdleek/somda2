<?php

declare(strict_types=1);

namespace App\Command;

use App\Generics\DateGenerics;
use Doctrine\DBAL\Connection;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:update-statistics',
    description: 'Update statistics',
    hidden: false,
)]

final class UpdateStatisticsCommand extends Command
{
    private const string DATE_PERIOD_WEEK_AGO = 'weekAgo';
    private const string DATE_PERIOD_YESTERDAY = 'yesterday';
    private const string DATE_PERIOD_TODAY = 'today';

    public function __construct(
        private readonly Connection $connection,
    ) {
        parent::__construct();
    }

    /**
     * @throws \Exception
     */
    #[\Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $today = new \DateTime();
        $yesterday = new \DateTime('-1 day');
        $week_ago = new \DateTime('-7 days');

        // Re-create the statistics for the last 24 hours
        $query = 'REPLACE INTO `statistic` (`datum`, `pageviews`, `pageviews_home`, `pageviews_func`)
		    SELECT DATE(`datumtijd`), COUNT(*), COUNT(IF(`route` = \'home\', 1, NULL)),
		        COUNT(IF(`route` <> \'home\', 1, NULL))
			FROM `log`
			WHERE DATE(`datumtijd`) >= :'.self::DATE_PERIOD_YESTERDAY.'
			GROUP BY DATE(`datumtijd`)';
        $statement = $this->connection->prepare($query);
        $statement->bindValue(self::DATE_PERIOD_YESTERDAY, $yesterday->format(DateGenerics::DATE_FORMAT_DATABASE));
        $statement->executeStatement();

        // Update for the unique visitors
        $query = 'UPDATE `statistic` `s` SET `s`.`uniek` =
		    (SELECT COUNT(DISTINCT(`l`.`ip`)) FROM `log` `l` WHERE DATE(`l`.`datumtijd`) = :'.self::DATE_PERIOD_TODAY.')
			WHERE `s`.`datum` = :'.self::DATE_PERIOD_TODAY;
        $statement = $this->connection->prepare($query);
        $statement->bindValue(self::DATE_PERIOD_TODAY, $today->format(DateGenerics::DATE_FORMAT_DATABASE));
        $statement->executeStatement();
        $query = 'UPDATE `statistic` `s` SET `s`.`uniek` =
		    (SELECT COUNT(DISTINCT(`l`.`ip`)) FROM `log` `l` WHERE DATE(`l`.`datumtijd`) = :'.self::DATE_PERIOD_YESTERDAY.')
			WHERE `s`.`datum` = :'.self::DATE_PERIOD_YESTERDAY;
        $statement = $this->connection->prepare($query);
        $statement->bindValue(self::DATE_PERIOD_YESTERDAY, $yesterday->format(DateGenerics::DATE_FORMAT_DATABASE));
        $statement->executeStatement();

        // Update for the spots and forum-posts
        $query = 'UPDATE `statistic` `s` SET `spots` =
            (SELECT COUNT(*) FROM `spot` `sp` WHERE `sp`.`datum` = `s`.`datum` AND `sp`.`datum` > :'.self::DATE_PERIOD_WEEK_AGO.')
            WHERE `s`.`datum` > :'.self::DATE_PERIOD_WEEK_AGO;
        $statement = $this->connection->prepare($query);
        $statement->bindValue(self::DATE_PERIOD_WEEK_AGO, $week_ago->format(DateGenerics::DATE_FORMAT_DATABASE));
        $statement->executeStatement();
        $query = 'UPDATE `statistic` `s` SET `posts` =
            (SELECT COUNT(*) FROM `forum_post` `f`
            WHERE DATE(`f`.`timestamp`) = `s`.`datum` AND `f`.`timestamp` > :'.self::DATE_PERIOD_WEEK_AGO.')
            WHERE `s`.`datum` > :'.self::DATE_PERIOD_WEEK_AGO;
        $statement = $this->connection->prepare($query);
        $statement->bindValue(self::DATE_PERIOD_WEEK_AGO, $week_ago->format(DateGenerics::DATE_FORMAT_DATABASE));
        $statement->executeStatement();

        // Update for the block-visits
        $query = 'REPLACE INTO `statistic_block` (`blokid`, `date`, `pageviews`)
		    SELECT `b`.`blokid`, :'.self::DATE_PERIOD_TODAY.', COUNT(*) FROM `log` `l`
		    JOIN `block` `b` ON `b`.`route` = `l`.`route` 
		    WHERE DATE(`l`.`datumtijd`) = :'.self::DATE_PERIOD_TODAY.' GROUP BY `b`.`blokid`';
        $statement = $this->connection->prepare($query);
        $statement->bindValue(self::DATE_PERIOD_TODAY, $today->format(DateGenerics::DATE_FORMAT_DATABASE));
        $statement->executeStatement();
        $query = 'REPLACE INTO `statistic_block` (`blokid`, `date`, `pageviews`)
		    SELECT `b`.`blokid`, :'.self::DATE_PERIOD_YESTERDAY.', COUNT(*) FROM `log` `l`
		    JOIN `block` `b` ON `b`.`route` = `l`.`route` 
		    WHERE DATE(`l`.`datumtijd`) = :'.self::DATE_PERIOD_YESTERDAY.' GROUP BY `b`.`blokid`';
        $statement = $this->connection->prepare($query);
        $statement->bindValue(self::DATE_PERIOD_YESTERDAY, $yesterday->format(DateGenerics::DATE_FORMAT_DATABASE));
        $statement->executeStatement();

        $query = 'DELETE FROM `log` WHERE `datumtijd` <= :'.self::DATE_PERIOD_WEEK_AGO.'';
        $statement = $this->connection->prepare($query);
        $statement->bindValue(self::DATE_PERIOD_WEEK_AGO, $week_ago->format(DateGenerics::DATE_FORMAT_DATABASE));
        $statement->executeStatement();

        return 0;
    }
}
