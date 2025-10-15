<?php

namespace App\Repositories\Implementations;

use App\Models\Siswa;
use App\Repositories\AuthorizationRepository;
use App\Repositories\SiswaRepository;
use Illuminate\Database\Eloquent\Model;

class SiswaRepositoryImpl implements SiswaRepository
{
    // REPOSITORY TIDAK BOLEH MEMBATASI FUNCTION KE AUTHORIZATION. TAMBAHKAN AUTHROIZATION DI CONTROLLER
    // REPOSITORY HANYA UNTUK QUERY DATA SAJA
    private $idmodul = 1; // ini harusnya bisa lebih dinamis ambil dari database nanti
    private Siswa $model;

    private AuthorizationRepository $authorizationRepository;

    function __construct(AuthorizationRepository $authorizationRepository)
    {
        $this->authorizationRepository = $authorizationRepository;
        $this->authorizationRepository->checkingDataAccess(Siswa::class, $this->idmodul);
    }

    function setModel(Model $model): void
    {
        $this->model = $model;
    }

    function getModel(): Model
    {
        return $this->model ?? new Siswa();
    }

    public function findAll(Model $model): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $this->setModel($model);
        $query = $this->getModel()->query()->with('kelas');

        $filters = $this->getModel();

        if (!empty($filters['kelas_id'])) {
            $query->whereIn('kelas_id', (array) $filters['kelas_id']);
        }
        if (!empty($filters['nama'])) {
            $query->where('nama', 'like', '%' . $filters['nama'] . '%');
        }
        if (!empty($filters['nis'])) {
            $query->where('nis', $filters['nis']);
        }
        if (!empty($filters['ids'])) {
            $query->whereIn('id', (array) $filters['id']);
        }

        return $query->paginate(__config('paginate_limit', 10));
    }

    public function findById($id, Model $model): Siswa
    {
        $this->setModel($model);
        $query = $this->getModel()->query()->with('kelas')->where('id', $id);

        $filters = $this->getModel();
        if (!empty($filters['kelas_id'])) {
            $query->whereIn('kelas_id', (array) $filters['kelas_id']);
        }
        if (!empty($filters['ids'])) {
            $query->whereIn('id', (array) $filters['id']);
        }

        return $query->firstOrFail();
    }

    public function create(array $data): Siswa
    {
        return $this->getModel()->create($data);
    }

    public function update($id, array $data, Model $model): Siswa
    {
        $this->setModel($model);
        $query = $this->getModel()->query()->where('id', $id);
        $filters = $this->getModel();

        if (!empty($filters['kelas_id'])) {
            $query->whereIn('kelas_id', (array) $filters['kelas_id']);
        }
        if (!empty($filters['ids'])) {
            $query->whereIn('id', (array) $filters['id']);
        }

        $siswa = $query->firstOrFail();
        $siswa->update($data);
        return $siswa;
    }

    public function delete($id, Model $model): bool
    {
        $this->setModel($model);
        $filters = $this->getModel();
        $query = $this->getModel()->query()->where('id', $id);

        if (!empty($filters['kelas_id'])) {
            $query->whereIn('kelas_id', (array) $filters['kelas_id']);
        }
        if (!empty($filters['ids'])) {
            $query->whereIn('id', (array) $filters['id']);
        }

        $siswa = $query->firstOrFail();
        return $siswa->delete();
    }

    function getAuthorizationRepository(): AuthorizationRepository
    {
        return $this->authorizationRepository;
    }

    function getIdModul(): int
    {
        return $this->idmodul;
    }

    function setIdModul(int $idmodul): void
    {
        $this->idmodul = $idmodul;
    }
}
