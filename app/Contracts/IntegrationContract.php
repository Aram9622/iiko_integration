<?php

namespace App\Contracts;

use App\Models\IntegrationProvider;
use App\Models\Project;

interface IntegrationContract
{
    public function getOrganizations();

    public function getMenus();
    public function getMenuCategories($menuId);

    public function getOrders(IntegrationProvider $integration);

    public function getTables(IntegrationProvider $integration);

    public function getEmployee(IntegrationProvider $integration);

    public function concentrateSync();

}