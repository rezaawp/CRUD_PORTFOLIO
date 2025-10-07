<?php

namespace App\Repositories;

use App\Models\Accounting;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface PermissionRepository
{
    /**
     * Get all project
     *
     * @param array $filters key-value array for filtering data
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function findAll($filters = []);

    /**
     * Get specific project by id
     *
     * @param mixed $id chat_room id
     *
     * @return \App\Models\Accounting
     */
    public function findById($id): Accounting;

    /**
     * Create project
     *
     * @param array $data valid data for creating chat_room
     *
     * @return \App\Models\Accounting
     */
    public function create(array $data): Accounting;

    /**
     * Update project
     *
     * @param mixed $id chat_room id
     * @param array $data valid data for updating chat_room
     *
     * @return \App\Models\Accounting
     */
    public function update($id, array $data): Accounting;

    /**
     * Delete chat_room
     *
     * @param mixed $id archive classification access right id
     *
     * @return bool
     */
    public function delete($id): bool;

    public function getPermissionByRoles($role_ids = []);
    public function getPermissionActiveAndInactive($filters = []);
}
