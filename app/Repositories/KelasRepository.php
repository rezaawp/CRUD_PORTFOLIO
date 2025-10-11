<?php

namespace App\Repositories;

use App\Models\Kelas;

interface KelasRepository
{

    /**
     * Get all kelas with optional filters
     *
     * @param array $filters
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function findAll($filters = []);

    /**
     * Get specific kelas by id
     *
     * @param mixed $id
     * @return Kelas
     */
    public function findById($id, $modelIds): Kelas;

    /**
     * Create kelas
     *
     * @param array $data
     * @return Kelas
     */
    public function create(array $data): Kelas;

    /**
     * Update kelas
     *
     * @param mixed $id
     * @param array $data
     * @return Kelas
     */
    public function update($id, array $data, $modelIds = null): Kelas;

    /**
     * Delete kelas
     *
     * @param mixed $id
     * @return bool
     */
    public function delete($id, $modelIds = null): bool;

    function getAuthorizationRepository(): AuthorizationRepository;

    function getIdModul(): int;

    function setIdModul(int $idmodul): void;
}
