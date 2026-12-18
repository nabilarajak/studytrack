# StudyTrack – Sistem Pengelolaan Tugas Mahasiswa

Aplikasi web untuk mengatur tugas, jadwal kuliah, dan deadline. Dibangun dengan **PHP 8.2 + Apache** (web server) dan **MySQL 8** (database server), seluruhnya berjalan di Docker.

**Dibuat oleh:** Nabila Rajak (NIM 15201425028) – Mata kuliah Komputasi Awan

## Fitur
- Tambah, edit, hapus tugas (judul, deskripsi, deadline, prioritas)
- Pengingat deadline (dashboard menyorot tugas terlambat / kurang dari 3 hari)
- Kategori mata kuliah (dengan warna) + jadwal kuliah mingguan
- Status tugas: belum dikerjakan, sedang dikerjakan, selesai
- Rekap tugas selesai vs belum selesai (total, per mata kuliah, persentase)
- Ekspor rekap tugas ke file CSV
- phpMyAdmin untuk melihat database

## Tautan
- GitHub: https://github.com/nabilarajak/studytrack
- Docker Hub: https://hub.docker.com/r/nabilarajak/studytrack-web

## Menjalankan (Docker Desktop)
```bash
git clone https://github.com/nabilarajak/studytrack.git
cd studytrack
docker compose up -d --build
```
- Aplikasi: http://localhost:8080
- phpMyAdmin: http://localhost:8081 (user `studytrack` / pass `studytrack123`)

Tunggu ±30 detik pada start pertama sampai MySQL siap. Reset data: `docker compose down -v`.

## Menjalankan dari image Docker Hub
File `docker-compose.yml` sudah memakai image `nabilarajak/studytrack-web:latest`. Jalankan:
```bash
docker compose pull web
docker compose up -d
```

## Struktur
```
Dockerfile            image web (php:8.2-apache)
docker-compose.yml    web + mysql + phpmyadmin
db/init.sql           skema & data contoh
src/                  kode aplikasi PHP
```