CARA MENJALANKAN (Tugas Project Sebelum UAS - Backend Laravel)

1. Pasang DomPDF (sekali saja, butuh internet):
   composer require barryvdh/laravel-dompdf

2. Buat tabel baru dan isi data awal (data layanan lama tidak digandakan):
   php artisan migrate      (wajib lagi: ada migrasi baru untuk warna/varian dan ulasan)
   php artisan db:seed      (menambah contoh ulasan)
   (atau import database/rentalkamera.sql lewat phpMyAdmin/HeidiSQL)

3. Jalankan:  php artisan serve
   Situs   : http://127.0.0.1:8000
   Login   : http://127.0.0.1:8000/login
   Admin   : admin@rentalkamera.test  /  admin123   (silakan ganti)

FITUR
- Pilihan warna & varian per layanan (diatur admin di form Layanan)
- Keranjang sewa (session): jumlah unit, lama sewa, kirim pesanan lewat WhatsApp
- Rating bintang & ulasan pengunjung (admin bisa hapus di menu Ulasan)
- Filter layanan: kategori, warna, rentang harga, pencarian
- Login/Logout manual (session + Hash::check, tanpa package), middleware 'admin'
- CRUD: Profil Perusahaan, Layanan, Artikel, Galeri (validasi + upload gambar)
- Dashboard ringkasan jumlah data
- Report PDF layanan: menu Layanan > Cetak Report PDF
- Gambar upload tersimpan di public/uploads/ (tidak perlu storage:link)
