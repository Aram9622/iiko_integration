<?php

namespace App\Jobs;

use App\Adapters\ProductAdapter;
use App\Models\Category;
use App\Models\Dishe;
use App\Repositories\ImageRepository;
use App\Services\DisheService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncDisheJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public array $dishes;
    public int $menu_id;
    private DisheService $disheService;
    private ImageRepository $imageRepository;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(array $dishes, int $menu_id)
    {
        $this->dishes = $dishes;
        $this->menu_id = $menu_id;
        $this->disheService = new DisheService();
        $this->imageRepository = (new ImageRepository())->disk('dishe_photos');
    }

    /**
     * @return void
     * @throws \Exception
     */
    public function handle(): void
    {
        $external_ids = [];

        foreach ($this->dishes as $dishe) {
            $category = Category::query()
                ->where('external_uuid', $dishe['productCategoryId'])
                ->first();

            if ($category) {
                $disheData = ProductAdapter::prepare($dishe, $this->menu_id, $category->id);
                $disheInternal = Dishe::query()
                    ->updateOrCreate([
                        'external_uuid' => $disheData['external_uuid'],
                        'menu_id' => $this->menu_id,
                    ], $disheData);

                // Сохраняем картинку только один раз, если она есть
                $firstSizeWithImage = collect($dishe['itemSizes'])->firstWhere('buttonImageUrl', '!==', NULL);
                if ($firstSizeWithImage) {
                    $disheInternal->photo = $this->imageRepository->saveImage($firstSizeWithImage['buttonImageUrl']);
                    $disheInternal->save();
                }

                // Обрабатываем все размеры
                foreach ($dishe['itemSizes'] as $size) {
                    dispatch(new SyncDisheSizeJob($size, $disheInternal->id));
                }

                $external_ids[] = $disheData['external_uuid'];
            }
        }

        $this->disheService->deleteDishes($external_ids, $this->menu_id, true);

    }
}
