<?php

use App\Constants\User\Position;

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/', function () use ($router) {
    return $router->app->version();
});

$router->group([
    'namespace' => 'V1'
], function () use ($router) {
    $router->get('reset-password', 'UserController@redirect_token_reset_password');
    $router->get('verification-change-email', 'UserController@query_token_verification_change_email');
});

$router->group([
    'namespace' => 'V1',
    'prefix' => 'api/v1'
], function () use ($router) {
    $router->get('check-token-reset-password', 'UserController@check_token_reset_password');
    $router->post('send_reset_password', 'UserController@send_reset_password');
    $router->post('reset-password', 'UserController@reset_password');
});

$router->group([
    'namespace' => 'V1',
    'prefix' => 'api/v1'
], function () use ($router) {
    $router->get('/role/permissions', 'PermissionController@index');
    $router->get('all-roles-auth', function () {
        return auth()->user()->getRoleNames();
    });
});

$router->get('/{key}/check-permission', 'RoleController@check_permission');


$router->group(['prefix' => 'api/v1', 'namespace' => 'V1'], function () use ($router) {
    // USER
    $router->get('user', 'UserController@index');
    $router->post('login', 'UserController@login');
    $router->post('register', 'UserController@register');

    $router->group(['middleware' => 'auth'], function () use ($router) {
        // ROLE && PERMISSION
        $router->get('my-roles', 'RoleController@my_roles');
        $router->group(['middleware' => 'user_role:' . Position::ADMIN, 'prefix' => 'role'], function () use ($router) {
            $router->get('/permission-active', 'PermissionController@get_all_permission_active_by_role');
            $router->post('/', 'RoleController@store');
            $router->get('/', 'RoleController@index');
            $router->get('/{id}', 'RoleController@show');
            $router->put('/{id}', 'RoleController@update');
            $router->delete('/{id}', 'RoleController@destroy');
            $router->post('/permission', 'RoleController@store_permission');
            $router->post('/give-permissions-to-role', 'RoleController@give_permission_to_role');
            $router->post('/assign-role-to-user', 'RoleController@assign_role_to_user');
            $router->get('/{id}/permissions', 'RoleController@get_all_permissions');
            $router->get('/{id}/users', "RoleController@get_all_users");
            $router->delete('/{id}/permission', 'RoleController@remove_permission');
        });

        // USER LOGIN
        $router->get('get_data', 'UserController@get_data_login');
        $router->post('change-password', 'UserController@change_password');
        $router->put('verification-email', 'UserController@send_verification_change_email');
    });
});

$router->group(['prefix' => 'api/v1', 'namespace' => 'V1\MasterData', 'middleware' => 'auth'], function () use ($router) {
    $router->get('siswa', 'SiswaController@index');        // List & filter siswa
    $router->get('siswa/{id}', 'SiswaController@show');    // Detail siswa
    $router->post('siswa', 'SiswaController@store');       // Tambah siswa
    $router->put('siswa/{id}', 'SiswaController@update');  // Update siswa
    $router->delete('siswa/{id}', 'SiswaController@destroy'); // Hapus siswa

    $router->get('kelas', 'KelasController@index');
    $router->get('kelas/{id}', 'KelasController@show');
    $router->post('kelas', 'KelasController@store');
    $router->put('kelas/{id}', 'KelasController@update');
    $router->delete('kelas/{id}', 'KelasController@destroy');
});
