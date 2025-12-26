<?php

namespace App\Jobs;

use App\Models\DisheSize;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncPriceItemJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public array $size;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(array $size)
    {
        $this->size = $size;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(): void
    {
        DisheSize::query()
            ->where('external_uuid', $this->size['id'])
            ->update([
                'price' => $this->size['prices'][0]['price'],
            ]);
    }
}
