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
    public function __construct(UserRepository $userRepository, RoleRepository $roleRepository, PermissionRepository $permissionRepository)
    {
        $this->userRepository = $userRepository;
        $this->roleRepository = $roleRepository;
        $this->permissionRepository = $permissionRepository;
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

        return api_response(Response::HTTP_OK, 'OK', [
            'user' => $user,
            'roles' => $roles,
            'has_permissions' => $this->permissionRepository->getPermissionByRoles($role_ids),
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
