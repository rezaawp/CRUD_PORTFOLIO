<?php

namespace App\Repositories\Implementations;

use App\Models\Siswa;
use App\Repositories\SiswaRepository;

class SiswaRepositoryImpl implements SiswaRepository
{
    private $idmodul = 1; // ini harusnya bisa lebih dinamis ambil dari database nanti

    public function findAll($filters = [])
    {
        $query = Siswa::with('kelas'); // relasikan dengan kelas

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
