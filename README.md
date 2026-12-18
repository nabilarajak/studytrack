# StudyTrack – Sistem Pengelolaan Tugas Mahasiswa

Aplikasi web untuk mengatur tugas, jadwal kuliah, dan deadline. Dibangun dengan **PHP 8.2 + Apache** (web server) dan **MySQL 8** (database server), seluruhnya berjalan di Docker.

## Fitur
- Tambah, edit, hapus tugas (judul, deskripsi, deadline, prioritas)
- Pengingat deadline (dashboard menyorot tugas terlambat / kurang dari 3 hari)
- Kategori mata kuliah (dengan warna) + jadwal kuliah mingguan
- Status tugas: belum dikerjakan, sedang dikerjakan, selesai
- Rekap tugas selesai vs belum selesai (total, per mata kuliah, persentase)
- phpMyAdmin untuk melihat database

## Menjalankan (Docker Desktop)
```bash
git clone https://github.com/USERNAME_GITHUB/studytrack.git
cd studytrack
docker compose up -d --build
```
- Aplikasi: http://localhost:8080
- phpMyAdmin: http://localhost:8081 (user `studytrack` / pass `studytrack123`)

Tunggu ±30 detik pada start pertama sampai MySQL siap. Reset data: `docker compose down -v`.

## Menjalankan dari image Docker Hub
Ganti `DOCKERHUB_USER` di `docker-compose.yml` dengan username Docker Hub Anda, lalu:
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
