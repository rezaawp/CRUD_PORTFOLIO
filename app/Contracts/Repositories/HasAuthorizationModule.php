<?php

namespace App\Contracts\Repositories;

use App\Repositories\AuthorizationRepository;

interface HasAuthorizationModule
{
    function getAuthorizationRepository(): AuthorizationRepository;
    function getIdModul(): int;
    function setIdModul(int $idmodul): void;
}
