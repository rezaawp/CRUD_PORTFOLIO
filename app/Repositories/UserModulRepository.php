<?php

namespace App\Repositories;

use App\Contracts\Repositories\BaseRepositoryInterface;
use App\Contracts\Repositories\HasAuthorizationModule;

interface UserModulRepository extends BaseRepositoryInterface, HasAuthorizationModule
{
    function setTableName($tableName): void;
    function getTableName (): string;
    function setAuthorizationRepository(AuthorizationRepository $repository): void;
}
