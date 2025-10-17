<?php

namespace App\Http\Controllers\V1\MasterData;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Module;
use Illuminate\Http\Request;
use App\Repositories\KelasRepository;
use App\Repositories\AuthorizationRepository;
use App\Repositories\UserModulRepository;
use Illuminate\Http\Response;

class ModuleController extends Controller
{
    private $idmodul = 2; // idmodul untuk kelas, sesuaikan jika perlu
    protected UserModulRepository $userModulRepository;

    public function __construct(UserModulRepository $userModulRepository)
    {
        $this->userModulRepository = $userModulRepository;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['id', 'name', 'slug', 'parent_id']);

        $modul = new Module();
        $modul->forceFill($filters);
        $data = $this->userModulRepository->findAll($modul);
        return api_response(Response::HTTP_OK, 'Data module berhasil diambil', $data);
    }

    public function show($id)
    {
        $modul = new Module();

        $kelas = $this->userModulRepository->findById($id, $modul);
        return api_response(Response::HTTP_OK, 'Detail modul', $kelas);
    }

    public function store(Request $request)
    {
        $validated = $this->validate($request, [
            'name' => 'required|string|max:100',
            'slug' => 'nullable|string|max:100',
            'parent_id' => 'nullable|integer'
        ]);

        $kelas = $this->userModulRepository->create($validated);
        return api_response(Response::HTTP_CREATED, 'Modul berhasil ditambahkan', $kelas);
    }

    public function update(Request $request, $id)
    {
        $modul = new Module();

        $validated = $this->validate($request, [
            'name' => 'required|string|max:100',
            'slug' => 'nullable|string|max:100',
            'parent_id' => 'nullable|integer'
        ]);

        $modulData = $this->userModulRepository->update($id, $validated, $modul);
        return api_response(Response::HTTP_OK, 'Modul berhasil diupdate', $modulData);
    }

    public function destroy($id)
    {
        $kelas = new Module();

        $this->userModulRepository->delete($id, $kelas);
        return api_response(Response::HTTP_OK, 'Modul berhasil dihapus');
    }
}
