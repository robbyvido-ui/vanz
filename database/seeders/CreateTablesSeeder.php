<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CreateTablesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sarans table
        DB::statement("
            CREATE TABLE IF NOT EXISTS `sarans` (
              `id` bigint unsigned NOT NULL AUTO_INCREMENT,
              `user_id` bigint unsigned NOT NULL,
              `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
              `isi` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
              `kategori` enum('Fasilitas','Guru','Sistem','Lainnya') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Lainnya',
              `is_anonymous` tinyint(1) NOT NULL DEFAULT '0',
              `status` enum('Baru','Dibaca','Ditindaklanjuti') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Baru',
              `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              KEY `sarans_user_id_foreign` (`user_id`),
              CONSTRAINT `sarans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // Create laporans table
        DB::statement("
            CREATE TABLE IF NOT EXISTS `laporans` (
              `id` bigint unsigned NOT NULL AUTO_INCREMENT,
              `user_id` bigint unsigned NOT NULL,
              `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
              `deskripsi` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
              `jenis` enum('Kehilangan','Kerusakan','Pelanggaran','Insiden','Lainnya') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Lainnya',
              `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci,
              `file_path` varchar(255) COLLATE utf8mb4_unicode_ci,
              `status` enum('Diterima','Diverifikasi','Ditindaklanjuti','Selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Diterima',
              `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              KEY `laporans_user_id_foreign` (`user_id`),
              CONSTRAINT `laporans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        echo "Tabel sarans dan laporans berhasil dibuat!\n";
    }
}
