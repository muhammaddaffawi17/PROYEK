<?php
require_once 'setup.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama_pasien'] ?? '';
    $diagnosis = $_POST['diagnosis'] ?? '';
    $tinggi = (float)($_POST['tinggi'] ?? 0);
    $berat = (float)($_POST['berat'] ?? 0);

    // 1. HITUNG IMT SECARA OTOMATIS
    $status_imt = "Normal (0)";
    $badge = "bg-success text-white";

    if ($tinggi > 0 && $berat > 0) {
        $tinggi_meter = $tinggi / 100;
        $bmi = round($berat / ($tinggi_meter * $tinggi_meter), 1);

        if ($bmi < 18.5) {
            $status_imt = "Kurus ($bmi)";
            $badge = "bg-warning text-dark";
        } elseif ($bmi >= 18.5 && $bmi < 25) {
            $status_imt = "Normal ($bmi)";
            $badge = "bg-success text-white";
        } elseif ($bmi >= 25 && $bmi < 30) {
            $status_imt = "Gemuk ($bmi)";
            $badge = "bg-warning text-dark";
        } else {
            $status_imt = "Obesitas ($bmi)";
            $badge = "bg-danger text-white";
        }
    }

    // 2. PROSES UPLOAD FOTO BERKAS MEDIS
    $nama_file_simpan = ""; // Default kosong jika tidak upload berkas

    if (isset($_FILES['berkas']) && $_FILES['berkas']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['berkas']['tmp_name'];
        $file_name = $_FILES['berkas']['name'];
        
        // Ambil ekstensi file (jpg, jpeg, png)
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        // Buat nama baru yang unik agar file tidak saling menimpa
        $nama_file_simpan = 'berkas_' . uniqid() . '.' . $file_ext;
        
        // Tentukan folder tujuan penyimpanan (pastikan folder 'uploads' sudah ada)
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        // Pindahkan file dari memori sementara ke folder proyek uploads/
        move_uploaded_file($file_tmp, $target_dir . $nama_file_simpan);
    }

    // 3. MASUKKAN SEMUA DATA + NAMA FOTO KE SESSION ARRAY
    $_SESSION['data_pasien'][] = [
        'id' => 'pasien_' . uniqid(),
        'nama' => $nama,
        'diagnosis' => $diagnosis,
        'tinggi' => $tinggi,
        'berat' => $berat,
        'status_imt' => $status_imt,
        'badge' => $badge,
        'foto_berkas' => $nama_file_simpan // Menyimpan nama file foto
    ];
}

header("Location: index.php");
exit;