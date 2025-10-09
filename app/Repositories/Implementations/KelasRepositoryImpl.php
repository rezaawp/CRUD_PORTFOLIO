<?php

namespace App\Repositories\Implementations;

use App\Models\Kelas;
use App\Models\UserModuleAssignmentDetail;
use App\Models\UserModuleAssignmentHeader;
use App\Repositories\AuthorizationRepository;
use App\Repositories\KelasRepository;
use App\Repositories\RoleRepository;
use Spatie\Permission\Contracts\Permission;

class KelasRepositoryImpl implements KelasRepository
{
    private $idmodul = 2; // ini harusnya bisa lebih dinamis ambil dari database nanti

    private RoleRepository $roleRepository;
    private AuthorizationRepository $authorizationRepository;

    function __construct(RoleRepository $roleRepository, AuthorizationRepository $authorizationRepository)
    {
        $this->roleRepository = $roleRepository;
        $this->authorizationRepository = $authorizationRepository;
        $this->authorizationRepository->checkingDataAccess(Kelas::class, $this->idmodul);
    }

    public function findAll($filters = [])
    {
        $query = Kelas::query();

        $this->authorizationRepository->authorize('read', $this->idmodul);

        if ($this->authorizationRepository->limitedDataAccess())
        {
            $query->whereIn('id', $this->authorizationRepository->getModelIds());
        }

        if (!empty($filters['nama_kelas'])) {
            $query->where('nama_kelas', 'like', '%' . $filters['nama_kelas'] . '%');
        }
        if (!empty($filters['wali_kelas'])) {
            $query->where('wali_kelas', 'like', '%' . $filters['wali_kelas'] . '%');
        }

        return $query->paginate(__config('paginate_limit', 10));
    }

    public function findById($id): Kelas
    {
        return Kelas::findOrFail($id);
    }

    public function create(array $data): Kelas
    {
        return Kelas::create($data);
    }

    public function update($id, array $data): Kelas
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->update($data);
        return $kelas;
    }

    public function delete($id): bool
    {
        $kelas = Kelas::findOrFail($id);
        return $kelas->delete();
    }
}
