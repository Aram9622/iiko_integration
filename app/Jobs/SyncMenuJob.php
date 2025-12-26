<?php

namespace App\Jobs;

use App\Adapters\MenuAdapter;
use App\Models\Menu;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncMenuJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public array $menu;
    public int $project_id;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(array $menu, int $project_id)
    {
        $this->menu = $menu;
        $this->project_id = $project_id;
    }

    /**
     * @return void
     */
    public function handle(): void
    {
        $data = MenuAdapter::prepare($this->menu, $this->project_id);
        Menu::query()
            ->updateOrCreate(['external_uuid' => $data['external_uuid']], $data);
        dispatch(new SyncCategoryJob($data['external_uuid']));
    }
}
