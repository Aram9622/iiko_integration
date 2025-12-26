<?php

namespace App\Jobs;

use App\Models\Menu;
use App\Services\DisheService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncNewDishesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public array $dishes;
    public Menu $menu;
    private DisheService $disheService;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(array $dishes, Menu $menu)
    {
        $this->dishes = $dishes;
        $this->menu = $menu;
        $this->disheService = new DisheService();
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $dishes = [];

        foreach ($this->dishes as $dishe) {
            if (!$this->disheService->existDishe($dishe['id'])) {
                $dishes[] = $dishe;
            }
        }

        dispatch(new SyncDisheJob($dishes, $this->menu->id));
    }
}
