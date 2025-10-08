<?php

namespace App\Repositories;

use App\Models\Siswa;

interface SiswaRepository
{
    /**
     * Get all siswa with optional filters
     *
     * @param array $filters
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function findAll($filters = []);

    /**
     * Get specific siswa by id
     *
     * @param mixed $id
     * @return Siswa
     */
    public function findById($id): Siswa;

    /**
     * Create siswa
     *
     * @param array $data
     * @return Siswa
     */
    public function create(array $data): Siswa;

    /**
     * Update siswa
     *
     * @param mixed $id
     * @param array $data
     * @return Siswa
     */
    public function update($id, array $data): Siswa;

    /**
     * Delete siswa
     *
     * @param mixed $id
     * @return bool
     */
    public function delete($id): bool;
}
