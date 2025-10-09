<?php

namespace App\Http\Controllers\V1\MasterData;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\KelasRepository;
use Illuminate\Http\Response;

class KelasController extends Controller
{
    private $idmodul = 1;
    protected $kelasRepository;

    public function __construct(KelasRepository $kelasRepository)
    {
        $this->kelasRepository = $kelasRepository;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['nama_kelas', 'wali_kelas']);
        $data = $this->kelasRepository->findAll($filters);
        return api_response(Response::HTTP_OK, 'Data kelas berhasil diambil', $data);
    }

    public function show($id)
    {
        $kelas = $this->kelasRepository->findById($id);
        return api_response(Response::HTTP_OK, 'Detail kelas', $kelas);
    }

    public function store(Request $request)
    {
        $validated = $this->validate($request, [
            'nama_kelas' => 'required|string|max:100',
            'wali_kelas' => 'nullable|string|max:100',
        ]);
        $kelas = $this->kelasRepository->create($validated);
        return api_response(Response::HTTP_CREATED, 'Kelas berhasil ditambahkan', $kelas);
    }

    public function update(Request $request, $id)
    {
        $validated = $this->validate($request, [
            'nama_kelas' => 'sometimes|required|string|max:100',
            'wali_kelas' => 'nullable|string|max:100',
        ]);
        $kelas = $this->kelasRepository->update($id, $validated);
        return api_response(Response::HTTP_OK, 'Kelas berhasil diupdate', $kelas);
    }

    public function destroy($id)
    {
        $this->kelasRepository->delete($id);
        return api_response(Response::HTTP_OK, 'Kelas berhasil dihapus');
    }
}
