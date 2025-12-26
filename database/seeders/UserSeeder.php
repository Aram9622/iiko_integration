<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Dishe;
use App\Models\Menu;
use App\Models\Modifier;
use App\Models\Order;
use App\Models\Project;
use App\Models\Table;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */

    public function run()
    {
        User::factory()
            ->count(2)
            ->sequence(fn ($sequence) => ['phone' => 70000000000 + $sequence->index, 'email' => "test{$sequence->index}@mail.ru"])
//            ->has(
//                Project::factory()
//                    ->count(2)
//                    ->sequence(fn ($sequence) => ['name' => "Проект №{$sequence->index}"])
//                    ->has(
//                        Menu::factory()
//                            ->count(2)
//                            ->sequence(fn ($sequence) => ['name' => "Меню №{$sequence->index}"])
//                            ->has(
//                                Dishe::factory()
//                                    ->count(2)
//                                    ->sequence(fn ($sequence) => ['name' => "Блюдо №{$sequence->index}"])
//                            )
//                            ->has(
//                                Category::factory()
//                                    ->count(2)
//                                    ->sequence(fn ($sequence) => ['name' => "Категория №{$sequence->index}"])
//                            )
//                            ->has(
//                                Modifier::factory()
//                                    ->count(2)
//                                    ->sequence(fn ($sequence) => ['name' => "Модификатор №{$sequence->index}"])
//                            )
//                    )
//                    ->has(
//                        Table::factory()
//                            ->count(2)
//                            ->sequence(fn ($sequence) => ['name' => "Стол №{$sequence->index}"])
//                    )
//                    ->has(
//                        Order::factory()
//                            ->count(2)
//                    )
//            )
            ->create();
    }
}
