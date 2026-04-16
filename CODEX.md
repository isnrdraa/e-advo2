# E-Advokasi Final Plan

## Product Summary
E-Advokasi adalah aplikasi pengelolaan aduan mahasiswa untuk BPM Fakultas. Semua pengguna berasal dari entitas dasar mahasiswa, tetapi dapat memiliki role fungsional yang berbeda dalam sistem advokasi.

Aplikasi ini menangani laporan secara privat, berbasis thread, dengan audit trail penuh untuk reply, perubahan status, dan perubahan PIC.

## Core Roles

### 1. Mahasiswa
- Dapat membuat laporan.
- Dapat melihat laporan yang dia buat.
- Dapat membalas thread pada laporannya selama thread masih terbuka.

### 2. PIC
- Tetap merupakan mahasiswa.
- Hanya dapat menerima assignment jika terdaftar sebagai pengurus komisi advokasi aktif.
- Hanya dapat melihat laporan yang sedang di-assign ke dirinya.
- Dapat membalas thread pada laporan yang ditugaskan kepadanya selama thread masih terbuka.
- Dapat mengubah status laporan yang ditugaskan kepadanya.

### 3. Ketua Komisi Advokasi
- Tetap merupakan mahasiswa.
- Dapat membuat laporan.
- Dapat melihat semua laporan.
- Dapat membalas semua thread.
- Dapat mengubah status semua laporan.
- Dapat mengelola data pengurus komisi advokasi.
- Dapat assign dan reassign PIC.

## Role Model
Satu user dapat memiliki lebih dari satu role.

Model yang dipakai:
- role global untuk permission
- keanggotaan komisi untuk menentukan siapa PIC yang bisa di-assign

Artinya:
- tidak semua mahasiswa bisa menjadi PIC assignable
- PIC assignable hanya diambil dari pengurus komisi advokasi aktif

## Committee Membership Model
Gunakan Opsi A:
- role tetap ada
- tabel keanggotaan pengurus komisi tetap ada

Aturan:
- user dapat memiliki role `pic`
- tetapi baru dapat dipilih saat assign jika dia ada pada daftar `pengurus komisi advokasi aktif`
- ketua mengelola data ini melalui CRUD

## Report Rules

### Struktur laporan
Setiap laporan memiliki:
- nomor laporan
- judul
- deskripsi awal
- lampiran opsional
- status
- pelapor
- flag anonim
- PIC aktif opsional
- waktu dibuat dan diperbarui

### Sifat laporan
- laporan bersifat privat
- yang bisa melihat laporan:
  - pelapor
  - PIC aktif
  - ketua

### Anonimitas
- pelapor dapat memilih anonim atau tidak
- jika anonim, semua user lain hanya melihat nama `Anonim`
- identitas asli tetap disimpan sistem

### Status laporan
Status yang digunakan:
- `baru`
- `diproses`
- `selesai`
- `ditolak`

Status awal:
- `baru`

Transisi yang diizinkan:
- `baru -> diproses`
- `baru -> ditolak`
- `diproses -> selesai`
- `diproses -> ditolak`

Status final:
- `selesai`
- `ditolak`

Jika status final tercapai:
- thread ditutup
- reply dinonaktifkan

### Penolakan laporan
Jika laporan ditolak:
- alasan penolakan wajib diisi
- alasan tampil di timeline thread

## Thread and Timeline Rules
Laporan berbentuk thread privat seperti forum kasus.

### Komponen thread
- post pembuka dari laporan
- reply dari pelapor, PIC aktif, dan ketua
- event sistem

### Aturan reply
- pelapor, ketua, dan PIC aktif dapat membalas selama thread terbuka
- sebelum ada PIC, pelapor dan ketua tetap bisa reply
- reply tidak boleh diedit
- reply tidak boleh dihapus
- lampiran boleh ditambahkan di laporan awal maupun di setiap reply
- editor reply menggunakan WYSIWYG dengan pengalaman seperti Word, tetapi formatting tetap terkontrol

### Semua aktivitas harus tampil di timeline
Timeline harus memuat:
- laporan dibuat
- reply ditambahkan
- status diubah
- PIC di-assign
- PIC di-reassign
- laporan ditolak
- laporan selesai

## PIC Assignment Rules

### Assignment
- hanya ketua yang dapat assign PIC
- satu laporan hanya memiliki satu PIC aktif pada satu waktu
- PIC yang dipilih harus merupakan pengurus komisi advokasi aktif
- PIC tidak boleh di-assign ke laporan yang dia buat sendiri

### Reassignment
- hanya ketua yang dapat reassign PIC
- PIC lama langsung kehilangan akses
- PIC baru langsung mendapatkan akses
- perubahan PIC harus tercatat di timeline

## Committee CRUD Rules
Ketua dapat mengelola pengurus komisi advokasi melalui CRUD.

CRUD pengurus minimal mendukung:
- tambah pengurus
- ubah data pengurus
- nonaktifkan pengurus
- lihat daftar pengurus aktif/nonaktif

Data PIC assignable diambil dari daftar pengurus aktif, bukan dari seluruh mahasiswa.

## Rule When PIC Is Removed From Committee
Kasus ini diperlakukan sebagai aturan bisnis inti.

Aturan final:
- PIC tidak boleh dinonaktifkan atau dikeluarkan dari komisi jika masih memegang laporan aktif
- laporan aktif adalah laporan dengan status `baru` atau `diproses` dan `current_pic_user_id` masih mengarah ke user tersebut
- sistem harus menolak aksi nonaktif jika PIC masih memegang laporan aktif
- ketua harus reassign semua laporan aktif PIC tersebut terlebih dahulu
- setelah tidak ada tanggungan aktif, PIC baru bisa dinonaktifkan

Alasan:
- menjaga kejelasan penanggung jawab
- mencegah laporan terlantar
- menjaga akses thread tetap konsisten
- mencegah auto-unassign atau auto-reassign yang berisiko

## Notifications
Sistem mendukung notifikasi in-app.

Notifikasi minimal:
- laporan baru dibuat -> ke ketua
- PIC di-assign -> ke PIC
- PIC di-reassign -> ke PIC baru
- reply baru -> ke pihak terkait selain pengirim
- status berubah -> ke pelapor dan pihak terkait
- laporan ditolak -> ke pelapor
- laporan selesai -> ke pelapor

Aturan notifikasi:
- jangan kirim notifikasi ke user yang melakukan aksi itu sendiri

Tahap implementasi:
- mulai dari in-app notification
- email notification opsional setelah sistem stabil

## UI Direction
Arah UI yang dipakai adalah gaya admin panel CRUD seperti Laravel Backpack.

Karakter UI:
- list-first
- tabel sebagai tampilan utama
- formal, padat, efisien
- cocok untuk kerja operasional komisi
- thread tetap ada, tetapi di halaman detail

### Modul utama
- Dashboard
- Laporan
- Pengurus Komisi Advokasi
- Mahasiswa
- Notifikasi

### Halaman Laporan
Tampilan utama berupa tabel CRUD.

Kolom yang disarankan:
- nomor laporan
- judul
- status
- pelapor
- anonim atau tidak
- PIC aktif
- dibuat pada
- diperbarui pada
- aksi

Filter yang disarankan:
- status
- assigned atau unassigned
- PIC
- anonim atau non-anonim
- rentang tanggal
- kata kunci judul

### Halaman Detail Laporan
Detail laporan menggunakan layout admin dengan fokus berikut:
- header metadata laporan
- action bar
- timeline thread
- panel info ringkas

Komponen utama:
- badge status
- info pelapor
- info PIC aktif
- tombol assign atau reassign PIC
- tombol ubah status
- daftar lampiran
- timeline reply dan event sistem
- editor WYSIWYG jika thread masih terbuka

### Halaman Pengurus Komisi
Tampilan utama berupa tabel CRUD.

Kolom yang disarankan:
- nama
- NIM
- role komisi
- status keanggotaan
- jumlah laporan aktif
- tanggal ditambahkan
- aksi

Aksi per baris:
- lihat
- ubah
- nonaktifkan

Jika pengurus masih memegang laporan aktif:
- tombol nonaktifkan harus ditolak atau dibuat disabled
- UI harus memberi tahu bahwa laporan aktif harus di-reassign terlebih dahulu

## Recommended Data Model

### `users`
- id
- nim
- name
- email
- password_hash
- is_active
- created_at
- updated_at

### `roles`
- id
- code
- name

### `user_roles`
- id
- user_id
- role_id

### `advocacy_committee_members`
- id
- user_id
- member_type (`chair`, `pic`)
- is_active
- appointed_at
- ended_at nullable
- created_by
- updated_by
- created_at
- updated_at

### `reports`
- id
- report_number
- title
- content_html
- content_json atau content_text
- creator_user_id
- is_anonymous
- status
- current_pic_user_id nullable
- rejection_reason nullable
- closed_at nullable
- created_at
- updated_at

### `report_attachments`
- id
- report_id
- file_name
- file_path atau file_url
- file_size
- mime_type
- uploaded_by_user_id
- created_at

### `report_messages`
- id
- report_id
- sender_user_id
- message_html
- message_json atau message_text
- created_at

### `report_message_attachments`
- id
- report_message_id
- file_name
- file_path atau file_url
- file_size
- mime_type
- uploaded_by_user_id
- created_at

### `report_events`
- id
- report_id
- event_type
- actor_user_id
- meta_json
- created_at

Contoh `event_type`:
- `report_created`
- `reply_added`
- `status_changed`
- `pic_assigned`
- `pic_reassigned`
- `report_rejected`
- `report_closed`

### `notifications`
- id
- user_id
- type
- title
- body
- data_json
- is_read
- read_at nullable
- created_at

## Access Rules Summary

### Mahasiswa
- create laporan
- lihat laporan milik sendiri
- reply di laporan milik sendiri saat thread terbuka

### PIC
- semua hak mahasiswa
- lihat laporan yang sedang di-assign ke dia
- reply di laporan assigned
- ubah status laporan assigned
- tidak bisa assign atau reassign PIC

### Ketua
- semua hak mahasiswa
- lihat semua laporan
- reply di semua laporan
- assign PIC
- reassign PIC
- ubah status semua laporan
- kelola CRUD pengurus komisi

## MVP Scope Recommendation
Fokus MVP:
- autentikasi
- CRUD laporan
- detail laporan dengan thread dan event timeline
- assign dan reassign PIC
- CRUD pengurus komisi advokasi
- validasi nonaktifkan PIC jika masih memegang laporan aktif
- status workflow
- lampiran
- in-app notifications
- tabel admin style seperti Laravel Backpack
