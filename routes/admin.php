<?php

use Illuminate\Support\Facades\Route;
use App\Models\Project;

Route::middleware('guest')->group(function() {
    Route::controller(\App\Http\Controllers\AuthController::class)->prefix('/auth')->group(function() {
        Route::post('/register', 'register');
        Route::post('/register/{hash}', 'registerInvite')->name('registerInvite');
        Route::post('/login', 'login');
        Route::post('/token', 'token');
        Route::post('/restore', 'restore');
        Route::post('/restore/account', 'restoreAccount');
    });
});

Route::controller(\App\Http\Controllers\UserController::class)->group(function() {
    // TODO-NEW: похоже, что нужно выносить из под middleware
    Route::post('/confirmation/email/{id}/{hash}', 'confirmEmail')->middleware('auth:api')->name('confirmation.email');
    Route::post('/confirmation/email/send', 'confirmEmailSend')->middleware('auth:api');
});

Route::middleware(['auth:api'])->group(function() {
    Route::controller(\App\Http\Controllers\UserController::class)->group(function() {
        Route::get('/user', 'show');
        Route::patch('/user', 'update');
    });
});

Route::middleware(['auth:api', 'verified_custom'])->group(function() {
    Route::prefix('/integrations')->group(function() {
        Route::controller(\App\Http\Controllers\Admin\IntegrationIikoController::class)->group(function() { //TODO добавить проверку на роль
            Route::get('/iiko', 'getAll');
            Route::get('/iiko/{integrationIiko}', 'show');
            Route::post('/iiko', 'create');
            Route::patch('/iiko/{integrationIiko}', 'update');
            Route::delete('/iiko/{integrationIiko}', 'destroy');
        });
        Route::get("{integration}/organizations", [\App\Http\Controllers\Admin\IntegrationController::class, 'getOrganizations'])->name("getOrganization");
        Route::get("/projects/{integration}/{project_id}/menus",
            [\App\Http\Controllers\Admin\IntegrationController::class, 'getMenus'])
            ->name("getMenus")->where('integration', '[0-9]+');
    });

    Route::controller(\App\Http\Controllers\AuthController::class)->prefix('/auth')->group(function() {
        Route::post('/logout', 'logout');
    });

    Route::controller(\App\Http\Controllers\Admin\TariffController::class)->prefix('/tariffs')->group(function() {
        Route::get('/', 'getAll')->can('tariffs', Project::class);
    });

    Route::controller(\App\Http\Controllers\Admin\ProjectController::class)->prefix('/projects')->group(function() {
        Route::get('/', 'getAll')->can('getAll', Project::class);
        Route::post('/', 'create')->can('create', Project::class);

        # TODO: попробовать реализовать через withoutScopeBindings
        Route::prefix('/{project}/tariffs')->group(function() {
            Route::post('/{tariff}', 'upgradeSubscription')->can('tariffs', Project::class);
            Route::post('/{tariff}/application', 'tariffRequest')->can('tariffs', Project::class);
        });

        Route::controller(\App\Http\Controllers\Admin\TableAlertController::class)->prefix('/{project}/alerts')->group(function() {
            Route::get('/', 'getAll')->can('view', 'project');
            Route::patch('/{tableAlert}', 'update')->can('view', 'project');;
        });

        Route::prefix('/{project}')->scopeBindings()->group(function() {

            Route::get('/', 'show')->can('view', 'project');
            # Route::put('/', 'update')->can('update', 'project');
            Route::patch('/', 'update')->can('update', 'project');
            Route::delete('/', 'destroy')->can('destroy', 'project');

            Route::prefix('/settings')->group(function() {
                Route::patch('/', 'updateSettings')->can('update', 'project');
            });

            Route::controller(\App\Http\Controllers\Admin\IikoTerminalController::class)
                ->prefix('/iiko/terminals')
                ->middleware(\App\Http\Middleware\IikoTerminalAccess::class)
                ->group(function() {
                    Route::get('/', 'getAll');
                    Route::patch('/{iikoTerminal}', 'update');
                    Route::delete('/{iikoTerminal}', 'destroy');
                });

            Route::controller(\App\Http\Controllers\Admin\MenuController::class)->prefix('/menu')->group(function() {
                Route::get('/', 'getAll')->can('view', 'project');
                Route::post('/', 'create')->can('createMenu', 'project');

                Route::prefix('/{menu}')->group(function() {
                    Route::get('/', 'show')->can('view', 'project');
                    Route::delete('/', 'destroy')->can('deleteMenu', 'project');
                    # Route::put('/', 'update')->can('updateMenu', 'project');
                    Route::patch('/', 'update')->can('updateMenu', 'project');

                    Route::controller(\App\Http\Controllers\Admin\DisheController::class)->prefix('/dishes')->group(function() {
                        Route::get('/', 'getAll')->can('view', 'project');
                        Route::post('/', 'create')->can('createDishe', 'project');

                        Route::prefix('/{dishe}')->group(function() {
                            Route::get('/', 'show')->can('view', 'project');
                            Route::delete('/', 'destroy')->can('destroyDishe', 'project');
                            Route::patch('/', 'update')->can('updateDishe', 'project');
                            # Route::put('/', 'update')->can('updateDishe', 'project');

                            Route::controller(\App\Http\Controllers\Admin\DisheSizeController::class)->prefix('/sizes')->group(function() {
                                Route::get('/', 'getAll')->can('view', 'project');
                                Route::post('/', 'create')->can('createDishe', 'project');

                                Route::get('/{size}', 'show')->can('view', 'project');
                                Route::delete('/{size}', 'destroy')->can('destroyDishe', 'project');
                                Route::patch('/{size}', 'update')->can('updateDishe', 'project');
                            });
                        });
                    });

                    Route::controller(\App\Http\Controllers\Admin\CategoryController::class)->prefix('/categories')->group(function() {
                        Route::get('/', 'getAll')->can('view', 'project');
                        Route::post('/', 'create')->can('createCategory', 'project');

                        Route::get('/{category}', 'show')->can('view', 'project');
                        Route::delete('/{category}', 'destroy')->can('deleteCategory', 'project');
                        Route::patch('/{category}', 'update')->can('updateCategory', 'project');
                        # Route::put('/{category}', 'update')->can('updateCategory', 'project');
                    });

                    Route::controller(\App\Http\Controllers\Admin\ModifierController::class)->prefix('/modifiers')->group(function() {
                        Route::get('/', 'getAll')->can('view', 'project');
                        Route::post('/', 'create')->can('createModifier', 'project');

                        Route::get('/{modifier}', 'show')->can('view', 'project');
                        Route::delete('/{modifier}', 'destroy')->can('deleteModifier', 'project');
                        Route::patch('/{modifier}', 'update')->can('updateModifier', 'project');
                        # Route::put('/{modifier}', 'update')->can('updateModifier', 'project');
                    });
                });
            });

            Route::controller(\App\Http\Controllers\Admin\OrderController::class)->prefix('/orders')->group(function() {
                Route::get('/', 'getAll')->can('view', 'project');
                Route::post('/', 'create')->can('view', 'project');

                Route::prefix('/{order}')->group(function() {
                    Route::get('/', 'show')->can('view', 'project');
                    Route::patch('/', 'update')->can('view', 'project');
                    # Route::put('/', 'update')->can('view', 'project');
                    # Route::delete('/', 'destroy')->can('deleteOrder', 'project');

                    Route::delete('/details', 'destroyDetails')->can('view', 'project');
                    Route::patch('/details', 'addDetails')->can('view', 'project');
                    Route::patch('/reverse', 'reverseOrder')->can('reverseOrder', 'project');
                });
            });

            Route::controller(\App\Http\Controllers\Admin\TableController::class)
                ->middleware(\App\Http\Middleware\ProjectTableAccess::class)
                ->prefix('/tables')->group(function() {
                    Route::get('/', 'getAll')->can('view', 'project');
                    Route::post('/', 'create')->can('createTable', 'project');

                    Route::get('/{table}', 'show')->can('view', 'project');
                    Route::delete('/{table}', 'destroy')->can('deleteTable', 'project');
                    Route::patch('/{table}', 'update')->can('updateTable', 'project');
                    # Route::put('/{table}', 'update')->can('updateTable', 'project');
                });

            Route::controller(\App\Http\Controllers\Admin\InviteController::class)->prefix('/invites')->group(function() {
                Route::get('/', 'getAll')->can('getInvites', 'project');
                Route::post('/', 'create')->can('createInvite', 'project');

                Route::get('/{invite}', 'show')->can('getInvite', 'project');
                Route::delete('/{invite}', 'destroy')->can('deleteInvite', 'project');
            });

            Route::controller(\App\Http\Controllers\Admin\EmployeeController::class)->prefix('/employees')->group(function() {
                Route::get('/', 'getAll')->can('getEmployees', 'project');

                Route::get('/{user}', 'show')->can('getEmployee', 'project');
                Route::delete('/{user}', 'destroy')->can('deleteEmployee', 'project');
                # Route::patch('/{user}', 'update')->can('updateEmployee', 'project');
                # Route::put('/{user}', 'update')->can('updateEmployee', 'project');
            });

            Route::middleware(\App\Http\Middleware\ProjectShiftAccess::class)
                ->controller(\App\Http\Controllers\Admin\ShiftController::class)
                ->prefix('/shifts')
                ->group(function() {
                    Route::get('/', 'getAll')->can('view', 'project');
                    Route::post('/', 'create')->can('view', 'project');

                    Route::get('/{shift}', 'show')->can('view', 'project');
                    Route::patch('/{shift}/close', 'close')
                        ->middleware(\App\Http\Middleware\ShiftCloseAccess::class)
                        ->can('view', 'project');
                });
        });
    });
});

Route::any('{any}', function(){
    return response()->json([], 404);
})->where('any', '.*');
