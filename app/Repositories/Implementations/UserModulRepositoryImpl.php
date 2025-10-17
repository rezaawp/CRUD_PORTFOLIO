<?php

namespace App\Repositories\Implementations;

use App\Models\Module;
use App\Models\UserModuleAssignmentDetail;
use App\Models\UserModuleAssignmentHeader;
use App\Repositories\AuthorizationRepository;
use App\Repositories\UserModulRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

class UserModulRepositoryImpl implements UserModulRepository {

    private int $idmodul;

    private Model $model;

    private string $tableName;

    private AuthorizationRepository $authorizationRepository;

    function create(array $data): Model
    {
        return $this->getModel()->create($data);
    }

    function findAll(Model $model): LengthAwarePaginator
    {
        $this->setModel($model);

        $query = $this->getModel()->query();
        if ($model instanceof Module) {
            $this->moduleMasterFindAllQuery($query);
        }
        if ($model instanceof UserModuleAssignmentHeader) {
            $this->userModuleAssignmentHeaderFindAllQuery($query);
        }
        if ($model instanceof UserModuleAssignmentDetail) {
            $this->userModuleAssignmentDetailFindAllQuery($query);
        }

        if (!empty($model->ids)) {
            $query->whereIn('id', $model->ids);
        }

        return $query->paginate(__config('paginate_limit', 10));
    }

    function userModuleAssignmentDetailFindAllQuery(\Illuminate\Database\Eloquent\Builder &$query): void {
        /** @var UserModuleAssignmentDetail $model */
        $model = $this->getModel();

        if (!empty($model->user_id)) {
            $query->where('user_id', $model->user_id);
        }
        if (!empty($model->module_id)) {
            $query->where('module_id', $model->module_id);
        }
        if (!empty($model->header_id)) {
            $query->where('header_id', $model->header_id);
        }
        if (!empty($model->model_type)) {
            $query->where('model_type', $model->model_type);
        }
        if (!empty($model->model_id)) {
            $query->where('model_id', $model->model_id);
        }
    }

    function userModuleAssignmentHeaderFindAllQuery(\Illuminate\Database\Eloquent\Builder &$query): void {
        /** @var UserModuleAssignmentHeader $model */
        $model = $this->getModel();

        if (!empty($model->user_id)) {
            $query->where('user_id', $model->user_id);
        }
        if (!empty($model->module_id)) {
            $query->where('module_id', $model->module_id);
        }
        if (isset($model->all_data_access)) {
            $query->where('all_data_access', $model->all_data_access);
        }
        if (!empty($model->module_ids_dependency) && is_array($model->module_ids_dependency)) {
            $query->whereIn('module_id', $model->module_ids_dependency);
        }
    }

    function moduleMasterFindAllQuery(\Illuminate\Database\Eloquent\Builder &$query): void {
        /** @var Module */
        $model = $this->getModel();

        if (!empty($model->slug)) {
            $query->where('slug', $model->slug);
        }
        if (!empty($model->name)) {
            $query->where('name', 'like', '%' . $model->name . '%');
        }
        if (!empty($model->parent_id)) {
            $query->where('parent_id', $model->parent_id);
        }
    }

    function findById($id, Model $model): Model
    {
        $this->setModel($model);
        $query = $this->getModel()->query()->where('id', $id);

        if (!empty($this->getModel()->ids)) {
            $query->whereIn('id', $this->getModel()->ids);
        }

        return $query->firstOrFail();
    }

    function update($id, array $data, Model $model): Model
    {
        $query = $this->getModel()->query()->where('id', $id);

        if (!empty($this->getModel()->ids)) {
            $query->whereIn('id', $this->getModel()->ids);
        }

        $res = $query->firstOrFail();

        $res->update($data);
        return $res;
    }

    function delete($id, Model $model): bool
    {
        $this->setModel($model);

        $query = $this->getModel()->query()->where('id', $id);

        if (!empty($this->getModel()->ids)) {
            $query->whereIn('id', $this->getModel()->ids);
        }

        $kelas = $query->firstOrFail();
        return $kelas->delete();
    }

    function getIdModul(): int
    {
        return $this->idmodul;
    }

    function getModel(): Model
    {
        return $this->model;
    }

    function setModel(Model $model): void
    {
        $this->setTableName($model->getTable());
        $this->model = $model;
    }

    function getAuthorizationRepository(): AuthorizationRepository
    {
        return $this->authorizationRepository;
    }

    function setAuthorizationRepository(AuthorizationRepository $authorizationRepository): void {
        $this->authorizationRepository = $authorizationRepository;
    }

    function setIdModul(int $idmodul): void
    {
        $this->idmodul = $idmodul;
    }

    function setTableName($tableName): void {
        $this->tableName = $tableName;
    }

    function getTableName (): string {
        return $this->tableName;
    }
}
