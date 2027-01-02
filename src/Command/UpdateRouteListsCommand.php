<?php

declare(strict_types=1);

namespace App\Command;

use Doctrine\DBAL\Connection;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:update-route-lists',
    description: 'Update route-lists',
    hidden: false,
)]

final class UpdateRouteListsCommand extends Command
{
    public function __construct(
        private readonly Connection $connection,
    ) {
        parent::__construct();
    }

    #[\Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $query = 'DELETE FROM `route_list_route`';
        $statement = $this->connection->prepare($query);
        $statement->executeStatement();

        $query = 'INSERT INTO `route_list_route` (`treinnummerlijst_id`, `treinid`)
            SELECT `l`.`id`, `tr`.`treinid`
                FROM `route_list` `l`
                JOIN `route` `tr` ON IFNULL(CAST(REGEXP_REPLACE(`tr`.`treinnr`, \'[^0-9]+\', \'\') AS DOUBLE), NULL) BETWEEN `l`.`nr_start` AND `l`.`nr_eind`
                JOIN `train_table_first_last` `t` ON `t`.`treinid` = `tr`.`treinid` AND `t`.`tdr_nr` = `l`.`tdr_nr`
                GROUP BY `tr`.`treinid`, `l`.`id`';
        $statement = $this->connection->prepare($query);
        $statement->executeStatement();

        // Remove all routes that no longer exist
        $query = 'DELETE FROM `route_list_route`
            WHERE `treinnummerlijst_id` NOT IN (SELECT `id` FROM `route_list`)';
        $statement = $this->connection->prepare($query);
        $statement->executeStatement();

        return 0;
    }
}
