# Panduan Upload & Naskah Video

## 1. Upload ke GitHub (akun pribadi)
1. Buat repository baru kosong di https://github.com/new, nama: `studytrack` (Public).
2. Di folder proyek:
```bash
git init
git add .
git commit -m "StudyTrack: sistem pengelolaan tugas mahasiswa"
git branch -M main
git remote add origin https://github.com/USERNAME_GITHUB/studytrack.git
git push -u origin main
```
3. URL yang dikumpulkan: `https://github.com/USERNAME_GITHUB/studytrack`

## 2. Upload image ke Docker Hub
```bash
docker login
docker build -t DOCKERHUB_USER/studytrack-web:latest .
docker push DOCKERHUB_USER/studytrack-web:latest
```
Lalu ganti `DOCKERHUB_USER` di `docker-compose.yml`, commit & push ulang ke GitHub.
(Opsional: image DB juga bisa di-push; saat ini DB memakai `mysql:8.0` resmi + `db/init.sql`.)

## 3. Uji di Docker Desktop
`docker compose up -d --build` → buka http://localhost:8080

## 4. Naskah video (±5–7 menit)
1. **Pembuka (30 dtk):** nama, NIM, judul StudyTrack, masalah: mahasiswa sering lupa deadline.
2. **Arsitektur (1 mnt):** tampilkan Dockerfile & docker-compose.yml: web PHP-Apache, MySQL, phpMyAdmin.
3. **Demo Docker (1 mnt):** `docker compose up -d`, tunjukkan container di Docker Desktop, buka localhost:8080.
4. **Demo fitur (2–3 mnt):** dashboard & pengingat → tambah tugas → edit → ubah status → kategori mata kuliah → jadwal → halaman Rekap.
5. **Database (30 dtk):** buka phpMyAdmin, tunjukkan tabel courses, tasks, schedules dan relasinya.
6. **GitHub & Docker Hub (30 dtk):** tunjukkan repo dan image.
7. **Penutup (20 dtk):** kesimpulan & pengembangan lanjut (notifikasi email, login multi-user).

Tips: rekam layar (OBS/Win+G), unggah ke YouTube pribadi (Unlisted/Public), tempel URL di jawaban UAS.
Agar tidak sama dengan mahasiswa lain, ubah tema warna, nama, data contoh, dan tambahkan fitur kecil milik Anda sendiri.
