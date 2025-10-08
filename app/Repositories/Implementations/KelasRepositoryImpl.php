<?php

namespace App\Repositories\Implementations;

use App\Models\Kelas;
use App\Repositories\KelasRepository;

class KelasRepositoryImpl implements KelasRepository
{
    public function findAll($filters = [])
    {
        $query = Kelas::query();

        if (!empty($filters['nama_kelas'])) {
            $query->where('nama_kelas', 'like', '%' . $filters['nama_kelas'] . '%');
        }
        if (!empty($filters['wali_kelas'])) {
            $query->where('wali_kelas', 'like', '%' . $filters['wali_kelas'] . '%');
        }

        return $query->paginate(10);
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
