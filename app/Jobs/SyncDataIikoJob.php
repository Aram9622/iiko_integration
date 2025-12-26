<?php

namespace App\Jobs;

use App\Models\Integration;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncDataIikoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public Integration $integration;
    public array $externalMenus;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Integration  $integration, array $externalMenus)
    {
        $this->integration = $integration;
        $this->externalMenus = $externalMenus;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        foreach ($this->externalMenus as $menu) {
            dispatch(new SyncMenuJob($menu, $this->integration->project_id));
        }
    }
}
