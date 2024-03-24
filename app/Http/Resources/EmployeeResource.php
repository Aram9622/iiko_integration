<?php

namespace App\Http\Resources;

class EmployeeResource extends UserResource
{
    public function toArray($request)
    {
        return parent::toArray($request);
    }
}
