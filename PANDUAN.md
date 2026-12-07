# Florelle Florist — Company Profile + Backend Laravel

Login admin: **admin@florelle.test** / **password**  (atau silky@example.com / password)

## 1. Cara menjalankan (Laragon)

1. Start **Apache + MySQL** di Laragon.
2. Buka terminal di folder project (`C:\laragon\www\laravel13`), lalu:

```bash
php artisan migrate:fresh --seed
php artisan serve
```

> `migrate:fresh` membuat ulang semua tabel (DB `db_03sifm002_dev`, sesuai `.env`) lalu mengisi data contoh.
> Buka http://127.0.0.1:8000 (website) dan http://127.0.0.1:8000/admin (admin).

Kalau tampilan/route aneh setelah ganti file: `php artisan optimize:clear`

## 2. Tempat menaruh gambar (folder `public/images/`)

Gambar yang belum ada otomatis diganti placeholder pink, jadi tidak error.
Nama file harus persis seperti di bawah (atau upload lewat menu admin → Edit).

| Folder | Nama file |
|---|---|
| `public/images/profil/` | `toko.jpg` (foto di beranda & halaman Tentang) |
| `public/images/produk/` | `buket-mawar-merah.jpg`, `buket-pink-pastel.jpg`, `buket-wisuda-matahari.jpg`, `money-bouquet.jpg`, `papan-congratulations.jpg`, `papan-duka-cita.jpg`, `standing-wedding.jpg`, `meja-tulip.jpg`, `hampers-cokelat.jpg`, `dried-flower-box.jpg` |
| `public/images/artikel/` | `tips-merawat-buket.jpg`, `arti-warna-mawar.jpg`, `bunga-wisuda.jpg`, `memilih-bunga-papan.jpg` |
| `public/images/galeri/` | `galeri-1.jpg` … `galeri-8.jpg` |
| `public/images/portofolio/` | `pelaminan-mawar-putih.jpg`, `seminar-nasional.jpg`, `backdrop-lamaran.jpg`, `grand-opening-kafe.jpg`, `wisuda-fakultas.jpg`, `gala-dinner.jpg` |

## 3. Checklist video demo

Login → Dashboard → Tambah data (Produk) → Ubah data → Hapus data → Upload gambar (saat tambah/edit produk) → Export PDF (Produk) → Logout.

## 4. GitHub

```bash
git mv -f app/Models/project.php app/Models/Project.php   # (sekali saja, kalau belum) supaya jalan juga di Linux/hosting
git add -A
git commit -m "tugas uas backend florelle"
git push
```

Jangan lupa export DB: file `database/db_toko_bunga.sql` sudah disediakan (siap import).

## 5. Lembar identitas (Word/PDF)

```
PROJECT REKAYASA WEB
Nama: ...
NIM: ...
Kelas: ...
Judul Project: Company Profile Toko Bunga Florelle Florist (Backend Laravel)
Link GitHub: https://github.com/...
Link Google Drive (Video Demo): https://drive.google.com/...
Link Hosting Wasmer (Bonus): https://...
```

## 6. Bonus deploy Wasmer

File `wasmer.toml` sudah ada. Repo harus **Public**. Lihat https://docs.wasmer.io/edge/guides/laravel dan
https://docs.wasmer.io/edge/guides/laravel/with-mysql (butuh set secret `APP_KEY`, `DB_*`, lalu jalankan migrate+seed).
