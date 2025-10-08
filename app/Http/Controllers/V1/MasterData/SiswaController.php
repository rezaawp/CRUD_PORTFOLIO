<?php

namespace App\Http\Controllers\V1\MasterData;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\SiswaRepository;
use Illuminate\Http\Response;

class SiswaController extends Controller
{
    protected $siswaRepository;

    public function __construct(SiswaRepository $siswaRepository)
    {
        $this->siswaRepository = $siswaRepository;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['nama', 'nis', 'kelas_id']);
        $data = $this->siswaRepository->findAll($filters);
        return api_response(Response::HTTP_OK, 'Data siswa berhasil diambil', $data);
    }

    public function show($id)
    {
        $siswa = $this->siswaRepository->findById($id);
        return api_response(Response::HTTP_OK, 'Detail siswa', $siswa);
    }

    public function store(Request $request)
    {
        $validated = $this->validate($request, [
            'nama' => 'required|string|max:100',
            'nis' => 'required|string|max:20|unique:siswa,nis',
            'alamat' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'kelas_id' => 'nullable|integer',
        ]);
        $siswa = $this->siswaRepository->create($validated);
        return api_response(Response::HTTP_CREATED, 'Siswa berhasil ditambahkan', $siswa);
    }

    public function update(Request $request, $id)
    {
        $validated = $this->validate($request ,[
            'nama' => 'sometimes|required|string|max:100',
            'nis' => 'sometimes|required|string|max:20|unique:siswa,nis,' . $id,
            'alamat' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'kelas_id' => 'nullable|integer',
        ]);
        $siswa = $this->siswaRepository->update($id, $validated);
        return api_response(Response::HTTP_OK, 'Siswa berhasil diupdate', $siswa);
    }

    public function destroy($id)
    {
        $this->siswaRepository->delete($id);
        return api_response(Response::HTTP_OK, 'Siswa berhasil dihapus');
    }
}
