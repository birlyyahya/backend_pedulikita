# 🌟 Crowdfunding Platform

Sebuah aplikasi **penggalangan dana (crowdfunding)** berbasis web yang dibangun menggunakan **Laravel** dengan integrasi pembayaran **Midtrans**.  
Platform ini memungkinkan pengguna untuk membuat kampanye donasi, mendukung donasi secara anonim atau terbuka, serta melacak status pembayaran secara real-time.

---

## 🚀 Fitur Utama

- 🔐 **Autentikasi & Otorisasi**
  - Role: `admin`, `campaigner`, `donor`
  - Proteksi akses dengan **Policy & Gate**

- 🎯 **Manajemen Kampanye**
  - Buat, edit, dan kelola kampanye
  - Kategori kampanye (kesehatan, pendidikan, bencana, dll.)
  - Progress tracking: target vs donasi terkumpul

- 💸 **Donasi & Pembayaran**
  - Donasi anonim atau dengan identitas
  - Integrasi pembayaran **Midtrans (Snap API)**
  - Status pembayaran: `pending`, `success`, `failed`
  - Penyimpanan kode transaksi (dari Midtrans)

- 📰 **Artikel Kampanye**
  - Tambahkan artikel untuk update campaign
  - Validasi kepemilikan campaign oleh campaigner

- 📊 **Dashboard**
  - Statistik donasi
  - Riwayat transaksi
  - Filter laporan

---

## 🛠️ Tech Stack

- **Backend**: Laravel 10+
- **Database**: MySQL/MariaDB
- **Frontend**: Blade + TailwindCSS (bisa diintegrasi dengan Vue/Livewire)
- **Payment Gateway**: Midtrans Snap API
- **Dev Tools**: Composer, Artisan, Laravel Migration/Seeder

---

## 🗄️ Struktur Database (Ringkas)

### Tabel Utama
- `users` → data pengguna (admin, campaigner, donor)
- `campaigns` → data kampanye
- `donations` → data donasi per user/campaign
- `payments` → detail pembayaran (integrasi Midtrans)
- `article_campaigns` → artikel/update campaign

### Relasi
- **User** 1️⃣—∞ **Campaigns**
- **Campaign** 1️⃣—∞ **Donations**
- **Donation** 1️⃣—1 **Payment**
- **Campaign** 1️⃣—∞ **ArticleCampaigns**

---

## 🤝 Kontribusi

Pull request sangat diterima!
Untuk perubahan besar, silakan buka issue terlebih dahulu untuk mendiskusikan apa yang ingin kamu ubah.

## ✨ Slogan

"Bersama Kita Bisa, Donasi Mudah, Transparan, dan Aman."
