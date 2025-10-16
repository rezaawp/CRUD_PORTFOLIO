<?php

namespace App\Http\Controllers\V1\MasterData;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use App\Repositories\SiswaRepository;
use App\Repositories\AuthorizationRepository;
use App\Repositories\KelasRepository;
use Illuminate\Http\Response;

class SiswaController extends Controller
{
    protected SiswaRepository $siswaRepository;
    protected AuthorizationRepository $authorizationRepository;
    protected KelasRepository $kelasRepository;
    private $idmodul = 1; // id modul siswa, sesuaikan jika perlu

    public function __construct(
        SiswaRepository $siswaRepository,
        KelasRepository $kelasRepository
    ) {
        $this->siswaRepository = $siswaRepository;
        $this->authorizationRepository = $this->siswaRepository->getAuthorizationRepository();
        $this->kelasRepository = $kelasRepository;
    }

    public function index(Request $request)
    {
        $this->authorizationRepository->authorize('read', $this->idmodul);

        $filters = $request->only(['nama', 'nis']);

        $this->kelasRepository->getAuthorizationRepository()->authorize('read', $this->kelasRepository->getIdModul());

        if ($this->kelasRepository->getAuthorizationRepository()->limitedDataAccess()) {
            $filters['kelas_id'] = $this->kelasRepository->getAuthorizationRepository()->getModelIds();
        }

        if ($this->authorizationRepository->limitedDataAccess()) {
            $filters['ids'] = $this->authorizationRepository->getModelIds();
        }

        $siswa = new Siswa();
        $siswa->forceFill($filters);

        $data = $this->siswaRepository->findAll($siswa);
        return api_response(Response::HTTP_OK, 'Data siswa berhasil diambil', $data);
    }

    public function show($id)
    {
        $this->authorizationRepository->authorize('read', $this->idmodul);

        $filters = [];
        if ($this->authorizationRepository->limitedDataAccess()) {
            $filters['ids'] = $this->authorizationRepository->getModelIds();
        }

        $siswa = new Siswa();
        $siswa->forceFill($filters);

        $siswa = $this->siswaRepository->findById($id, $siswa);
        return api_response(Response::HTTP_OK, 'Detail siswa', $siswa);
    }

    public function store(Request $request)
    {
        $this->authorizationRepository->authorize('create', $this->idmodul);

        $validated = $this->validate($request, [
            'nama' => 'required|string|max:100',
            'nis' => 'required|string|max:20|unique:siswa,nis',
            'alamat' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'kelas_id' => 'nullable|integer',
        ]);

        $this->kelasValidation($validated);

        $siswa = $this->siswaRepository->create($validated);
        return api_response(Response::HTTP_CREATED, 'Siswa berhasil ditambahkan', $siswa);
    }

    private function kelasAuthorization(): AuthorizationRepository {
        return $this->kelasRepository->getAuthorizationRepository();
    }

    function kelasValidation($data)
    {
        if (!empty($data['kelas_id'])) {
            $this->kelasAuthorization()->authorize('read', $this->kelasRepository->getIdModul());
            if ($this->kelasAuthorization()->limitedDataAccess())
            {
                if (!in_array($data['kelas_id'], $this->kelasAuthorization()->getModelIds())) {
                    throw new \Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException('Unauthorized kelas_id');
                }
            }
        }
    }

    public function update(Request $request, $id)
    {
        $this->authorizationRepository->authorize('update', $this->idmodul);

        $validated = $this->validate($request ,[
            'nama' => 'sometimes|required|string|max:100',
            'nis' => 'sometimes|required|string|max:20|unique:siswa,nis,' . $id,
            'alamat' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'kelas_id' => 'nullable|integer',
        ]);

        if ($this->authorizationRepository->limitedDataAccess()) {
            $validated['ids'] = $this->authorizationRepository->getModelIds();
        }

        $siswaModel = new Siswa();
        $siswaModel->forceFill($validated);
        $this->kelasValidation($validated);

        $siswa = $this->siswaRepository->update($id, $validated, $siswaModel);
        return api_response(Response::HTTP_OK, 'Siswa berhasil diupdate', $siswa);
    }

    public function destroy($id)
    {
        $this->authorizationRepository->authorize('delete', $this->idmodul);

        $filters = [];
        if ($this->authorizationRepository->limitedDataAccess()) {
            $filters['ids'] = $this->authorizationRepository->getModelIds();
        }

        $siswa = $this->siswaRepository->findById($id, (new Siswa));
        $dataSiswa['kelas_id'] = $siswa->kelas_id;

        $this->kelasValidation($dataSiswa);
        $siswa = new Siswa();
        $siswa->forceFill($filters);

        $this->siswaRepository->delete($id, $siswa);
        return api_response(Response::HTTP_OK, 'Siswa berhasil dihapus');
    }
}
