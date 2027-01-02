<?php

namespace App\Helpers;

use App\Entity\Location;
use App\Entity\Route;
use App\Entity\RouteList;
use App\Entity\RouteOperationDays;
use App\Entity\TrainTable;
use App\Entity\TrainTableFirstLast;
use App\Entity\TrainTableYear;
use App\Repository\LocationRepository;
use App\Repository\RouteListRepository;
use App\Repository\RouteOperationDaysRepository;
use App\Repository\TrainTableRepository;
use App\Traits\DateTrait;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Contracts\Service\ResetInterface;

final class RouteManagementHelper implements ResetInterface
{
    use DateTrait;

    private const string ROUTE_KEY_ROUTE_OPERATION_DAYS = 'routeOperationDays';
    private const string ROUTE_KEY_LINES = 'lines';
    private const string ROUTE_LINE_KEY_LOCATION = 'location';
    private const string ROUTE_LINE_KEY_ACTION = 'action';
    private const string ROUTE_LINE_KEY_TIME = 'time';

    /**
     * All train-table fields are submitted as one JSON-encoded field, because a large train-table can contain
     * more than 1000 separate fields (7 days * stops * 3 fields), which would exceed PHP's max_input_vars
     */
    public const string SUBMITTED_FIELD_DATA = 'train_table_data';

    private ?RouteList $route_list = null;

    private ?Route $route = null;

    /** @var TrainTable[]|null */
    private ?array $train_table_lines = null;

    public function __construct(
        private readonly ManagerRegistry $doctrine,
        private readonly LocationRepository $location_repository,
        private readonly RouteListRepository $route_list_repository,
        private readonly TrainTableRepository $train_table_repository,
        private readonly RouteOperationDaysRepository $route_operation_days_repository,
    ) {
    }

    /**
     * Services outlive a request in the RoadRunner workers, so the state has to be cleared between requests
     */
    #[\Override]
    public function reset(): void
    {
        $this->route_list = null;
        $this->route = null;
        $this->train_table_lines = null;
    }

    public function getRouteList(): RouteList
    {
        if (null === $this->route_list) {
            throw new \LogicException('Execute the setRouteListFromId() method first');
        }

        return $this->route_list;
    }

    private function getTrainTableYear(): TrainTableYear
    {
        $train_table_year = $this->getRouteList()->train_table_year;
        if (null === $train_table_year) {
            throw new \LogicException('The routeList does not have a train_table_year');
        }

        return $train_table_year;
    }

    public function getRoute(): ?Route
    {
        return $this->route;
    }

    /**
     * @return TrainTable[]
     */
    public function getTrainTableLines(): array
    {
        return $this->train_table_lines ?? [];
    }

    public function setRouteListFromId(int $route_list_id): void
    {
        $route_list = $this->route_list_repository->find($route_list_id);
        if (null === $route_list) {
            throw new AccessDeniedException('This routeList does not exist');
        }
        $this->route_list = $route_list;
    }

    public function setRouteFromId(int $route_id): void
    {
        $route = null;
        if ($route_id > 0) {
            /** @var Route|null $route */
            if (null === ($route = $this->doctrine->getRepository(Route::class)->find($route_id))) {
                throw new AccessDeniedException('This route does not exist');
            }
        }
        $this->route = $route;
    }

    public function setTrainTableLines(?int $route_number = null): bool
    {
        if (null !== $route_number) {
            // Check if the new route-number is in the correct range of the routeList
            $current_route_list = $this->getRouteList();
            if ($route_number < $current_route_list->first_number || $route_number > $current_route_list->last_number) {
                $route_list = $this->route_list_repository->findForRouteNumber($this->getTrainTableYear(), $route_number);
                if (null === $route_list) {
                    return false;
                }
                // We set this after the negative return, so te original routeList can still be retrieved from
                // the getter to redirect to the correct screen
                $this->route_list = $route_list;
            }

            $this->train_table_lines = $this->train_table_repository->findBy(
                ['train_table_year' => $this->getTrainTableYear(), 'route' => $this->route],
                ['order' => 'ASC']
            );

            $this->route = $this->getNewRouteFromNumber($route_number);

            $this->linkRouteToRouteList($this->route);
        }

        if (null === $this->train_table_lines) {
            $this->train_table_lines = $this->train_table_repository->findBy(
                ['train_table_year' => $this->getTrainTableYear(), 'route' => $this->route],
                ['order' => 'ASC']
            );
        }

        return true;
    }

    private function linkRouteToRouteList(Route $route): void
    {
        $route_list = $this->getRouteList();
        if (!\in_array($route_list, $route->getRouteLists(), true)) {
            $route->addRouteList($route_list);
            $route_list->addRoute($route);
        }
        $this->doctrine->getManager()->persist($route);
    }

    private function getNewRouteFromNumber(int $route_number): Route
    {
        $new_route = $this->doctrine->getRepository(Route::class)->findOneBy(['number' => $route_number]);
        if (null === $new_route) {
            if (null === $this->route) {
                $new_route = new Route();
            } else {
                $new_route = clone($this->route);
            }
            $new_route->number = (string) $route_number;
        }
        return $new_route;
    }

    /**
     * @param array<string, mixed> $submitted_fields
     */
    public function handlePost(int $route_id, array $submitted_fields): bool
    {
        $route = $this->route;
        if (null === $route) {
            throw new BadRequestHttpException('The train-table cannot be saved without a route');
        }
        $train_table_year = $this->getTrainTableYear();
        $route_day_array = $this->getRouteDayArray($this->getTrainTableFields($submitted_fields));

        if ($route_id === 0) {
            $this->linkRouteToRouteList($route);
        }

        $this->removeExistingTrainTablesFromRoute($train_table_year, $route);
        $route_day_array = $this->getUniqueRouteDayArray($route_day_array);

        return $this->saveRouteDay($route_day_array, $train_table_year, $route);
    }

    /**
     * @param array<string, mixed> $submitted_fields
     * @return array<string, mixed>
     */
    private function getTrainTableFields(array $submitted_fields): array
    {
        if (!isset($submitted_fields[self::SUBMITTED_FIELD_DATA]) || !\is_string($submitted_fields[self::SUBMITTED_FIELD_DATA])) {
            // Fallback for a submit of the individual fields
            return $submitted_fields;
        }

        try {
            $fields = \json_decode($submitted_fields[self::SUBMITTED_FIELD_DATA], true, 512, \JSON_THROW_ON_ERROR);
        } catch (\JsonException $exception) {
            throw new BadRequestHttpException('The submitted train-table data is invalid', $exception);
        }
        if (!\is_array($fields)) {
            throw new BadRequestHttpException('The submitted train-table data is invalid');
        }

        return $fields;
    }

    /**
     * @param array<string, mixed> $submitted_fields
     * @return array<int, array<int, array<string, string>>>
     */
    private function getRouteDayArray(array $submitted_fields): array
    {
        $route_day_array = [];
        foreach ($submitted_fields as $key => $value) {
            if (!\is_string($value)
                || !\preg_match('/^(location|action|time)_([1-7])_(\d+)$/', (string) $key, $key_part)
            ) {
                continue;
            }
            $route_day_array[(int) $key_part[2]][(int) $key_part[3]][$key_part[1]] = $value;
        }

        // Only keep the complete lines, so an incomplete submit cannot result in an invalid train-table
        foreach ($route_day_array as $day_number => $lines) {
            foreach ($lines as $line_number => $line) {
                if (!isset($line[self::ROUTE_LINE_KEY_LOCATION], $line[self::ROUTE_LINE_KEY_ACTION], $line[self::ROUTE_LINE_KEY_TIME])
                    || !\in_array($line[self::ROUTE_LINE_KEY_ACTION], TrainTable::ACTION_VALUES, true)
                ) {
                    unset($route_day_array[$day_number][$line_number]);
                }
            }
            if (\count($route_day_array[$day_number]) === 0) {
                unset($route_day_array[$day_number]);
            }
        }

        return $route_day_array;
    }

    /**
     * @param array<int, array<int, array<string, mixed>>> $route_day_array
     * @return array<int, array{routeOperationDays: ?RouteOperationDays, lines: array<int, array<string, mixed>>}>
     */
    private function getUniqueRouteDayArray(array $route_day_array): array
    {
        $result_array = [];
        for ($day_number = 1; $day_number <= 7; ++$day_number) {
            if (isset($route_day_array[$day_number])) {
                $days = $this->getEmptyDaysArray();
                $days[$this->getDayName($day_number - 1)] = true;
                for ($check_day_number = $day_number + 1; $check_day_number <= 7; ++$check_day_number) {
                    if (isset($route_day_array[$check_day_number])
                        && $route_day_array[$day_number] === $route_day_array[$check_day_number]
                    ) {
                        $days[$this->getDayName($check_day_number - 1)] = true;
                        unset($route_day_array[$check_day_number]);
                    }
                }

                $route_operation_days = $this->route_operation_days_repository->findByDaysArray($days);
                $result_array[] = [
                    self::ROUTE_KEY_ROUTE_OPERATION_DAYS => $route_operation_days,
                    self::ROUTE_KEY_LINES => $route_day_array[$day_number]
                ];
            }
        }

        return $result_array;
    }

    /**
     * @return array<string, bool>
     */
    private function getEmptyDaysArray(): array
    {
        $result = [];
        for ($day_number = 1; $day_number <= 7; ++$day_number) {
            $result[$this->getDayName($day_number - 1)] = false;
        }
        return $result;
    }

    private function removeExistingTrainTablesFromRoute(TrainTableYear $train_table_year, Route $route): void
    {
        foreach ($route->getTrainTables() as $train_table) {
            if ($train_table_year === $train_table->train_table_year) {
                $this->doctrine->getManager()->remove($train_table);
            }
        }
        foreach ($route->getTrainTableFirstLasts() as $train_table_first_last) {
            if ($train_table_year === $train_table_first_last->train_table_year) {
                $this->doctrine->getManager()->remove($train_table_first_last);
            }
        }

        $this->doctrine->getManager()->flush();
    }

    /**
     * @param array<int, array{routeOperationDays: ?RouteOperationDays, lines: array<int, array<string, mixed>>}> $route_day_array
     */
    private function saveRouteDay(array $route_day_array, TrainTableYear $train_table_year, Route $route): bool
    {
        $ok_flag = true;

        foreach ($route_day_array as $route_day) {
            $route_operation_days = $route_day[self::ROUTE_KEY_ROUTE_OPERATION_DAYS];
            $first_line = \reset($route_day[self::ROUTE_KEY_LINES]);
            $last_line = \end($route_day[self::ROUTE_KEY_LINES]);
            if (null === $route_operation_days || false === $first_line || false === $last_line) {
                throw new \LogicException('The route-operation-days or the train-table lines are missing');
            }

            $order = 1;
            foreach ($route_day[self::ROUTE_KEY_LINES] as $route_day_line) {
                $train_table = new TrainTable();
                $train_table->order = $order;
                $train_table->action = $route_day_line[self::ROUTE_LINE_KEY_ACTION];
                $train_table->time = $this->timeDisplayToDatabase($route_day_line[self::ROUTE_LINE_KEY_TIME]);
                $train_table->train_table_year = $train_table_year;
                $train_table->route = $route;
                $train_table->route_operation_days = $route_operation_days;
                $train_table->location = $this->findLocation($route_day_line[self::ROUTE_LINE_KEY_LOCATION], $ok_flag);

                $this->doctrine->getManager()->persist($train_table);
                ++$order;
            }

            for ($day_number = 1; $day_number <= 7; ++$day_number) {
                if ($route_operation_days->isRunningOnDay($day_number - 1)) {
                    $train_table_first_last = new TrainTableFirstLast();
                    $train_table_first_last->train_table_year = $train_table_year;
                    $train_table_first_last->route = $route;
                    $train_table_first_last->day_number = $day_number;
                    $train_table_first_last->first_location = $this->findLocation($first_line[self::ROUTE_LINE_KEY_LOCATION], $ok_flag);
                    $train_table_first_last->first_action = $first_line[self::ROUTE_LINE_KEY_ACTION];
                    $train_table_first_last->first_time = $this->timeDisplayToDatabase($first_line[self::ROUTE_LINE_KEY_TIME]);
                    $train_table_first_last->last_location = $this->findLocation($last_line[self::ROUTE_LINE_KEY_LOCATION], $ok_flag);
                    $train_table_first_last->last_action = $last_line[self::ROUTE_LINE_KEY_ACTION];
                    $train_table_first_last->last_time = $this->timeDisplayToDatabase($last_line[self::ROUTE_LINE_KEY_TIME]);

                    $this->doctrine->getManager()->persist($train_table_first_last);
                }
            }

            $this->doctrine->getManager()->flush();
        }

        return $ok_flag;
    }

    private function findLocation(string $location_name, bool &$ok_flag): Location
    {
        $location = $this->location_repository->findOneBy(['name' => $location_name]);
        if (null === $location) {
            $location = $this->location_repository->findOneBy(['name' => Location::UNKNOWN_NAME]);
            if (null === $location) {
                throw new \LogicException('The location '.Location::UNKNOWN_NAME.' does not exist');
            }
            $ok_flag = false;
        }

        return $location;
    }
}
