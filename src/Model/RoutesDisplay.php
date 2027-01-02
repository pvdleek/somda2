<?php

declare(strict_types=1);

namespace App\Model;

use App\Entity\Route;
use App\Entity\RouteList;
use App\Entity\TrainTableYear;

final class RoutesDisplay
{
    public ?TrainTableYear $train_table_year = null;

    /** @var RouteList[] */
    public array $route_lists = [];

    /** @var array<int, string> Most used section per route-list, indexed by the route-list id */
    public array $route_list_sections = [];

    public ?RouteList $selected_route_list = null;

    /** @var Route[] */
    public array $routes = [];
}
