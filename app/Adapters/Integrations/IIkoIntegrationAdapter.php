<?php

namespace App\Adapters\Integrations;

use App\Contracts\IntegrationContract;
use App\Models\IntegrationProvider;
use App\Models\Project;
use App\Services\Integration\IIKO\IIkoService;

class IIkoIntegrationAdapter implements IntegrationContract
{

    public function __construct(private readonly IIkoService $service)
    {}

    public function getOrganizations(): array
    {
        return $this->service->getOrganizations();
    }

    public function getMenus()
    {
        return $this->service->getMenus();
    }

    public function getOrders(IntegrationProvider $integration)
    {
        // TODO: Implement getOrders() method.
    }

    public function getTables(IntegrationProvider $integration)
    {
        // TODO: Implement getTables() method.
    }

    public function getEmployee(IntegrationProvider $integration)
    {
        // TODO: Implement getEmployee() method.
    }

    public function getMenuDetails($categoryId)
    {
        // TODO: Implement getMenuDetails() method.
    }

    public function getMenuCategories($categoryId)
    {

    }

    public function concentrateSync()
    {
        // TODO: Implement syncPrice() method.
    }
}