<?php

namespace App\Repositories\Implementations;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Repositories\AuthorizationRepository;
use App\Repositories\KelasRepository;
use App\Repositories\SiswaRepository;
use Illuminate\Support\Facades\Auth;

class SiswaRepositoryImpl implements SiswaRepository
{
    private $idmodul = 1; // ini harusnya bisa lebih dinamis ambil dari database nanti

    private AuthorizationRepository $authorizationRepository;
    private KelasRepository $kelasRepository;

    function __construct(AuthorizationRepository $authorizationRepository, KelasRepository $kelasRepository)
    {
        $this->kelasRepository = $kelasRepository;
        $this->authorizationRepository = $authorizationRepository;
        $this->authorizationRepository->checkingDataAccess(Siswa::class, $this->idmodul);
    }

    function kelasAuthorization(): AuthorizationRepository
    {
        return $this->kelasRepository->getAuthorizationRepository();
    }

    public function findAll($filters = [])
    {
        $this->authorizationRepository->authorize('read', $this->idmodul);
        $this->kelasAuthorization()->authorize('read', $this->kelasRepository->getIdModul());

        if ($this->kelasAuthorization()->limitedDataAccess())
        {
            $filters['kelas_id'] = $this->kelasAuthorization()->getModelIds();
        }

        $query = Siswa::query()->with(['kelas' => function($q) use ($filters) {
            if (!empty($filters['kelas_id'])) {
                $q->where('id', $filters['kelas_id']);
            }
        }]);

        if ($this->authorizationRepository->limitedDataAccess())
        {
            return $query->whereIn('id', $this->authorizationRepository->getModelIds());
        }

        if (!empty($filters['nama'])) {
            $query->where('nama', 'like', '%' . $filters['nama'] . '%');
        }
        if (!empty($filters['nis'])) {
            $query->where('nis', $filters['nis']);
        }
        if (!empty($filters['kelas_id'])) {
            $query->where('kelas_id', $filters['kelas_id']);
        }

        return $query->paginate(10);
    }

    public function findById($id): Siswa
    {
        return Siswa::findOrFail($id);
    }

    public function create(array $data): Siswa
    {
        return Siswa::create($data);
    }

    public function update($id, array $data): Siswa
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->update($data);
        return $siswa;
    }

    public function delete($id): bool
    {
        $siswa = Siswa::findOrFail($id);
        return $siswa->delete();
    }
}
