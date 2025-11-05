## Identitas Mahasiswa

- Nama: Aan Mardiah
- NIM: 10241001
- Kelas: Pemrograman Lanjut A
- Program Studi: Sistem Informasi
- Minggu ke-: 6

---

1. Lanjutkan sistem masing-masing tetap topik yang sama, bukan single page, gunakan SQL (tetap topik yang sama, bukan single page, gunakan SQL) dengan menambahkan tiga hal inti saja, yaitu satu halaman daftar untuk salah satu entitas utama yang sudah ada, dilengkapi pencarian sederhana (q), penyortiran kolom yang diizinkan, dan pagination server-side;

 2. Validasi server-side pada form tambah/edit untuk minimal tiga field penting di entitas itu (mis. wajib, panjang, format tanggal/nomor, dan satu field unik seperti email/phone);

 3. Soft delete pada entitas tersebut dengan kolom deleted_at: tombol Hapus mengisi deleted_at, data terhapus tidak tampil di daftar, serta siapkan cara memulihkan (restore) yang paling sederhana, boleh lewat tombol di Ul atau lewat satu halaman "Recycle Bin" sederhana.

 4. Selain itu tambahkan satu modul relasi kecil (contoh: janji temu/booking, order item, enrollment, atau sejenis di domain masing-masing) yang minimal mendukung tambah dan hapus serta terhubung ke entitas utama lewat foreign key; tidak perlu transaksi kompleks. Lengkapi integritas dasar di database (foreign key untuk relasi yang ditambah dan unique index untuk field yang harus unik) dan sediakan seed data minimal 10 baris untuk entitas utama plus 5 baris untuk modul relasi agar bisa diuji.

---

Penjelasan:   
Toko Skincare Balikpapan ini adalah menjadi wadah terpusat bagi masyarakat untuk mencari, menemukan, dan merekomendasikan tempat skincare terbaik di kota. Dengan konsep MVC yang rapi, aplikasi ini memisahkan manajemen data admin (seperti Lokasi, Pemilik, dan Produk) dari antarmuka publik yang menampilkan daftar toko lengkap dengan fitur pencarian dan pagination. Selain itu, website ini tidak hanya berfungsi sebagai katalog, tetapi juga sebagai platform interaktif di mana pengunjung bisa langsung memberikan Review dan Rating untuk setiap toko, memastikan proses feedback dan pencatatan kualitas toko bisa dilakukan secara mudah dan terstruktur, tanpa harus mengandalkan pencatatan manual atau sumber informasi yang tersebar.

---


Daftar Toko
![Daftar Toko](<Screenshot 2025-10-25 230150.png>)

Rekomendasi Toko Skincare
![alt text](<Screenshot 2025-10-25 230315.png>)


Pemilik
![alt text](<Screenshot 2025-10-25 230326.png>)

Lokasi
![alt text](<Screenshot 2025-10-25 230341.png>)

Produk
![alt text](<Screenshot 2025-10-25 230855.png>)


---

Tambah toko baru
![alt text](<Screenshot 2025-10-25 230315-1.png>)

Setelah ditambah
![alt text](image-4.png)

Tambah pemilik baru
![alt text](image.png)

Setelah ditambah
![alt text](image-5.png)

Tambah lokasi baru
![alt text](image-2.png)

Setelah ditambah
![alt text](image-6.png)

Tambah produk baru
![alt text](image-3.png)

Setelah ditambah
![alt text](image-7.png)

---

Edit daftar toko
![alt text](image-8.png)

Sebelum di edit
![alt text](image-10.png)

Setelah edit jam buka dan tutup
![alt text](image-9.png)

Edit daftar pemilik
![alt text](image-11.png)

Setelah di edit
![alt text](image-12.png)

---

Pencarian
![alt text](image-14.png)

Tambah Review
![alt text](<Screenshot 2025-10-25 233558.png>)

Setelah ditambah
![alt text](image-13.png)

Softdelete
![alt text](image-15.png)

---

Halaman yang Tersedia (Direktori Toko Skincare Balikpapan)
1. Halaman Utama (Daftar Toko Publik)
Menampilkan semua data Toko Skincare yang masih aktif, dilengkapi Rating Rata-rata dan jumlah review. Halaman ini dilengkapi dengan fitur:

    - Pencarian Sederhana (q): Mencari Toko berdasarkan Nama Toko, Pemilik(Owner), atau Lokasi (Kecamatan).

    - Pagination Server-Side: Membagi data Toko menjadi beberapa halaman (default 5 data per halaman) untuk menjaga kecepatan loading.

2. Rekomendasikan Toko / Tambah Toko Baru   
Form untuk menambahkan data Toko Skincare baru. Admin harus memilih Lokasi dan Pemilik (jika ada). Terdapat validasi server-side untuk memastikan Nama Toko, Alamat, dan Lokasi wajib diisi, sesuai dengan integritas database.

3. Detail Toko & Tambah Review   
Halaman untuk melihat informasi lengkap satu Toko (alamat, jam buka, Owner) dan menampilkan semua Review/Rating yang pernah diberikan. Pengunjung dapat:

    - Menambahkan Review: Form untuk mengirimkan Rating (1-5), Nama Pengguna, dan Komentar. Form ini memiliki validasi server-side untuk memastikan Rating (angka 1-5), Nama, dan Email wajib diisi dengan format yang benar.

4. Admin CRUD (Pemilik, Lokasi, Produk)    
Setiap entitas master (Pemilik dan Lokasi) dan entitas relasi (Produk) memiliki halaman Daftar, Tambah, dan Edit tersendiri, dengan:

    - Validasi Server-Side: Minimal tiga field wajib di setiap entitas memiliki validasi. Contoh: Pemilik memiliki validasi pada Nama Owner, Kontak, dan Email (harus unik dan format benar).

5. Recycle Bin (Data Terhapus)    
Halaman terpisah untuk setiap entitas (Toko, Pemilik, Lokasi, Produk) yang berfungsi sebagai tempat sampah.

    - Soft Delete: Tombol Hapus pada daftar utama hanya mengisi field deleted_at. Data tidak hilang dan tidak akan tampil di daftar aktif.

    - Restore: Dari halaman Recycle Bin, admin dapat memulihkan (restore) data agar kembali ke daftar utama dan dapat diakses kembali.