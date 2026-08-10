# Sistem Persetujuan Pembukaan Akses Aplikasi

Aplikasi web (Laravel 12) untuk mengelola **pengajuan pembukaan akses aplikasi** dengan alur persetujuan berjenjang: pemohon (**User**) mengajukan akses, lalu disetujui oleh **Atasan**, dan disetujui final oleh **Direktur**. Dilengkapi manajemen aplikasi/sub-aplikasi oleh **Admin**, pengaturan **kop surat**, serta dokumen **PDF** resmi dengan barcode tanda tangan hasil persetujuan.

---

## Persyaratan Sistem (sebelum dijalankan)

| Kebutuhan | Versi / Keterangan |
|---|---|
| PHP | **8.2** (disarankan pakai XAMPP: `C:\xampp\php`) |
| MySQL | **8.0** (bukan MariaDB XAMPP; contoh koneksi `127.0.0.1:3306`) |
| Composer | 2.x |
| Node.js + npm | optional, hanya untuk build aset frontend (Vite) |
| Ekstensi PHP | `gd`, `fileinfo`, `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml` |

> **PENTING — Ekstensi GD.** Dokumen PDF (dompdf) mewajibkan ekstensi **GD** untuk menyisipkan gambar (barcode tanda tangan & logo). Tanpa GD, generate PDF error *"The PHP GD extension is required"*. Aktifkan di `php.ini`:
> ```ini
> extension=gd
> ```

---

## Instalasi / Setup

1. **Kloning & masuk folder**
   ```bash
   git clone <url-repo> approve && cd approve
   ```

2. **Install dependensi PHP**
   ```bash
   composer install
   ```

3. **Buat file `.env`** (salin dari contoh) lalu atur kredensial database
   ```bash
   cp .env.example .env
   ```
   Sesuaikan di `.env`:
   ```ini
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=approve
   DB_USERNAME=root
   DB_PASSWORD=1234
   ```

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Migrasi + seed** (membuat tabel, 5 akun demo, contoh aplikasi, dan pengaturan kop surat)
   ```bash
   php artisan migrate --seed
   ```
   Untuk reset ruang uji:
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Buat symlink storage** (agar logo kop surat & barcode dapat diakses web)
   ```bash
   php artisan storage:link
   ```

7. **(Opsional) Install & build aset frontend**
   ```bash
   npm install
   npm run build        # atau npm run dev selama pengembangan
   ```

---

## Menjalankan Aplikasi

```bash
php artisan serve
```

Buka **http://127.0.0.1:8000** di browser, lalu login dengan salah satu akun demo.

> Jika aset CSS/JS terlihat kuno setelah update kode, pastikan cache view/asset dibersihkan:
> ```bash
> php artisan view:cache
> php artisan config:clear
> ```

---

## Akun Demo

Semua akun berpassword: **`password`**

| Email | Peran | Fungsi |
|---|---|---|
| `admin@approve.test` | Admin | Kelola aplikasi & kop surat |
| `direktur@approve.test` | Direktur | Persetujuan final |
| `atasan@approve.test` | Atasan | Persetujuan tingkat atasan |
| `atasan2@approve.test` | Atasan | Atasan kedua (uji multi-atasan) |
| `user@approve.test` | User | Pemohon akses |

---

## Cara Penggunaan per Peran

### 1. User (Pemohon)
1. Login → **lengkapi profil dulu** (menu *Profil*: No. KTP/NIK, NIP, jabatan, departemen, dll). Tanpa profil lengkap, Anda dipaksa kembali ke halaman profil saat membuat pengajuan.
2. Menu *Pengajuan* → **Buat Pengajuan**:
   - centang sub-aplikasi yang diinginkan (dikelompokkan per aplikasi, ada tombol *pilih semua* per aplikasi);
   - pilih **satu atau lebih Atasan** penyetuju (dari daftar ber-peran `atasan`);
   - kirim.
3. Pantau status di menu *Pengajuan*. Pengajuan baru berstatus **Menunggu**.
4. Jika semua atasan & direktur menyetujui (status **Disetujui**), tombol **Lihat Dokumen PDF** tersedia → unduh dokumen resmi berisi kop surat, data pemohon, daftar menu yang disetujui, dan barcode tanda tangan para penyetuju.

### 2. Atasan
1. Halaman beranda menampilkan daftar pengajuan yang **menunggu tindakan Anda** (hanya yang berstatus `pending`).
2. Klik pengajuan → pilih:
   - **Setujui** → **wajib upload gambar barcode** (tanda tangan elektronik) — tanpa barcode, persetujuan ditolak sistem;
   - **Tolak** → catatan bersifat **opsional**; menolak sepihak **membatalkan seluruh pengajuan** (*reject 1 = cancel all*).
3. Pengajuan baru lanjut ke direktur ketika **semua** atasan yang dipilih telah menyetujui.

### 3. Direktur
1. Lihat pengajuan berstatus **Menunggu direksi** (semua atasan sudah setuju).
2. **Setujui** (wajib upload barcode) → status **Disetujui** (final), atau **Tolak** (opsional catatan) → seluruh pengajuan batal.

### 4. Admin
- Kelola **Aplikasi & Sub-Aplikasi**: `apps/*` (tambah/edit/hapus) — data ini muncul sebagai pilihan menu pada form pengajuan.
- Atur **Kop Surat**: menu *Kop Surat* → instansi, alamat, telepon, email, website, kota, dan **logo** (dipakai di kop dokumen PDF).

---

## Alur Status Pengajuan

```
pending  ──(semua atasan setuju)──►  awaiting_direksi
   │                                      │
   └──(ada atasan menolak)──► rejected    ├──(direktur setuju)──► approved
                                          └──(direktur menolak)──► rejected
```

Keterangan:
- **pending** — Menunggu persetujuan atasan
- **awaiting_direksi** — Disetujui semua atasan, menunggu direktur
- **approved** — Disetujui final (satu-satunya status saat dokumen PDF bisa dilihat)
- **rejected** — Ditolak (salah satu penyetuju menolak = seluruh pengajuan batal)

---

## REST API (opsional)

API di-prefix `api/v1` (auth token **Sanctum**). Login dulu untuk mendapatkan token:

```http
POST /api/v1/login
Content-Type: application/json
{ "email": "user@approve.test", "password": "password" }
```

→ respons: `{ "token": "...", "user": { ... } }`. Gunakan pada header berikut untuk endpoint lain:

```
Authorization: Bearer <token>
Accept: application/json
```

Endpoint utama:

| Method | Endpoint | Akses |
|---|---|---|
| POST | `/api/v1/login` | publik |
| GET | `/api/v1/me` | auth |
| GET / PUT | `/api/v1/profile` | auth |
| GET / POST | `/api/v1/admin/apps`, `/api/v1/admin/apps/{app}/sub-apps` | admin |
| GET / POST | `/api/v1/admin/kop-surat` | admin |
| GET / POST | `/api/v1/user/pengajuans` | user |
| GET | `/api/v1/user/pengajuans/{id}/dokumen` | user (owner) / admin |
| GET | `/api/v1/atasan/pengajuans`, POST `/api/v1/atasan/pengajuans/{id}/approve` | atasan |
| GET | `/api/v1/direktur/pengajuans`, POST `/api/v1/direktur/pengajuans/{id}/approve` | direktur |

Dokumen endpoint jeda saat status bukan `approved` (respons 403).

---

## Menjalankan Pengujian

```bash
php artisan test
```

Pengujian memakai SQLite in-memory (tidak menyentuh database MySQL) dan mencakup alur multi-atasan, penolakan (catatan opsional), serta validasi **barcode wajib saat approve**.

---

## Catatan Penting

- **Barcode wajib** saat menyetujui (baik atasan maupun direktur). Upload hanya dipakai pada tindakan *setujui*, bukan *tolak*.
- **PDF memerlukan ekstensi GD** — lihat bagian *Persyaratan Sistem*.
- Dokumen PDF hanya dapat diakses pada status **approved**.
- Akses halaman dibatasi per peran via middleware **`role:`** (`bootstrap/app.php`, `EnsureRole`).