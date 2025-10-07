<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface UserRepository
{
    /**
     * Get all project
     *
     * @param array $filters key-value array for filtering data
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function findAll($filters = []): LengthAwarePaginator;

    /**
     * Get specific project by id
     *
     * @param mixed $id user id
     *
     * @return \App\Models\user
     */
    public function findById($id): User;

    public function findByEmployee($employee_id): User;

    /**
     * Create project
     *
     * @param array $data valid data for creating user
     *
     * @return \App\Models\User
     */
    public function create(array $data): User;

    /**
     * Update project
     *
     * @param mixed $id user id
     * @param array $data valid data for updating user
     *
     * @return \App\Models\User
     */
    public function update($id, array $data): User;

    /**
     * Delete user
     *
     * @param mixed $id archive classification access right id
     *
     * @return bool
     */
    public function delete($id): bool;

    public function updateByEmployee($id, array $data): User;

    public function updateByEmail($email, array $data): User;

    public function deleteByClient($id): bool;

    public function deleteByEmployee($id): bool;
    public function findByClientId($id): User;

    public function updateByClient($id, array $data): User;
}
