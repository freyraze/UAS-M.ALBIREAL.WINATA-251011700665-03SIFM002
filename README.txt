CARA PAKAI (gabungkan ke project UjiCoba)
1. Salin semua isi folder ini ke folder UjiCoba (pilih "Replace/Merge" jika ditanya).
   File lama (Project, mahasiswa, dll) tidak dihapus, hanya ditambah.
2. Bootstrap tanpa CDN:
   npm install bootstrap
   salin node_modules/bootstrap/dist/css/bootstrap.min.css
     ke public/assets/bootstrap/css/
   salin node_modules/bootstrap/dist/js/bootstrap.bundle.min.js
     ke public/assets/bootstrap/js/
3. php artisan migrate
   php artisan db:seed --class=LayananSeeder
4. php artisan serve  ->  buka http://127.0.0.1:8000

LETAK GAMBAR
Taruh foto di:  public/images/
Nama file harus:  layanan1.jpg, layanan2.jpg, ... layanan11.jpg
(sama seperti project1.jpg - project10.jpg di tugas sebelumnya).
Isi folder ini sudah berisi gambar sementara, tinggal timpa dengan foto asli
dengan nama yang sama. Kalau mau ganti nama file, ubah juga kolom 'gambar'
di database/seeders/LayananSeeder.php, lalu jalankan:
   php artisan migrate:fresh --seed
