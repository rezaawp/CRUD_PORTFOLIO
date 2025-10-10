<?php

namespace App\Repositories;

interface AuthorizationRepository
{
    /**
     * Mengecek data akses user pada modul tertentu.
     *
     * @param string $modelType
     * @param int $idmodul
     * @return array
     */
    public function checkingDataAccess($modelType, $idmodul): self;
    public function getStatus(): bool;
    public function getAllDataAccessStatus(): bool;
    public function getModelIds(): array;
    function authorize($permission, $idmodul): self;
    function limitedDataAccess(): bool;
    function fullDataAccess(): bool;
    function getLatestPermission(): string|null;
}
