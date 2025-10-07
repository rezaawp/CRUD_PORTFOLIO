<?php

namespace App\Http\Controllers\V1;

use App\Constants\Permission\ExecutionPermission;
use App\Constants\Permission\OperationalPermission;
use App\Constants\Permission\PlanPermission;
use App\Constants\Permission\PresensiPermission;
use App\Constants\Permission\ProjectPermission;
use App\Constants\Permission\RABPermission;
use App\Constants\Permission\WorkerPermission;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Repositories\PermissionRepository;
use App\Repositories\PICProjectRepository;
use App\Repositories\RoleRepository;
use App\Repositories\UserRepository;
use App\Http\Resources\UserCollection;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    private UserRepository $userRepository;
    private RoleRepository $roleRepository;
    private PermissionRepository $permissionRepository;
    private PICProjectRepository $picProjectRepo;
    private ProjectPermission $projectPermission;
    public function __construct(UserRepository $userRepository, RoleRepository $roleRepository, PermissionRepository $permissionRepository, PICProjectRepository $picProjectRepo, ProjectPermission $projectPermission)
    {
        $this->userRepository = $userRepository;
        $this->roleRepository = $roleRepository;
        $this->permissionRepository = $permissionRepository;
        $this->picProjectRepo = $picProjectRepo;
        $this->projectPermission = $projectPermission;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $result = $this->userRepository->findAll($request->query());
        $user = new UserCollection($result);

        return api_response(Response::HTTP_OK, 'OK', $user->toArray($request));
    }

    public function login(Request $request)
    {
        $this->validate($request, [
            'username' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt(['username' => $request->username, 'password' => $request->password])) {
            $user = Auth::user();
            $token = Auth::login($user);
        } else {
            return api_response(Response::HTTP_UNAUTHORIZED, 'Login failed, please input the correct username and password');
        }

        return api_response(Response::HTTP_OK, 'OK', ['item' => $user, 'token' => $token]);
    }

    public function get_data_login(Request $request)
    {
        $user = User::where('id', $user = auth()->user()->id)->first();
        $roles = $this->roleRepository->myRolesAuth();
        $role_ids = $roles->pluck('id');
        $filters = $request->query();

        $filters = collect($filters);

        $permissions = $this->permissionRepository->getPermissionByRoles($role_ids);
        $permissions_config = config('role_app');


        $execution_permission = new ExecutionPermission();
        $operational_permission = new OperationalPermission();
        $plan_permission = new PlanPermission();
        $presensi_permission = new PresensiPermission();
        $project_permission = new ProjectPermission();
        $rab_permission = new RABPermission();
        $worker_permissionn = new WorkerPermission();

        $permissionsPerProject = [
            'plan' => [
                $plan_permission->SET_STATUS,
                $plan_permission->SET_NOTES,
                $plan_permission->SET_STATUS
            ],
            'operational' => [
                $operational_permission->FULL_ACCESS_UPDATE,
                $operational_permission->ADD_PIC_OPERATIONAL,
                $operational_permission->ADD_PIC_OPERATIONAL,
                $operational_permission->READ
            ],
            'execution' => [
                $execution_permission->SET_VALUE_ADENDUM,
                $execution_permission->SET_REALIZATION,
                $execution_permission->ADD_FILE,
                $execution_permission->ADD_ADENDUM_TASK,
            ],
            'worker' => [
                $worker_permissionn->FULL_ACCESS_CREATE,
                $worker_permissionn->DESTROY,
                $worker_permissionn->FULL_ACCESS_UPDATE,
                $worker_permissionn->READ
            ]
        ];

        // collect()->map(function () {

        // })

        if ($user->role === 'employee' || $user->role === 'client') {
            if (isset($roles[0])) {
                $myRoleId = $roles[0]['id'];
                $permissions = $this->permissionRepository->getPermissionActiveAndInactive([
                    'role_id' => $myRoleId
                ])[0];
            }
        }

        if ($user->role == 'admin') {

            foreach ($permissions_config as $module_key => $list_permissions) {
                $collect = collect($list_permissions)->mapWithKeys(function ($item) {
                    return [$item => true];
                })->toArray();
                $permissions_config[$module_key] = $collect;
            }

            $permissions = [
                'id' => $user->id,
                'name' => 'SUPER ADMIN',
                'permissions' => $permissions_config
            ];
        }
        // $permissions['permissions'] = ['hellow', 'world'];

        // foreach ()
        // if ($user->role != 'admin' && $this->roleRepository->userHasPermission($execution_permission->ADD_PIC_EXECUTION)) {
        //     // $
        // }

        if ($filters->has('module') && $filters->has('project_id') && $user->role === 'employee' || $user->role === 'client') {
            foreach ($permissions_config as $module => $permissionsPerModule) {
                $deletePermission = function ($module_default = true) use ($permissions, $permissions_config, $module) {
                    // foreach ($permissions_config[$module] as $module_permission_config => $permissions_config) {
                    $disable = [];
                    // \Log::info("deletePermission() && module = " . $module);
                    $modules = $module_default === true ? $permissions_config[$module] : $permissions_config[$module_default];
                    foreach ($modules as $permission) {
                        // foreach ($permissions_config as $permission) {
                        // \Log::info("masuk ke delete looping , module == " . $module . ' permission =  ' . $permission . ' value = ' . $permissions['permissions'][$module][$permission]);
                        // array_push($disable, [
                        //     $permissions['permissions'][$module][$permission] => false
                        // ]);
                        $disable[$permission] = false;
                        // $permissions['permissions'][$module][$permission] = false;
                        // }
                        // if (in_array($permission, $permissions)) {
                        // unset($permissions[$permission]);
                        // }
                    }

                    return $disable;
                    // $permissions['permissions'][$module] = 'Berubah jink';
                };
                if ($filters->get('module') == $module) {
                    if ($module == 'plan') {
                        // \Log::info('masuk ke kondisi == plan');
                        if ($this->picProjectRepo->checkPlan($filters->get('project_id'))) {
                            continue;
                        } else {
                            $permissions['permissions'][$module] = $deletePermission();
                        }
                    } else if ($module == 'operational') {
                        if ($this->picProjectRepo->checkExecution($filters->get('project_id'))) {
                            continue;
                        } else {
                            $permissions['permissions'][$module] = $deletePermission();
                        }
                    } else if ($module == 'execution') {
                        if ($this->picProjectRepo->checkExecution($filters->get('project_id'))) {
                            continue;
                        } else {
                            $permissions['permissions'][$module] = $deletePermission();
                        }
                    } else if ($module == 'worker') {
                        if ($this->picProjectRepo->checkWorker($filters->get('project_id'))) {
                            continue;
                        } else {
                            // $deletePermission();
                            $permissions['permissions'][$module] = $deletePermission();
                        }
                    } else if ($module == 'project') {
                        if ($this->picProjectRepo->checkExecution($filters->get('project_id'))) {
                            continue;
                        } else {
                            $permissions['permissions'][$module] = $deletePermission();
                        }
                    } else if ($module == 'presensi') {
                        if ($this->picProjectRepo->checkWorker($filters->get('project_id'))) {
                            continue;
                        } else {
                            $permissions['permissions'][$module] = $deletePermission();
                        }
                    } else if ($module == 'rab') {
                        if ($this->picProjectRepo->checkPlan($filters->get('project_id'))) {
                            continue;
                        } else {
                            $permissions['permissions'][$module] = $deletePermission();
                        }
                    }
                }

                // Dibawah ini adalah versi terbaru untuk menghemat request yang masuk dari front end (bisa pengecekan multiple permission hanya dengan satu query). Jadi sub_modules bisa di isi banyak. Asalkan parent nya bener dan sesuai
                // jika ada ?sub_modules= yang ?module=execution
                if ($filters->has('sub_modules')) {
                    $sub_modules = explode(',', $filters->get('sub_modules'));
                    if (in_array("gantt chart", $sub_modules) && $module == 'gantt chart') {
                        $executionCheckPic = $this->picProjectRepo->checkExecution($filters->get('project_id'));
                        if ($executionCheckPic) {
                            continue;
                        } else {
                            $permissions['permissions'][$module] = $deletePermission('gantt chart');
                        }
                    } else if (in_array('invoice', $sub_modules) && $module == 'invoice') {
                        $executionCheckPic = $this->picProjectRepo->checkExecution($filters->get('project_id'));
                        if ($executionCheckPic) {
                            continue;
                        } else {
                            $permissions['permissions'][$module] = $deletePermission();
                        }
                    } else if ($module == 'project') {
                        if (in_array('read_summary_execution', $sub_modules)) {
                            $executionCheckPic = $this->picProjectRepo->checkExecution($filters->get('project_id'));
                            if ($executionCheckPic) {
                                continue;
                            } else {
                                $permissions['permissions'][$module][$this->projectPermission->READ_SUMMARY_EXECUTION] = false;
                            }
                        }
                        if (in_array('read_summary_plan', $sub_modules)) {
                            $planCheckPic = $this->picProjectRepo->checkPlan($filters->get('project_id'));
                            if ($planCheckPic) {
                                continue;
                            } else {
                                $permissions['permissions'][$module][$this->projectPermission->READ_SUMMARY_PLAN] = false;
                            }
                        }
                        if (in_array('execution_update_status', $sub_modules)) {
                            $planCheckPic = $this->picProjectRepo->checkExecution($filters->get('project_id'));
                            if ($planCheckPic) {
                                continue;
                            } else {
                                $permissions['permissions'][$module][$this->projectPermission->UPDATE_STATUS] = false;
                            }
                        }
                    }

                }
                // else {
                //     $deletePermission();
                // }
            }
        }

        return api_response(Response::HTTP_OK, 'OK', [
            'item' => $user,
            'roles' => $roles,
            'has_permissions' => $permissions,
            'permission_lists' => [
                'plan' => $plan_permission->getAllAttributes(),
                'operational' => $operational_permission->getAllAttributes(),
                'execution' => $execution_permission->getAllAttributes(),
                'presensi' => $presensi_permission->getAllAttributes(),
                'project' => $project_permission->getAllAttributes(),
                'rab_permission' => $rab_permission->getAllAttributes(),
                'worker' => $worker_permissionn->getAllAttributes()
            ]
        ]);
    }

    public function register(Request $request)
    {
        $validated = $this->validate($request, [
            'name' => ['required', 'string'],
            'username' => ['required', 'string', 'unique:users,username'],
            'password' => ['required', 'string'],
            'role_id' => ['nullable'],
            'employee_id' => ['nullable'],
            'client_id' => ['nullable'],
            'role' => ['required', 'string'],
            'position' => ['string', 'nullable'],
        ]);

        $result = $this->userRepository->create([
            "id" => $request->id,
            "name" => $request->name,
            "username" => $request->username,
            "password" => Hash::make($request->password),
            "role_id" => $request->role_id,
            "employee_id" => $request->employee_id,
            "client_id" => $request->client_id,
            "role" => $request->role,
            "position" => $request->position,
        ]);

        return api_response(
            Response::HTTP_CREATED,
            'Success create new user',
            ['item' => new UserResource($result)]
        );
    }


    public function change_password(Request $request)
    {
        $user = User::where('id', $user = auth()->user()->id)->first();

        $this->validate($request, [
            'old_password' => ['required', 'string'],
            'new_password' => ['required', 'string'],
            'confirm_password' => ['required', 'same:new_password', 'string'],
        ]);

        $check_old_password = Hash::check($request->old_password, $user->password);

        if (!$check_old_password) {
            return api_response(Response::HTTP_UNAUTHORIZED, 'Password lama tidak sesuai!');
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return api_response(Response::HTTP_OK, 'OK', true);
    }

    public function send_reset_password(Request $request)
    {
        try {
            $email = $request->email;

            $user = User::where('username', $email)->first();

            if (!$user) {
                return api_response(Response::HTTP_NOT_FOUND, 'user not found');
            }

            $random_string = random_string();

            $request->token = $random_string;

            $validator = $this->getValidationFactory()->make(['token' => $random_string], [
                'token' => ['unique:users,random_code']
            ]);

            if ($validator->fails()) {
                return api_response(Response::HTTP_CONFLICT, 'error token, please try again');
            }

            $user->update(['random_code' => $random_string]);

            $name = $user->name;

            Mail::send('reset_password', [
                'name' => $name,
                'link' => reset_password_link($random_string)
            ], function ($message) use ($email, $name) {
                $message->to($email, $name)->subject('Reset Password - Larch');
                $message->from('mainmainaja20@gmail.com', 'LARCH PROJECT');
            });

            return api_response(Response::HTTP_OK, 'success send request reset password');
        } catch (\Throwable $e) {
            return api_response(Response::HTTP_INTERNAL_SERVER_ERROR, $e->getMessage());
        }
    }

    public function reset_password(Request $request)
    {
        $this->validate($request, [
            'token' => 'required',
            'password' => 'required|confirmed',
            'password_confirmation' => 'required'
        ]);

        $token = $request->token;
        $new_password = $request->password;

        $user = User::where('random_code', $token)->first();

        if (!$user) {
            return api_response(Response::HTTP_NOT_FOUND, 'token is invalid');
        }

        $user->update([
            'random_code' => null,
            'password' => Hash::make($new_password)
        ]);

        return api_response(Response::HTTP_OK, 'password updated', [
            'user' => $user
        ]);
    }

    public function redirect_token_reset_password(Request $request)
    {
        $this->validate($request, [
            'token' => ['required']
        ]);

        $token = $request->token;

        $user = User::where('random_code', $token)->first();

        if (!$user) {
            return api_response(Response::HTTP_UNAUTHORIZED, 'token invalid');
        }

        return redirect(get_link_redirect_reset_password($token));
    }

    public function check_token_reset_password(Request $request)
    {
        $this->validate($request, [
            'token' => ['required']
        ]);

        $token = $request->token;

        $user = User::where('random_code', $token)->first();

        if (!$user) {
            return api_response(Response::HTTP_UNAUTHORIZED, 'token invalid');
        }

        return api_response(Response::HTTP_OK, 'token valid', ['token' => $token]);
    }

    function send_verification_change_email(Request $request)
    {
        $validator = $this->validate($request, [
            'email' => ['required', 'email', 'unique:users,username']
        ]);

        try {
            $user = auth()->user();
            $name = $user->name;
            $email = $request->email;

            $random_string = random_string(32);

            User::findOrFail($user->id)->update([
                'random_code_username2' => $random_string,
                'username2' => $email
            ]);

            Mail::send('verification_change_email', [
                'name' => $name,
                'link' => link_verification_change_email($random_string)
            ], function ($message) use ($email, $name) {
                $message->to($email, $name)->subject('Verification Change Email - Larch');
                $message->from('mainmainaja20@gmail.com', 'LARCH PROJECT');
            });

            return api_response(Response::HTTP_OK, 'success send email verification');
        } catch (\Throwable $e) {
            if (env('APP_DEBUG') == 'true' || env('APP_DEBUG')) {
                return api_response(Response::HTTP_INTERNAL_SERVER_ERROR, $e->getMessage());
            }

            return api_response(Response::HTTP_INTERNAL_SERVER_ERROR, '500 internal server error');
        }
    }

    function query_token_verification_change_email(Request $request)
    {
        $token = $request->token;

        $user = User::query()->where('random_code_username2', '=', $token)->first();

        if (!$user || $user->count() <= 0) {
            return api_response(Response::HTTP_NOT_FOUND, "token not found");
        }

        $username_old = $user->username;
        $username_new = $user->username2;

        $user->update([
            'username' => $username_new,
            'username2' => $username_old,
            'random_code_username2' => null
        ]);

        return api_response(Response::HTTP_OK, 'success verify');
    }
}
