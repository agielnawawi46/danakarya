# DanaKarya - Permission Matrix

## Legend

| Simbol | Keterangan           |
| ------ | -------------------- |
| V      | View                 |
| C      | Create               |
| E      | Edit                 |
| D      | Delete               |
| A      | Approve              |
| X      | Tidak Memiliki Akses |

---

# Dashboard

| Modul     | Super Admin | Admin | Pengurus | Pengawas | Anggota |
| --------- | ----------- | ----- | -------- | -------- | ------- |
| Dashboard | V           | V     | V        | V        | V       |

---

# Company Management

| Modul               | Super Admin | Admin | Pengurus | Pengawas | Anggota |
| ------------------- | ----------- | ----- | -------- | -------- | ------- |
| Profil Perusahaan   | V,C,E       | V     | V        | V        | X       |
| Pengaturan Branding | V,C,E       | X     | X        | X        | X       |
| Pengaturan Tenant   | V,C,E       | X     | X        | X        | X       |

---

# User Management

## Admin

| Aksi   | Super Admin | Admin | Pengurus | Pengawas | Anggota |
| ------ | ----------- | ----- | -------- | -------- | ------- |
| Lihat  | V           | X     | X        | X        | X       |
| Tambah | C           | X     | X        | X        | X       |
| Edit   | E           | X     | X        | X        | X       |
| Hapus  | D           | X     | X        | X        | X       |

## Pengurus

| Aksi   | Super Admin | Admin | Pengurus | Pengawas | Anggota |
| ------ | ----------- | ----- | -------- | -------- | ------- |
| Lihat  | V           | X     | X        | X        | X       |
| Tambah | C           | X     | X        | X        | X       |
| Edit   | E           | X     | X        | X        | X       |
| Hapus  | D           | X     | X        | X        | X       |

## Pengawas

| Aksi   | Super Admin | Admin | Pengurus | Pengawas | Anggota |
| ------ | ----------- | ----- | -------- | -------- | ------- |
| Lihat  | V           | X     | X        | X        | X       |
| Tambah | C           | X     | X        | X        | X       |
| Edit   | E           | X     | X        | X        | X       |
| Hapus  | D           | X     | X        | X        | X       |

---

# Anggota

| Aksi   | Super Admin | Admin | Pengurus | Pengawas | Anggota            |
| ------ | ----------- | ----- | -------- | -------- | ------------------ |
| Lihat  | V           | V     | V        | V        | V (Milik Sendiri)  |
| Tambah | X           | C     | X        | X        | X                  |
| Edit   | X           | E     | X        | X        | E (Profil Sendiri) |
| Hapus  | X           | D     | X        | X        | X                  |

---

# Simpanan Pokok

| Aksi  | Super Admin | Admin | Pengurus | Pengawas | Anggota     |
| ----- | ----------- | ----- | -------- | -------- | ----------- |
| Lihat | V           | V     | V        | V        | V (Pribadi) |
| Input | X           | X     | C        | X        | X           |
| Edit  | X           | X     | E        | X        | X           |
| Hapus | X           | X     | D        | X        | X           |

---

# Simpanan Wajib

| Aksi  | Super Admin | Admin | Pengurus | Pengawas | Anggota     |
| ----- | ----------- | ----- | -------- | -------- | ----------- |
| Lihat | V           | V     | V        | V        | V (Pribadi) |
| Input | X           | X     | C        | X        | X           |
| Edit  | X           | X     | E        | X        | X           |
| Hapus | X           | X     | D        | X        | X           |

---

# Simpanan Sukarela

| Aksi  | Super Admin | Admin | Pengurus | Pengawas | Anggota     |
| ----- | ----------- | ----- | -------- | -------- | ----------- |
| Lihat | V           | V     | V        | V        | V (Pribadi) |
| Input | X           | X     | C        | X        | X           |
| Edit  | X           | X     | E        | X        | X           |
| Hapus | X           | X     | D        | X        | X           |

---

# Withdrawal Simpanan Sukarela

| Aksi    | Super Admin | Admin | Pengurus | Pengawas | Anggota |
| ------- | ----------- | ----- | -------- | -------- | ------- |
| Lihat   | V           | V     | V        | V        | V       |
| Ajukan  | X           | X     | X        | X        | C       |
| Approve | X           | X     | A        | X        | X       |
| Reject  | X           | X     | A        | X        | X       |

---

# Pinjaman

| Aksi      | Super Admin | Admin | Pengurus | Pengawas | Anggota     |
| --------- | ----------- | ----- | -------- | -------- | ----------- |
| Lihat     | V           | V     | V        | V        | V (Pribadi) |
| Simulasi  | X           | X     | X        | X        | C           |
| Pengajuan | X           | X     | X        | X        | C           |
| Approve   | X           | X     | A        | X        | X           |
| Reject    | X           | X     | A        | X        | X           |
| Edit      | X           | X     | E        | X        | X           |

---

# Cicilan

| Aksi             | Super Admin | Admin | Pengurus | Pengawas | Anggota     |
| ---------------- | ----------- | ----- | -------- | -------- | ----------- |
| Lihat            | V           | V     | V        | V        | V (Pribadi) |
| Input Pembayaran | X           | X     | C        | X        | X           |
| Koreksi          | X           | X     | E        | X        | X           |

---

# Payroll

| Aksi                  | Super Admin | Admin | Pengurus | Pengawas | Anggota |
| --------------------- | ----------- | ----- | -------- | -------- | ------- |
| Lihat                 | V           | V     | X        | V        | X       |
| Generate Payroll      | X           | C     | X        | X        | X       |
| Sinkronisasi Potongan | X           | E     | X        | X        | X       |

---

# SHU

| Aksi                | Super Admin | Admin | Pengurus | Pengawas | Anggota     |
| ------------------- | ----------- | ----- | -------- | -------- | ----------- |
| Lihat               | V           | V     | V        | V        | V (Pribadi) |
| Konfigurasi Formula | X           | E     | X        | X        | X           |
| Hitung SHU          | X           | X     | C        | X        | X           |
| Distribusi SHU      | X           | X     | A        | X        | X           |

---

# Akuntansi

## Chart Of Accounts

| Aksi   | Super Admin | Admin | Pengurus | Pengawas | Anggota |
| ------ | ----------- | ----- | -------- | -------- | ------- |
| View   | V           | X     | V        | V        | X       |
| Create | X           | X     | C        | X        | X       |
| Edit   | X           | X     | E        | X        | X       |
| Delete | X           | X     | D        | X        | X       |

---

## Jurnal Umum

| Aksi   | Super Admin | Admin | Pengurus | Pengawas | Anggota |
| ------ | ----------- | ----- | -------- | -------- | ------- |
| View   | V           | X     | V        | V        | X       |
| Create | X           | X     | C        | X        | X       |
| Edit   | X           | X     | E        | X        | X       |
| Delete | X           | X     | D        | X        | X       |

---

# Laporan

| Laporan      | Super Admin | Admin | Pengurus | Pengawas | Anggota     |
| ------------ | ----------- | ----- | -------- | -------- | ----------- |
| Simpanan     | V           | V     | V        | V        | V (Pribadi) |
| Pinjaman     | V           | V     | V        | V        | V (Pribadi) |
| Cicilan      | V           | V     | V        | V        | V (Pribadi) |
| SHU          | V           | V     | V        | V        | V (Pribadi) |
| Arus Kas     | V           | X     | V        | V        | X           |
| Jurnal       | V           | X     | V        | V        | X           |
| Laba Rugi    | V           | X     | V        | V        | X           |
| Neraca Saldo | V           | X     | V        | V        | X           |

---

# Audit Log

| Aksi   | Super Admin | Admin | Pengurus | Pengawas | Anggota |
| ------ | ----------- | ----- | -------- | -------- | ------- |
| View   | V           | V     | V        | V        | X       |
| Export | V           | V     | V        | V        | X       |

---

# Security Rules

1. Semua query wajib menggunakan company_id.
2. Semua data anggota wajib menggunakan user_id.
3. Pengawas tidak boleh memiliki tombol Create, Edit, Delete, atau Approve.
4. Anggota hanya boleh mengakses data miliknya sendiri.
5. Approval pinjaman hanya dilakukan oleh Pengurus.
6. Approval penarikan simpanan sukarela hanya dilakukan oleh Pengurus.
7. SHU hanya dapat dihitung dan didistribusikan oleh Pengurus.
8. Payroll hanya dapat dijalankan oleh Admin.
9. Semua aktivitas penting wajib masuk ke Audit Log.
