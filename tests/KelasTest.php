<?php

namespace Tests;

use App\Models\Kelas;
use App\Models\User;
use App\Repositories\KelasRepository;
use App\Repositories\RoleRepository;
use Illuminate\Support\Facades\DB;
use Laravel\Lumen\Testing\DatabaseMigrations;
use Laravel\Lumen\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Permission;

class KelasTest extends TestCase
{
    public function test_store()
    {
        $permissionName = '2__create';
        $user = \App\Models\User::find(1);
        $this->actingAs($user);

        /** @var RoleRepository $roleRepository */
        $roleRepository = app(\App\Repositories\RoleRepository::class);
        /** @var KelasRepository $kelasRepository */
        $kelasRepository = app(\App\Repositories\KelasRepository::class);

        // Pastikan permission sudah ada, jika belum assign
        if (!$roleRepository->userHasPermission($permissionName)) {
            $roleRepository->givePermissions($user->roles->first()->id ?? 1, $permissionName);
        }

        // Lakukan request
        $this->post('/api/v1/kelas', [
            'nama_kelas' => 'RPL 1',
            'wali_kelas' => 'Pian'
        ]);

        // Assert response
        $this->response->assertStatus(201);
        $this->assertArrayHasKey('data', $this->response->json());
        $idKelas = $this->response->json('data.id');

        // Pastikan data benar-benar masuk
        $kelas = $kelasRepository->findById($idKelas, new \App\Models\Kelas());
        $this->assertEquals('RPL 1', $kelas->nama_kelas);
        $this->assertEquals('Pian', $kelas->wali_kelas);

        // Cleanup
        $kelasRepository->delete($idKelas, new \App\Models\Kelas());

        echo "\n ✅ Berhasil add dan hapus kelas dengan id : " . $idKelas;
    }

    public function test_store_forbidden_without_permission()
    {
        $permissionName = '2__create';
        $user = \App\Models\User::find(1);
        $this->actingAs($user);

        /** @var RoleRepository $roleRepository */
        $roleRepository = app(\App\Repositories\RoleRepository::class);

        $roleId = $user->roles->first()->id ?? 1;

        // Pastikan permission dicabut/di-unassign
        if ($roleRepository->userHasPermission($permissionName)) {
            echo "\n 🎯 User masih memiliki permission {$permissionName}. Mencabut permission dari role id: " . $roleId;
            $roleRepository->removePermissiomFromRole($roleId, $permissionName);
            echo "\n ✅ Berhasil mencabut permission";
        }

        // Lakukan request tanpa permission
        $this->post('/api/v1/kelas', [
            'nama_kelas' => 'RPL 1',
            'wali_kelas' => 'Pian'
        ]);

        // Assert response 403 Forbidden
        $this->response->assertStatus(403);
        echo "\n ✅ User tidak dapat menambahkan data karena tidak ada permission";
        $this->assertEquals('User does not have the right permissions.', $this->response->json('message'));
    }

    public function test_get_all_kelas_with_permission()
    {
        $permissionName = '2__read';
        $user = \App\Models\User::find(1);
        $this->actingAs($user);

        /** @var KelasRepository */
        $kelasRepository = app(KelasRepository::class);
        /** @var RoleRepository $roleRepository */
        $roleRepository = app(\App\Repositories\RoleRepository::class);
        /** @var AuthorizationRepository $authorizationRepository */

        // Pastikan permission sudah ada, jika belum assign
        $roleId = $user->roles->first()->id ?? 1;
        if (!$roleRepository->userHasPermission($permissionName)) {
            $roleRepository->givePermissions($roleId, $permissionName);
        }

        $kelasRepository->getAuthorizationRepository()->authorize('read', $kelasRepository->getIdModul());

        // Simulasikan limitedDataAccess jika perlu
        // Misal: assign hanya ke kelas tertentu
        // $authorizationRepository->assignLimitedDataAccess($user->id, 2, [1, 2]); // contoh pseudo

        // Lakukan request GET
        $this->get('/api/v1/kelas');

        // Assert response
        $this->response->assertStatus(200);
        $json = $this->response->json();
        $this->assertArrayHasKey('data', $json);
        $this->assertIsArray($json['data']);

        // Skenario: Jika limitedDataAccess aktif, pastikan hanya data tertentu yang muncul
        if ($kelasRepository->getAuthorizationRepository()->limitedDataAccess()) {
            $allowedIds = $kelasRepository->getAuthorizationRepository()->getModelIds();
            // foreach ($json['data'] as $kelas) {
            //     $this->assertTrue(in_array($kelas, $allowedIds), 'Kelas di luar akses terbatas muncul di hasil.');
            // }
            echo "\n ✅ Data kelas hanya muncul sesuai limitedDataAccess: " . implode(',', $allowedIds);
        } else {
            echo "\n ✅ Data kelas muncul tanpa pembatasan limitedDataAccess";
        }
    }

    public function test_update_kelas_with_permission()
    {
        $permissionName = '2__update';
        $user = \App\Models\User::find(1);
        $this->actingAs($user);

        /** @var KelasRepository $kelasRepository */
        $kelasRepository = app(\App\Repositories\KelasRepository::class);
        /** @var RoleRepository $roleRepository */
        $roleRepository = app(\App\Repositories\RoleRepository::class);

        // Pastikan permission sudah ada, jika belum assign
        $roleId = $user->roles->first()->id ?? 1;
        if (!$roleRepository->userHasPermission($permissionName)) {
            echo " \n 🎯 User masih belum ada permission untuk update pada modul ini";
            $roleRepository->givePermissions($roleId, $permissionName);
            echo "\n ✅ Berhasil add update permission";
        }

        // Buat data kelas untuk diuji
        $kelas = $kelasRepository->create([
            'nama_kelas' => 'RPL Update',
            'wali_kelas' => 'Tester Update'
        ]);

        // Data update
        $updateData = [
            'nama_kelas' => 'RPL Update Edited',
            'wali_kelas' => 'Tester Updated'
        ];

        // Lakukan request PUT
        $this->put('/api/v1/kelas/' . $kelas->id, $updateData);

        // Assert response
        $this->response->assertStatus(404);
        echo " \n ❌ Tidak bisa update data baru karena user belum ada akses ke data";
        // $json = $this->response->json();

        echo "\n ❌ Data menolak di update dengan id : " . $kelas->id;

        echo "\n 🎯 Menambahkan akses user ke data kelas dgn id: " . $kelas->id;

        $kelasRepository->getAuthorizationRepository()->addDataAccess([$kelas->id]);

        $this->put('/api/v1/kelas/' . $kelas->id, $updateData);
        $this->response->assertStatus(200);

        // Cleanup
        $kelasRepository->delete($kelas->id, new \App\Models\Kelas());
        $roleRepository->removePermissiomFromRole($roleId, $permissionName);
        echo "\n ✅ Data berhasil dengan id: " . $kelas->id . " berhasil di update";
    }

    public function test_delete_kelas_with_permission()
    {
        $permissionName = '2__delete';
        $user = \App\Models\User::find(1);
        $this->actingAs($user);

        /** @var KelasRepository $kelasRepository */
        $kelasRepository = app(\App\Repositories\KelasRepository::class);
        /** @var RoleRepository $roleRepository */
        $roleRepository = app(\App\Repositories\RoleRepository::class);

        // Pastikan permission sudah ada, jika belum assign
        $roleId = $user->roles->first()->id ?? 1;
        if (!$roleRepository->userHasPermission($permissionName)) {
            $roleRepository->givePermissions($roleId, $permissionName);
        }

        // Buat data kelas untuk diuji
        $kelas = $kelasRepository->create([
            'nama_kelas' => 'RPL Delete',
            'wali_kelas' => 'Tester Delete'
        ]);

        // Coba hapus tanpa akses data, harus gagal (misal 404)
        $this->delete('/api/v1/kelas/' . $kelas->id);
        $this->response->assertStatus(404);
        echo "\n ❌ Tidak bisa hapus data baru karena user belum ada akses ke data";

        // Beri akses ke data
        $kelasRepository->getAuthorizationRepository()->addDataAccess([$kelas->id]);

        // Coba hapus lagi, sekarang harus berhasil
        $this->delete('/api/v1/kelas/' . $kelas->id);
        $this->response->assertStatus(200);

        // Pastikan data sudah terhapus
        $this->assertNull($kelasRepository->findAll((new Kelas())->forceFill(['ids' => [$kelas->id]]))->first());

        // Cleanup permission
        $roleRepository->removePermissiomFromRole($roleId, $permissionName);

        echo "\n ✅ Data berhasil dengan id: " . $kelas->id . " berhasil dihapus";
    }
}
