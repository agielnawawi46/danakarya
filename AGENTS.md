# DanaKarya - AI Agent Rules

## Project Overview

DanaKarya adalah Sistem Informasi Koperasi Simpan Pinjam Karyawan berbasis Multi-Tenant SaaS.

Tech Stack:

* Laravel 12
* Laravel Breeze (Blade + Alpine.js)
* Tailwind CSS
* Spatie Laravel Permission
* MySQL

---

## Development Principles

* Utamakan refactor dibanding rewrite.
* Jangan mengubah struktur sistem tanpa alasan bisnis yang jelas.
* Jangan membuat fitur baru jika belum diminta.
* Selalu pertahankan konsistensi UI dan UX.
* Gunakan komponen yang sudah ada sebelum membuat komponen baru.

---

## Multi Tenant Rules

* Semua data bisnis harus memiliki company_id.
* Data antar perusahaan harus terisolasi.
* User hanya boleh mengakses data perusahaannya sendiri.
* Anggota hanya boleh mengakses data miliknya sendiri.

---

## Role Definitions

### Super Admin

Tugas:

* Mengelola profil perusahaan.
* Mengelola akun Admin.
* Mengelola akun Pengurus.
* Mengelola akun Pengawas.

Tidak boleh:

* Menginput transaksi koperasi.
* Mengelola pinjaman.
* Mengelola simpanan.

### Admin

Tugas:

* Mengelola anggota.
* Mengelola konfigurasi koperasi.
* Mengelola payroll.
* Mengelola data master.

Tidak boleh:

* Menginput transaksi keuangan.

### Pengurus

Tugas:

* Mengelola simpanan.
* Mengelola pinjaman.
* Mengelola SHU.
* Mengelola akuntansi.

### Pengawas

Tugas:

* Monitoring.
* Audit.

Hak akses:

* Read Only.

Tidak boleh:

* Create.
* Edit.
* Delete.
* Approve.

### Anggota

Tugas:

* Melihat data pribadi.
* Mengajukan pinjaman.
* Mengajukan penarikan simpanan sukarela.

Hak akses:

* Hanya data milik sendiri.

---

## Coding Rules

* Gunakan Service Class untuk logika bisnis kompleks.
* Jangan menaruh logika bisnis di Blade.
* Gunakan Spatie Permission.
* Gunakan Form Request untuk validasi.
* Gunakan Eloquent Relationship.
* Hindari query langsung di view.

---

## UI Rules

* Tema utama biru.
* Minimalis.
* Corporate style.
* Fokus pada keterbacaan.
* Hindari animasi berlebihan.
* Hindari gradient berlebihan.
