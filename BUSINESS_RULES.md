# DanaKarya - Business Rules

## Simpanan Pokok

* Dibayar satu kali saat menjadi anggota.
* Tidak dapat ditarik selama masih menjadi anggota.
* Menjadi bagian modal koperasi.

---

## Simpanan Wajib

* Dibayar setiap bulan.
* Dapat dipotong melalui payroll.
* Menjadi bagian perhitungan SHU.

---

## Simpanan Sukarela

* Tidak wajib.
* Bisa ditambah kapan saja.
* Bisa melalui payroll atau setor manual.
* Dapat diajukan untuk ditarik.

---

## Penarikan Simpanan Sukarela

Alur:

Anggota
→ Ajukan Penarikan

Pengurus
→ Approve / Reject

Jika disetujui:
→ Saldo sukarela berkurang.

---

## Pengajuan Pinjaman

Alur:

Anggota
→ Simulasi Pinjaman
→ Ajukan Pinjaman

Pengurus
→ Verifikasi
→ Approve / Reject

---

## Kelayakan Pinjaman

Validasi:

1. Kas koperasi tersedia.
2. Total simpanan anggota.
3. Gaji anggota.
4. Batas maksimal potongan gaji 30%–40%.

---

## Freezing Balance

Jika pinjaman ≤ total simpanan:

* Simpanan dibekukan sebagai jaminan.

Jika pinjaman > total simpanan:

* Seluruh simpanan dibekukan.
* Selisih menjadi pinjaman tanpa jaminan.

---

## Cicilan

Parameter:

* Pokok pinjaman.
* Bunga atau bagi hasil.
* Tenor.

Sistem otomatis membuat jadwal cicilan.

---

## Payroll

* Cicilan dapat dipotong otomatis dari gaji.
* Setelah payroll berhasil:

  * Status cicilan menjadi Paid.
  * Jurnal akuntansi dibuat otomatis.

---

## SHU

Dilakukan satu kali setiap tahun buku.

Komponen:

* Jasa Modal.
* Jasa Anggota.
* Dana Cadangan.
* Dana Sosial.

Pengurus menjalankan:

* Hitung SHU.
* Distribusi SHU.

---

## Akuntansi

Modul minimal:

* Chart of Accounts.
* Jurnal Umum.
* Buku Besar.
* Neraca Saldo.
* Laba Rugi.

---

## Audit Log

Semua aktivitas penting wajib dicatat:

* Login.
* Approval pinjaman.
* Approval penarikan.
* Perubahan data anggota.
* Perubahan konfigurasi.
