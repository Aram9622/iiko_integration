<?php

namespace App\Jobs;

use App\Adapters\ProductSizeAdapter;
use App\Models\DisheSize;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncDisheSizeJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public array $size;
    public int $dishe_id;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(array $size, int $dishe_id)
    {
        $this->size = $size;
        $this->dishe_id = $dishe_id;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(): void
    {
        $size = ProductSizeAdapter::prepare($this->size, $this->dishe_id);
        DisheSize::query()
            ->updateOrCreate([
                'external_uuid' => $size['external_uuid'],
                'dishe_id' => $size['dishe_id']
            ], $size);
    }
}
