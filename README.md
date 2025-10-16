# CRUD_PORTFOLIO

## Deskripsi
CRUD_PORTFOLIO adalah aplikasi backend berbasis **Laravel Lumen** yang menyediakan API untuk manajemen data master seperti **Siswa** dan **Kelas** dengan sistem otorisasi berbasis role & permission.

---

## Struktur Direktori Utama

```
├── app/
│   ├── Http/
│   │   └── Controllers/         # Controller API (V1, MasterData, dsb)
│   ├── Models/                  # Model Eloquent (Siswa, Kelas, User, dsb)
│   ├── Repositories/            # Interface & Implementasi repository
│   │   ├── Implementations/
│   │   └── (interface files)
│   └── helpers.php              # Helper global (api_response, dsb)
├── routes/
│   └── web.php                  # Definisi semua endpoint API
├── tests/
│   └── (unit & feature tests)
├── database/
│   └── migrations/              # File migrasi tabel
├── .env                         # Konfigurasi environment
├── README.md                    # Dokumentasi ini
```

---

## Arsitektur & Konsep

- **Repository Pattern:**  
  Semua query database di-handle oleh repository, controller hanya untuk logic dan validasi.
- **Authorization Layer:**  
  Otorisasi berbasis role & permission, dengan pembatasan data (limited/full access) per modul.
- **Modular Controller:**  
  Setiap resource (Siswa, Kelas, dsb) punya controller sendiri di namespace `V1\MasterData`.
- **Helper Response:**  
  Semua response API menggunakan helper `api_response()` agar konsisten.

---

## Contoh Alur API

1. **Autentikasi:**  
   Endpoint login/register di `/api/v1/user`.
2. **Authorization:**  
   Setiap endpoint CRUD dicek permission-nya sebelum query data.
3. **CRUD Master Data:**  
   - Siswa: `/api/v1/siswa`
   - Kelas: `/api/v1/kelas`
4. **Role & Permission:**  
   - Role: `/api/v1/role`
   - Permission: `/api/v1/role/permissions`

---

## Contoh Endpoint

| Method | Endpoint             | Keterangan           |
|--------|----------------------|----------------------|
| GET    | /api/v1/kelas        | List semua kelas     |
| GET    | /api/v1/kelas/{id}   | Detail kelas         |
| POST   | /api/v1/kelas        | Tambah kelas         |
| PUT    | /api/v1/kelas/{id}   | Update kelas         |
| DELETE | /api/v1/kelas/{id}   | Hapus kelas          |

---

## Testing

- Semua fitur utama memiliki unit test di folder `tests/`.
- Jalankan seluruh test dengan:
  ```
  ./vendor/bin/phpunit
  ```

---

## Kontribusi

1. Fork & clone repo ini.
2. Buat branch baru untuk fitur/bugfix.
3. Pull request ke branch utama.

---

## Catatan

- Pastikan sudah menjalankan migrasi database sebelum menjalankan aplikasi.
- Untuk pengaturan permission dan role, cek file repository terkait di `app/Repositories/`.
