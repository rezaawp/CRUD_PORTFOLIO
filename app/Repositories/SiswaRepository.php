<?php

namespace App\Repositories;

use App\Contracts\Repositories\BaseRepositoryInterface;
use App\Contracts\Repositories\HasAuthorizationModule;

interface SiswaRepository extends BaseRepositoryInterface, HasAuthorizationModule
{
}
