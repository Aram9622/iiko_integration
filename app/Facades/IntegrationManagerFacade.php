<?php

namespace App\Facades;

use App\Contracts\IntegrationContract;
use Illuminate\Support\Facades\Facade;

/***
 *
 * @method static integrate($integration): IntegrationContract
 */
class IntegrationManagerFacade extends Facade
{
    public static function getFacadeAccessor(){
        return 'integration-manager';
    }
}