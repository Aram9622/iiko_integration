<?php

use App\Http\Middleware\PublicAccess;
use App\Http\Middleware\PublicAccessPoint;
use Illuminate\Support\Facades\Route;

Route::controller(\App\Http\Controllers\Public\WebHooksController::class)
    ->prefix('/webhooks')
    ->group(function () {
        Route::post('/b2p', 'b2pStatus');
    });

Route::middleware(PublicAccess::class)
    ->controller(\App\Http\Controllers\Public\ProjectController::class)
    ->prefix('/qr/{table:uuid}')
    ->group(function () {
        Route::get('/', 'showTable');
        Route::get('/project', 'showProject');
        Route::post('/waiter', 'callWaiter');
        Route::get('/menu/{menu}', 'showMenu');

        Route::prefix('/order')
            ->middleware(\App\Http\Middleware\PublicOrderAccess::class)
            ->group(function () {
                Route::get('/', 'showOrder');
                Route::get('/pay', 'payOrder');

                Route::post('/', 'createOrder');
                Route::patch('/', 'addDetails');
            });
    });

Route::middleware(PublicAccessPoint::class)
    ->controller(\App\Http\Controllers\Public\ProjectPointController::class)
    ->scopeBindings()
    ->prefix('/{project:alias}')
    ->group(function () {
        Route::get('/', 'showProject');
        Route::get('/menu/{menu}', 'showMenu');

        Route::prefix('/order')
            ->middleware(\App\Http\Middleware\PublicPointOrderAccess::class)
                ->group(function () {
                Route::get('{order}', 'showOrder');
                Route::get('{order}/pay', 'payOrder');
                Route::post('/', 'createOrder');
            });
    });

# e.upmenu.ru/qr/{table:uuid}/table - страница стола
# e.upmenu.ru/qr/{table:uuid}/cart - страница корзины
# e.upmenu.ru/qr/{table:uuid}/order - страница заказа
# e.upmenu.ru/qr/{table:uuid}/menu - страница списка меню (опционально)
# e.upmenu.ru/qr/{table:uuid}/menu/{menu} - страница конкретного меню
