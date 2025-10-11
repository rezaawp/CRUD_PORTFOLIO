<?php

namespace App\Http\Controllers\V1\MasterData;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\KelasRepository;
use App\Repositories\AuthorizationRepository;
use Illuminate\Http\Response;

class KelasController extends Controller
{
    private $idmodul = 2; // idmodul untuk kelas, sesuaikan jika perlu
    protected $kelasRepository;
    protected $authorizationRepository;

    public function __construct(KelasRepository $kelasRepository, AuthorizationRepository $authorizationRepository)
    {
        $this->kelasRepository = $kelasRepository;
        $this->authorizationRepository = $authorizationRepository;
    }

    public function index(Request $request)
    {
        $this->authorizationRepository->authorize('read', $this->idmodul);

        $filters = $request->only(['nama_kelas', 'wali_kelas']);
        if ($this->authorizationRepository->limitedDataAccess()) {
            $filters['model_ids'] = $this->authorizationRepository->getModelIds();
        }

        $data = $this->kelasRepository->findAll($filters);
        return api_response(Response::HTTP_OK, 'Data kelas berhasil diambil', $data);
    }

    public function show($id)
    {
        $this->authorizationRepository->authorize('read', $this->idmodul);

        $modelIds = null;
        if ($this->authorizationRepository->limitedDataAccess()) {
            $modelIds = $this->authorizationRepository->getModelIds();
        }

        $kelas = $this->kelasRepository->findById($id, $modelIds);
        return api_response(Response::HTTP_OK, 'Detail kelas', $kelas);
    }

    public function store(Request $request)
    {
        $this->authorizationRepository->authorize('create', $this->idmodul);

        $validated = $this->validate($request, [
            'nama_kelas' => 'required|string|max:100',
            'wali_kelas' => 'nullable|string|max:100',
        ]);
        $kelas = $this->kelasRepository->create($validated);
        return api_response(Response::HTTP_CREATED, 'Kelas berhasil ditambahkan', $kelas);
    }

    public function update(Request $request, $id)
    {
        $this->authorizationRepository->authorize('update', $this->idmodul);

        $modelIds = null;
        if ($this->authorizationRepository->limitedDataAccess()) {
            $modelIds = $this->authorizationRepository->getModelIds();
        }

        $validated = $this->validate($request, [
            'nama_kelas' => 'sometimes|required|string|max:100',
            'wali_kelas' => 'nullable|string|max:100',
        ]);
        $kelas = $this->kelasRepository->update($id, $validated, $modelIds);
        return api_response(Response::HTTP_OK, 'Kelas berhasil diupdate', $kelas);
    }

    public function destroy($id)
    {
        $this->authorizationRepository->authorize('delete', $this->idmodul);

        $modelIds = null;
        if ($this->authorizationRepository->limitedDataAccess()) {
            $modelIds = $this->authorizationRepository->getModelIds();
        }

        $this->kelasRepository->delete($id, $modelIds);
        return api_response(Response::HTTP_OK, 'Kelas berhasil dihapus');
    }
}
