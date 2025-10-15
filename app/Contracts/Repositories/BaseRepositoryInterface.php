<?php

namespace App\Contracts\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

/**
 * Interface BaseRepositoryInterface
 *
 * Kontrak dasar untuk repository Eloquent.
 * Menyediakan operasi CRUD generik dan pengaturan model dinamis.
 */
interface BaseRepositoryInterface
{
    /**
     * Mengambil semua data model dengan paginasi.
     *
     * @param Model $model
     * @return LengthAwarePaginator
     */
    public function findAll(Model $model): LengthAwarePaginator;

    /**
     * Mengambil satu data model berdasarkan ID.
     *
     * @param mixed $id
     * @param Model $model
     * @return Model
     */
    public function findById($id, Model $model): Model;

    /**
     * Membuat data baru pada model.
     *
     * @param array $data
     * @return Model
     */
    public function create(array $data): Model;

    /**
     * Memperbarui data model berdasarkan ID.
     *
     * @param mixed $id
     * @param array $data
     * @param Model $model
     * @return Model
     */
    public function update($id, array $data, Model $model): Model;

    /**
     * Menghapus data model berdasarkan ID.
     *
     * @param mixed $id
     * @param Model $model
     * @return bool
     */
    public function delete($id, Model $model): bool;

    /**
     * Mengatur model yang digunakan repository.
     *
     * @param Model $model
     * @return void
     */
    public function setModel(Model $model): void;

    /**
     * Mengambil instance model yang digunakan repository.
     *
     * @return Model
     */
    public function getModel(): Model;
}
