<?php

namespace App\Http\Controllers\V1\MasterData;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Http\Request;
use App\Repositories\KelasRepository;
use App\Repositories\AuthorizationRepository;
use Illuminate\Http\Response;

class KelasController extends Controller
{
    private $idmodul = 2; // idmodul untuk kelas, sesuaikan jika perlu
    protected KelasRepository $kelasRepository;
    protected AuthorizationRepository $authorizationRepository;

    public function __construct(KelasRepository $kelasRepository)
    {
        $this->kelasRepository = $kelasRepository;
        $this->authorizationRepository = $this->kelasRepository->getAuthorizationRepository();
        $this->kelasRepository->setIdModul($this->idmodul);
    }

    public function index(Request $request)
    {
        $this->authorizationRepository->authorize('read', $this->idmodul);

        $filters = $request->only(['nama_kelas', 'wali_kelas']);
        $kelas = new Kelas();
        $kelas->forceFill($filters);

        if ($this->authorizationRepository->limitedDataAccess()) {
            $kelas->ids = $this->authorizationRepository->getModelIds();
        }

        $data = $this->kelasRepository->findAll($kelas);
        return api_response(Response::HTTP_OK, 'Data kelas berhasil diambil', $data);
    }

    public function show($id)
    {
        $this->authorizationRepository->authorize('read', $this->idmodul);

        $kelas = new Kelas();
        if ($this->authorizationRepository->limitedDataAccess()) {
            $kelas->ids = $this->authorizationRepository->getModelIds();
        }

        $kelas = $this->kelasRepository->findById($id, $kelas);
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

        $kelas = new Kelas();
        if ($this->authorizationRepository->limitedDataAccess()) {
            $kelas->ids = $this->authorizationRepository->getModelIds();
        }

        $validated = $this->validate($request, [
            'nama_kelas' => 'sometimes|required|string|max:100',
            'wali_kelas' => 'nullable|string|max:100',
        ]);
        $kelas = $this->kelasRepository->update($id, $validated, $kelas);
        return api_response(Response::HTTP_OK, 'Kelas berhasil diupdate', $kelas);
    }

    public function destroy($id)
    {
        $this->authorizationRepository->authorize('delete', $this->idmodul);

        $kelas = new Kelas();
        if ($this->authorizationRepository->limitedDataAccess()) {
            $kelas->ids = $this->authorizationRepository->getModelIds();
        }

        $this->kelasRepository->delete($id, $kelas);
        return api_response(Response::HTTP_OK, 'Kelas berhasil dihapus');
    }
}
