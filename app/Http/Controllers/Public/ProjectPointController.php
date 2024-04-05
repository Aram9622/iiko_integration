<?php

namespace App\Http\Controllers\Public;

use App\Http\Resources\Public\MenuResource;
use App\Http\Controllers\BaseController;
use App\Http\Resources\Public\ProjectResource;
use App\Models\Menu;
use App\Models\Project;

class ProjectPointController extends BaseController
{
  public function showProject(Project $project)
  {
    $project->load([
        'settings',
        'menus' => function($query) {
            return $query->active()->whereHas('activeCategoriesWithDishes');
        }
    ]);

    return new ProjectResource($project);
  }

  public function showMenu(Project $project, Menu $menu)
  {
    $menu->load('activeCategoriesWithDishes.activeDishes.activeSizes');

    abort_if($menu->activeCategoriesWithDishes->isEmpty(), 404);

    return $this->baseJson(data: new MenuResource($menu));
  }
}
