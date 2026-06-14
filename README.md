🏥 Aplikasi E-Health - Sistem Rekam Medis Digital

Aplikasi E-Health adalah sistem manajemen rekam medis pasien berbasis web yang dirancang secara ringan, responsif, dan mengutamakan privasi. Aplikasi ini mempermudah tenaga medis dalam mencatat diagnosis, mengalkulasi Indeks Massa Tubuh (IMT) secara otomatis, menyimpan berkas lampiran, hingga merekam tanda tangan digital pasien menggunakan teknologi Session Storage PHP tanpa ketergantungan database eksternal yang rumit.

🚀 Fitur Utama

* **Sistem Autentikasi Pengguna:** Pengamanan gerbang masuk sistem menggunakan enkripsi Session PHP untuk mencegah akses ilegal langsung ke dashboard utama.
* **Kalkulator IMT Otomatis:** Menghitung nilai *Body Mass Index* (BMI) secara instan berdasarkan input tinggi dan berat badan pasien, serta otomatis menentukan kategori (Kurus, Normal, Gemuk, Obesitas).
* **Penyimpanan Berkas Medis:** Mengunggah dan memindahkan dokumen lampiran fisik ke dalam server lokal secara dinamis.
* **Tanda Tangan Digital:** Integrasi kanvas interaktif menggunakan *SignaturePad* untuk kebutuhan persetujuan rekam medis pasien secara langsung.
* **Ekspor Data Lintas Platform:** Fitur penarikan laporan instan ke dalam format **Spreadsheet Excel (`.xlsx`)** dan cetak dokumen **PDF (`.pdf`)** menggunakan DataTables Engine.
* **Efek Suara Interaktif:** Pengalaman pengguna yang lebih hidup dengan efek audio klik dinamis saat berinteraksi dengan elemen sistem.



🛠️ Arsitektur & Struktur File Proyek

Proyek ini dibangun menggunakan struktur modular berbasis PHP Native dan Bootstrap 5:

text
PROYEK_2/
│
├── assets/               # Menyimpan aset pendukung aplikasi
├── uploads/              # Folder penyimpanan otomatis berkas lampiran pasien
│
├── setup.php             # Inisialisasi awal session dan struktur array data pasien
├── login.php             # Halaman gerbang autentikasi admin
├── index.php             # Dashboard utama dan tabel rangkuman rekam medis
│
├── tambah.php            # Kerangka modal untuk form input data pasien baru
├── proses_tambah.php     # Logika kalkulasi IMT, pemrosesan upload file, dan penulisan session
├── detail.php            # Kerangka modal pratinjau lampiran berkas dokumen
├── hapus.php             # Logika penghapusan record data pasien spesifik
└── logout.php            # Pembersihan session data login secara total