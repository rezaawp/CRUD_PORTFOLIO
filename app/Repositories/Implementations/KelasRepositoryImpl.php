<?php

namespace App\Repositories\Implementations;

use App\Models\Kelas;
use App\Repositories\AuthorizationRepository;
use App\Repositories\KelasRepository;
use Illuminate\Database\Eloquent\Model;

class KelasRepositoryImpl implements KelasRepository
{
    private $idmodul = 2; // ini harusnya bisa lebih dinamis ambil dari database nanti

    private Kelas $model;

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

    function getModel(): Kelas {
        return $this->model ?? new Kelas();
    }

    function setModel($model): void {
        $this->model = $model;
    }

    public function findAll(Model $model): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $this->setModel($model);
        $query = $this->getModel()->query();

        $filters = $this->getModel();

        if (!empty($filters->ids)) {
            $query->whereIn('id', $filters->ids);
        }

        if (!empty($filters->nama_kelas)) {
            $query->where('nama_kelas', 'like', '%' . $filters->nama_kelas . '%');
        }

        if (!empty($filters->wali_kelas)) {
            $query->where('wali_kelas', 'like', '%' . $filters->wali_kelas . '%');
        }

        return $query->paginate(__config('paginate_limit', 10));
    }

    public function findById($id, Model $model): Kelas
    {
        $this->setModel($model);
        $query = $this->getModel()->query()->where('id', $id);

        if (!empty($this->getModel()->ids)) {
            $query->whereIn('id', $this->getModel()->ids);
        }

        return $query->firstOrFail();
    }

    public function create(array $data): Kelas
    {
        return $this->getModel()->create($data);
    }

    public function update($id, array $data, Model $model): Kelas
    {
        $this->setModel($model);

        $query = $this->getModel()->query()->where('id', $id);

        if (!empty($this->getModel()->ids)) {
            $query->whereIn('id', $this->getModel()->ids);
        }

        $kelas = $query->firstOrFail();

        $kelas->update($data);
        return $kelas;
    }

    public function delete($id, Model $model): bool
    {
        $this->setModel($model);

        $query = $this->getModel()->query()->where('id', $id);

        if (!empty($this->getModel()->ids)) {
            $query->whereIn('id', $this->getModel()->ids);
        }

        $kelas = $query->firstOrFail();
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

    function setIdModul(int $idmodul): void
    {
        $this->idmodul = $idmodul;
    }
}
