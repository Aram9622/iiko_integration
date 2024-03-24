<?php

namespace Database\Seeders;

use App\Models\Tariff;
use Illuminate\Database\Seeder;

class TariffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */

    public function run()
    {
        $tariffs = collect([
            [
                'name' => 'Фиксированный',
                'type' => 'subscription_fee',
                'price' => config('app.tariff_price'),
                'percent' => 0,
                'description' => 'Есть возможность создать полноценное меню с неограниченным количеством позиций и категорий. Дает возможность не только ознакомиться с меню, но и сделать заказ.',
            ],
            [
                'name' => 'Динамический (интернет-эквайринг)',
                'type' => 'turnover_commission',
                'price' => 0,
                'percent' => config('app.tariff_percent'),
                'description' => 'Включает все опции фиксированного тарифа с добавлением возможности оплаты заказов.',
            ],
        ]);

        $tariffs->each(fn($tariff) => Tariff::create($tariff));
    }
}
