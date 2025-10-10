<?php

namespace App\Repositories\Implementations;

use App\Models\Kelas;
use App\Repositories\AuthorizationRepository;
use App\Repositories\KelasRepository;
use App\Repositories\RoleRepository;

class KelasRepositoryImpl implements KelasRepository
{
    private $idmodul = 2; // ini harusnya bisa lebih dinamis ambil dari database nanti

    private AuthorizationRepository $authorizationRepository;

    /**
     * 1. HANYA BISA MELAKUKAN ACTION KEITKA USER DI BERI AKSES TERHADAP DATA TERSEBUT
     * 2. DAN JIKA DIA MEMILIKI AKSES TERHADAP SELURUH DATA MAKA DIA BISA MELAKUKAN ACTION SESUAI DENGAN PERMISSION YANG DIBERIKAN
     *    TERHADAP DATA APA SAJA
     * 3. DAN JIKA DIA MEMILIKI PERMISSION TAPI TIDAK MEMILIKI AKSES TERHADAP DATA MANAPUN MAKA DIA TIDAK BISA MENGHAPUS DATA APA PUN
     * */
    function __construct(AuthorizationRepository $authorizationRepository)
    {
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
        $this->authorizationRepository->authorize('read', $this->idmodul);

        if ($this->authorizationRepository->limitedDataAccess())
        {
            return Kelas::whereIn('id', $this->authorizationRepository->getModelIds())
                ->where('id', $id)
                ->firstOrFail();
        }

        return Kelas::findOrFail($id);
    }

    public function create(array $data): Kelas
    {
        $this->authorizationRepository->authorize('create', $this->idmodul);
        return Kelas::create($data);
    }

    public function update($id, array $data): Kelas
    {
        $this->authorizationRepository->authorize('update', $this->idmodul);

        if ($this->authorizationRepository->limitedDataAccess())
        {
            $kelas = Kelas::whereIn('id', $this->authorizationRepository->getModelIds())
                ->where('id', $id)
                ->firstOrFail();
            $kelas->update($data);
            return $kelas;
        }

        $kelas = Kelas::findOrFail($id);
        $kelas->update($data);
        return $kelas;
    }

    public function delete($id): bool
    {
        $this->authorizationRepository->authorize('delete', $this->idmodul);

        if ($this->authorizationRepository->limitedDataAccess())
        {
            $kelas = Kelas::whereIn('id', $this->authorizationRepository->getModelIds())
                ->where('id', $id)
                ->firstOrFail();
            return $kelas->delete();
        }

        $kelas = Kelas::findOrFail($id);
        return $kelas->delete();
    }

    function getAuthorizationRepository(): AuthorizationRepository
    {
        return $this->authorizationRepository;
    }

    function getIdModul(): int
    {
        return $this->idmodul;
    }
}
