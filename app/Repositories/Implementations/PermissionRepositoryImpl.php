<?php

namespace App\Repositories\Implementations;

use App\Models\Accounting;
use App\Repositories\PermissionRepository;
use App\Repositories\RoleRepository;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class PermissionRepositoryImpl implements PermissionRepository
{
    /**
     * {@inheritdoc}
     */

    private RoleRepository $roleRepository;
    function __construct(RoleRepository $roleRepository)
    {
        $this->roleRepository = $roleRepository;
    }
    public function findAll($filters = [])
    {
        $perPage = config('app.pagination_per_page');
        $filters = collect($filters);

        $query = Permission::all();
        if ($filters->has('group_by')) {
            $dataGroup = $query->groupBy('guard_name');
            $dataMapping = $dataGroup->map(function ($item, $key) {
                return $item->map(function ($permission) {
                    $permission->name = $permission->guard_name . '__' . $permission->name;
                    return $permission;
                });
            });
            return $dataMapping;
        }

        return $query;
    }

    /**
     * {@inheritdoc}
     */
    public function delete($id): bool
    {
        $accounting = $this->findById($id);

        if ($accounting->count() < 0) {
            throw new UnprocessableEntityHttpException('Accounting not found');
        }

        return $accounting->delete();
    }

    function getPermissionByRoles($role_ids = [])
    {
        return Role::whereIn('id', $role_ids)->with('permissions')->get()->collect()->map(function ($item) {
            return collect($item->permissions)->map(function ($permission) {
                return collect($permission)->only('name');
            });
        })->collapse()->flatten();
    }

    function getPermissionActiveAndInactive($filters = [])
    {
        $filters = collect($filters);

        $all_permissions = $this->findAll()->pluck('name');
        $all_permissions_grouping = $this->findAll(['group_by' => true])->toArray();

        foreach ($all_permissions_grouping as $feature => $permissions) {
            $new_data = collect($permissions)->pluck('name')->map(function ($item) {
                return [$item => false];
            })->collapse();
            $all_permissions_grouping[$feature] = $new_data;
        }

        $all_roles = $this->roleRepository->findWithPermissions();
        if ($filters->has('role_id')) {
            $all_roles = $this->roleRepository->findWithPermissions([
                'role_id' => $filters->get('role_id')
            ]);
        }
        // TODO: ALGORITMA SALAH, KELOMPOKIN TRUE ATAU FALSE BERDASARKAN GUARD NAME

        $all_roles = $all_roles->map(function ($item) use ($all_permissions, $all_permissions_grouping) {
            $new_all_permission_group = collect($all_permissions_grouping)->toArray();
            $all_permissions_2 = collect($all_permissions)->toArray();
            $data_permissions = collect($item->permissions)->pluck('name')->toArray();
            $active_permissions = []; // ini adalah permission active

            // dd($data_permissions);
            foreach ($data_permissions as $permission) {
                $index_active = array_search($permission, $all_permissions_2);
                unset ($all_permissions_2[$index_active]);
                array_push($active_permissions, [
                    $permission => true
                ]);
            }

            $active_permissions = collect($active_permissions)->collapse();
            $inactive_permissions = collect($all_permissions_2)->map(function ($permission_inactive) {
                return [
                    $permission_inactive => false
                ];
            })->collapse();


            $result_permissions = $active_permissions->merge($inactive_permissions);
            dd($result_permissions->toArray());
            foreach ($new_all_permission_group as $feature => $p_names) {
                // dd($feature);
                foreach ($p_names as $key_p_name => $p_bool) {
                    foreach ($result_permissions as $key_permission_result => $bool) {
                        if ($key_permission_result === $key_p_name) {
                            $new_all_permission_group[$feature][$key_permission_result] = $bool;
                            break;
                        }
                    }
                }
            }
            return [
                'id' => $item->id,
                'name' => $item->name,
                // 'permissions' => $result_permissions,
                'permissions' => $new_all_permission_group
            ];
        });

        return $all_roles;
    }
}
