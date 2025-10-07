<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Repositories\RoleRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    private RoleRepository $roleRepository;

    function __construct(RoleRepository $roleRepository)
    {
        $this->roleRepository = $roleRepository;
    }
    public function index(Request $request)
    {
        $filters = $request->query();
        $data = $this->roleRepository->findAll($filters);
        return api_response(Response::HTTP_OK, 'success get data', ['items' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

    }

    public function store_permission(Request $request)
    {
        $data = Permission::bulkInsert($request->permissions);
        return api_response(Response::HTTP_OK, 'success insert permission', $data);
        // return "ini adalah store permission";
    }

    public function give_permission_to_role(Request $request)
    {
        $validator = $this->validate($request, [
            'role_id' => ['required', 'exists:roles,id'],
            'permissions' => ['required']
        ]);

        $this->roleRepository->givePermissions($request->role_id, $request->permissions);

        return api_response(Response::HTTP_OK, 'success give permission role');
    }

    public function assign_role_to_user(Request $request)
    {
        $validator = $this->validate($request, [
            'user_id' => ['required'],
            'role_name' => ['required', 'exists:roles,name']
        ]);
        $user_id = $request->user_id;
        $role_key = $request->role_name;

        $assign_role = $this->roleRepository->assignRoleToUser($user_id, $role_key);

        if ($assign_role) {
            return api_response(Response::HTTP_OK, 'success assign role');
        }

        return api_response(Response::HTTP_INTERNAL_SERVER_ERROR, 'invalid assign role');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'unique:roles,name'
        ]);

        $data_create = $this->roleRepository->create($request->all());

        return api_response(Response::HTTP_OK, 'success insert new role', $data_create);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return api_response(Response::HTTP_OK, 'success get data', ['item' => $this->roleRepository->findById($id)]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $data = $this->roleRepository->update($id, $request->all());

        return api_response(Response::HTTP_OK, 'success update data', [
            'item' => $data
        ]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $this->roleRepository->delete($id);

        return api_response(Response::HTTP_OK, 'success delete role');
    }

    public function helloWorldFunction()
    {
        $bool = true;
        if ($bool) {
            \Log::info("that's always true");
            if (false) {
                \Log::info("ini false");
            }
        }
    }

    function get_all_permissions($id)
    {
        $data = $this->roleRepository->findAllPermission($id)->pluck('name');
        return api_response(Response::HTTP_OK, "success get all permission", $data);
    }

    function get_all_users($id)
    {
        $data = $this->roleRepository->getAllUserByRole($id);
        return api_response(Response::HTTP_OK, 'success get all users by role', $data);
    }

    function check_permission($key)
    {
        $is_valid_permission = $this->roleRepository->userHasPermission($key);
        return api_response(Response::HTTP_OK, 'permission is valid', [
            'permission_name' => $key,
            'is_valid' => $is_valid_permission
        ]);
    }

    function my_roles()
    {
        $data = $this->roleRepository->myRolesAuth();
        return api_response(Response::HTTP_OK, 'success get my roles', $data);
    }

    function remove_permission(Request $request, $id)
    {
        $this->validate($request, [
            'permissions' => ['required']
        ]);

        $this->roleRepository->removePermissiomFromRole($id, $request->permissions);

        return api_response(Response::HTTP_OK, 'success remove permission');
    }
}
