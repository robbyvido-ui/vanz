# Dokumentasi Halaman Saran & Masukan

## Ringkasan
Halaman Saran adalah fitur untuk siswa dan guru menyampaikan saran dan masukan untuk perbaikan sekolah. Admin dapat membaca dan menindaklanjuti setiap saran yang diterima.

---

## Fitur Utama

### 1. Form Saran
Pengguna yang sudah login dapat mengirim saran dengan mengisi form berikut:
- **Judul Saran**: Judul singkat saran (required)
- **Kategori**: Pilih dari 4 kategori (required)
  - Fasilitas
  - Guru
  - Sistem
  - Lainnya
- **Isi Saran**: Penjelasan detail saran (required)
- **Opsi Anonim**: Checkbox untuk mengirim saran tanpa menampilkan nama pengirim

### 2. Daftar Saran
Menampilkan tabel dengan kolom:
- **No**: Nomor urut
- **Judul**: Judul saran
- **Kategori**: Kategori saran (badge biru)
- **Pengirim**: Nama pengirim atau "Anonim" jika dipilih anonim
- **Tanggal**: Tanggal dan waktu pengiriman (format: dd/mm/yyyy HH:ii)
- **Status**: Badge status saran
  - 🆕 **Baru** - Saran baru belum dibaca (background kuning)
  - 👁️ **Dibaca** - Saran sudah dibaca (background biru muda)
  - ✓ **Ditindaklanjuti** - Saran sedang/sudah ditindaklanjuti (background hijau)
- **Aksi** (admin only): Dropdown untuk mengubah status

### 3. Statistik Saran
Menampilkan 4 kartu statistik dengan gradient warna:
1. Total Saran (gradient ungu)
2. Saran Baru (gradient merah muda)
3. Sudah Dibaca (gradient biru)
4. Ditindaklanjuti (gradient hijau)

### 4. Filter Saran (Admin Only)
Admin dapat memfilter saran berdasarkan:
- **Kategori**: Pilih salah satu kategori atau semua
- **Status**: Pilih status atau semua
- Tombol **Filter** untuk menerapkan filter

---

## Struktur Database

### Tabel: `sarans`

```sql
CREATE TABLE `sarans` (
  `id` bigint unsigned AUTO_INCREMENT PRIMARY KEY,
  `user_id` bigint unsigned NOT NULL (FK ke users),
  `judul` varchar(255) NOT NULL,
  `isi` longtext NOT NULL,
  `kategori` enum('Fasilitas','Guru','Sistem','Lainnya') DEFAULT 'Lainnya',
  `is_anonymous` tinyint(1) DEFAULT 0,
  `status` enum('Baru','Dibaca','Ditindaklanjuti') DEFAULT 'Baru',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)
```

---

## File-file yang Terlibat

### Migration
- `database/migrations/2026_02_05_000004_create_sarans_table.php`
  - Membuat tabel `sarans` dengan kolom dan constraint

### Model
- `app/Models/Saran.php`
  - Properties: `$fillable`, `$casts` (is_anonymous sebagai boolean)
  - Relationship: `user()` (belongsTo User)
  - Accessor: `getPengirimAttribute()` - menampilkan "Anonim" atau nama user

### Controller
- `app/Http/Controllers/SaranController.php`
  - `index()`: Menampilkan daftar saran dengan filter (admin lihat semua, user lihat milik sendiri)
  - `store()`: Menerima dan menyimpan saran baru dengan validasi
  - `updateStatus()`: Admin hanya - mengubah status saran

### View
- `resources/views/saran/index.blade.php`
  - Form untuk mengirim saran baru
  - Daftar saran dengan tabel dan statistik
  - Filter untuk admin
  - Responsive design dengan inline CSS

### Routes
```php
Route::get('/saran', [SaranController::class, 'index'])->name('saran.index');
Route::post('/saran', [SaranController::class, 'store'])->name('saran.store')->middleware('auth');
Route::post('/saran/{id}/update-status', [SaranController::class, 'updateStatus'])->name('saran.update-status')->middleware('auth');
```

---

## Alur Penggunaan

### Untuk Siswa/Guru:
1. Login ke sistem
2. Klik menu "💡 Saran" di sidebar
3. Isi form Saran dengan:
   - Judul
   - Kategori
   - Isi saran
   - Opsi anonim (jika ingin)
4. Klik "✓ Kirim Saran"
5. Lihat daftar saran yang sudah dikirim

### Untuk Admin:
1. Login sebagai admin
2. Klik menu "💡 Saran" di sidebar
3. Gunakan filter untuk mencari saran spesifik
4. Lihat semua saran dari seluruh pengguna
5. Klik dropdown status untuk mengubah status saran
6. Status otomatis tersimpan

---

## Validasi Data

### Validasi Form (Server-side):
```php
[
    'judul' => 'required|string|max:255',
    'isi' => 'required|string',
    'kategori' => 'required|in:Fasilitas,Guru,Sistem,Lainnya',
    'is_anonymous' => 'nullable|boolean',
]
```

### Pesan Error:
- Field tidak boleh kosong
- Kategori harus salah satu dari pilihan yang valid
- Judul maksimal 255 karakter

---

## Akses Kontrol

### Siapa bisa akses halaman Saran?
- **Siswa**: Bisa melihat halaman, bisa mengirim saran sendiri, hanya lihat saran milik sendiri
- **Guru**: Bisa melihat halaman, bisa mengirim saran sendiri, hanya lihat saran milik sendiri
- **Admin**: Bisa melihat semua saran dari semua user, bisa mengubah status

### Siapa bisa ubah status?
- **Admin hanya** (di-check dengan `Auth::user()->is_admin`)

---

## Catatan Implementasi

1. **Fitur Anonim**:
   - Kolom `is_anonymous` menyimpan boolean
   - Di view, jika `is_anonymous = true`, tampilkan "Anonim"
   - User tetap ter-record dalam database, tapi tidak ditampilkan ke public

2. **Status Default**:
   - Saran baru dikirim dengan status "Baru"
   - Admin dapat mengubah menjadi "Dibaca" atau "Ditindaklanjuti"

3. **Akses User Biasa**:
   - User hanya bisa lihat saran yang mereka kirim sendiri
   - Query: `$query->where('user_id', $user->id)`

4. **Akses Admin**:
   - Admin bisa lihat semua saran
   - Bisa apply filter kategori & status

---

## Customization

### Mengubah Kategori:
Edit file:
- `database/migrations/2026_02_05_000004_create_sarans_table.php`
- `app/Http/Controllers/SaranController.php` (line dengan enum)
- `resources/views/saran/index.blade.php` (form select)

### Mengubah Status:
Edit enum di migration dan controller

### Styling:
Semua styling menggunakan inline CSS di `resources/views/saran/index.blade.php`
Ganti warna di bagian gradient atau background-color sesuai kebutuhan

---

## Testing Checklist

- [ ] Login sebagai siswa
- [ ] Buka halaman Saran
- [ ] Isi form dan kirim saran normal
- [ ] Kirim saran dengan opsi anonim
- [ ] Verifikasi saran muncul di tabel
- [ ] Login sebagai admin
- [ ] Lihat semua saran dari semua user
- [ ] Filter saran berdasarkan kategori
- [ ] Filter saran berdasarkan status
- [ ] Ubah status saran menggunakan dropdown
- [ ] Verifikasi status berubah di tabel
- [ ] Logout dan login ulang, verifikasi data tetap ada

---

## Error Handling

Jika tabel `sarans` belum dibuat:
- Akan muncul pesan error: "Tabel saran belum dibuat. Jalankan: php artisan migrate"
- Solusi: Jalankan migration atau gunakan phpmyadmin untuk execute SQL

---

## Environment Requirements

- PHP 8.2+
- Laravel 12
- MySQL
- User harus sudah login (untuk mengirim saran)
- Admin user memerlukan `is_admin = true` di table users
