<?php
// setup.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Inisialisasi array data pasien di session jika belum ada
if (!isset($_SESSION['data_pasien'])) {
    $_SESSION['data_pasien'] = [
        [
            'id' => 'pasien_1',
            'nama' => 'Budi Santoso',
            'diagnosis' => 'Hipertensi',
            'tinggi' => 170,
            'berat' => 85,
            'status_imt' => 'Obesitas (29.4)',
            'badge' => 'bg-danger text-white'
        ]
    ];
}
?>