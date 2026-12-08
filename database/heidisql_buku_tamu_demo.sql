-- Data berikut sepenuhnya fiktif dan hanya untuk pengujian.
-- Jalankan skrip ini satu kali melalui tab query baru di HeidiSQL.
CREATE DATABASE IF NOT EXISTS buku_tamu
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE buku_tamu;

CREATE TABLE IF NOT EXISTS buku_tamu (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(150) NOT NULL,
    instansi VARCHAR(150) NOT NULL,
    nomor_hp VARCHAR(30) NOT NULL,
    keperluan TEXT NOT NULL,
    bertemu_dengan VARCHAR(150) NOT NULL,
    tanggal_kunjungan DATE NOT NULL,
    waktu_kunjungan TIME NOT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    INDEX buku_tamu_tanggal_kunjungan_index (tanggal_kunjungan)
);

INSERT INTO buku_tamu (
    nama_lengkap,
    instansi,
    nomor_hp,
    keperluan,
    bertemu_dengan,
    tanggal_kunjungan,
    waktu_kunjungan,
    created_at,
    updated_at
)
WITH RECURSIVE nomor_uji (nomor) AS (
    SELECT 1
    UNION ALL
    SELECT nomor + 1
    FROM nomor_uji
    WHERE nomor < 100
)
SELECT
    CONCAT('DATA UJI #', LPAD(nomor, 3, '0')),
    CONCAT('DATA UJI - Instansi Simulasi #', LPAD(nomor, 3, '0')),
    CONCAT('000000', LPAD(nomor, 5, '0')),
    CASE MOD(nomor, 8)
        WHEN 0 THEN 'DATA UJI - Simulasi pertemuan investasi (fiktif)'
        WHEN 1 THEN 'DATA UJI - Simulasi konsultasi kerja sama (fiktif)'
        WHEN 2 THEN 'DATA UJI - Simulasi presentasi produk (fiktif)'
        WHEN 3 THEN 'DATA UJI - Simulasi penjadwalan rapat (fiktif)'
        WHEN 4 THEN 'DATA UJI - Simulasi pengiriman dokumen (fiktif)'
        WHEN 5 THEN 'DATA UJI - Simulasi konsultasi layanan (fiktif)'
        WHEN 6 THEN 'DATA UJI - Simulasi tindak lanjut proyek (fiktif)'
        ELSE 'DATA UJI - Simulasi kunjungan kantor (fiktif)'
    END,
    CONCAT('DATA UJI - Staf Simulasi #', LPAD(nomor, 3, '0')),
    DATE_SUB(CURDATE(), INTERVAL MOD(nomor, 100) DAY),
    SEC_TO_TIME(MOD(nomor * 733, 86400)),
    NOW(),
    NOW()
FROM nomor_uji
WHERE NOT EXISTS (
    SELECT 1
    FROM buku_tamu AS tersimpan
    WHERE tersimpan.nama_lengkap = CONCAT('DATA UJI #', LPAD(nomor, 3, '0'))
);

SELECT COUNT(*) AS jumlah_data_uji
FROM buku_tamu
WHERE nama_lengkap LIKE 'DATA UJI #%';
