<?php

namespace Tests;

use App\Models\Kelas;
use App\Models\User;
use App\Repositories\KelasRepository;
use App\Repositories\RoleRepository;
use Exception;
use Illuminate\Support\Facades\DB;
use Laravel\Lumen\Testing\DatabaseMigrations;
use Laravel\Lumen\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Permission;

class SiswaTest extends TestCase
{
    public function test_get_all_siswa_limited_data_access()
    {
        $permissionName = '1__read';
        $user = \App\Models\User::find(1);
        $this->actingAs($user);

        /** @var \App\Repositories\SiswaRepository $siswaRepository */
        $siswaRepository = app(\App\Repositories\SiswaRepository::class);
        /** @var \App\Repositories\RoleRepository $roleRepository */
        $roleRepository = app(\App\Repositories\RoleRepository::class);
        /** @var \App\Repositories\KelasRepository $kelasRepository */
        $kelasRepository = app(\App\Repositories\KelasRepository::class);

        // Pastikan permission sudah ada
        $roleId = $user->roles->first()->id ?? 1;
        if (!$roleRepository->userHasPermission($permissionName)) {
            $roleRepository->givePermissions($roleId, $permissionName);
        }

        // Buat dua kelas dan dua siswa
        $kelasA = $kelasRepository->create(['nama_kelas' => 'Kelas A', 'wali_kelas' => 'Wali A']);
        $kelasB = $kelasRepository->create(['nama_kelas' => 'Kelas B', 'wali_kelas' => 'Wali B']);
        $siswaA = $siswaRepository->create(['nama' => 'Siswa A', 'nis' => '1001', 'kelas_id' => $kelasA->id]);
        $siswaB = $siswaRepository->create(['nama' => 'Siswa B', 'nis' => '1002', 'kelas_id' => $kelasB->id]);

        // Berikan akses terbatas hanya ke kelasA
        $kelasRepository->getAuthorizationRepository()->addDataAccess([$kelasA->id]);

        // Lakukan request GET
        $this->get('/api/v1/siswa');

        // Assert response
        $this->response->assertStatus(200);
        $json = $this->response->json();
        $this->assertArrayHasKey('data', $json);
        $this->assertIsArray($json['data']);

        // Pastikan hanya siswa dari kelasA yang muncul
        foreach ($json['data']['data'] as $siswa) {
            $this->assertEquals($kelasA->id, $siswa['kelas_id']);
        }

        // Cleanup
        $siswaA->delete();
        $siswaB->delete();
        $kelasA->delete();
        $kelasB->delete();
        $roleRepository->removePermissiomFromRole($roleId, $permissionName);

        echo "\n ✅ Hanya siswa dengan kelas_id {$kelasA->id} yang muncul (limited data access)";
    }

    public function test_store_siswa_with_permission()
    {
        DB::beginTransaction();
        try {
            $permissionName = '1__create';
            $user = \App\Models\User::find(1);
            $this->actingAs($user);

            /** @var \App\Repositories\SiswaRepository $siswaRepository */
            $siswaRepository = app(\App\Repositories\SiswaRepository::class);
            /** @var \App\Repositories\RoleRepository $roleRepository */
            $roleRepository = app(\App\Repositories\RoleRepository::class);
            /** @var \App\Repositories\KelasRepository $kelasRepository */
            $kelasRepository = app(\App\Repositories\KelasRepository::class);

            // Pastikan permission sudah ada
            $roleId = $user->roles->first()->id ?? 1;
            if (!$roleRepository->userHasPermission($permissionName)) {
                $roleRepository->givePermissions($roleId, $permissionName);
            }

            // Buat kelas untuk siswa
            $kelas = $kelasRepository->create(['nama_kelas' => 'Kelas Store', 'wali_kelas' => 'Wali Store']);
            // Berikan akses ke kelas tersebut
            $kelasRepository->getAuthorizationRepository()->addDataAccess([$kelas->id]);

            // Data siswa
            $data = [
                'nama' => 'Siswa Store',
                'nis' => '2001',
                'alamat' => 'Jl. Testing',
                'tanggal_lahir' => '2000-01-01',
                'kelas_id' => $kelas->id,
            ];

            // Lakukan request POST
            $this->post('/api/v1/siswa', $data);

            // Assert response
            $this->response->assertStatus(201);
            $json = $this->response->json();
            $this->assertArrayHasKey('data', $json);
            $this->assertEquals('Siswa Store', $json['data']['nama']);
            $this->assertEquals('2001', $json['data']['nis']);
            $this->assertEquals($kelas->id, $json['data']['kelas_id']);

            // Cleanup
            $siswaRepository->delete($json['data']['id'], new \App\Models\Siswa());
            $kelasRepository->delete($kelas->id, new \App\Models\Kelas());
            $roleRepository->removePermissiomFromRole($roleId, $permissionName);

            echo "\n ✅ Berhasil menambah siswa baru dengan id: " . $json['data']['id'];
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
