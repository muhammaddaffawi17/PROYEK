<?php
require_once 'setup.php';

// Proteksi akses langsung tanpa login
if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Mengatur header agar browser mendeteksi file sebagai cetakan dokumen/print-out langsung
header("Content-Type: text/html; charset=UTF-8");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Rekam Medis</title>
    <style>
        body { font-family: sans-serif; color: #333; line-height: 1.4; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h2 { margin: 0; padding: 0; }
        .header p { margin: 5px 0 0 0; color: #666; font-size: 0.9rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 0.9rem; }
        th { background-color: #f4f4f4; font-weight: bold; }
        .badge { padding: 3px 6px; border-radius: 4px; font-size: 0.8rem; color: #fff; font-weight: bold; }
        .bg-danger { background-color: #dc3545; }
        .bg-success { background-color: #198754; }
        .bg-warning { background-color: #ffc107; color: #000; }
    </style>
</head>
<body onload="window.print()"> <div class="header">
        <h2>🏥 LAPORAN DATA REKAM MEDIS PASIEN</h2>
        <p>Sistem Informasi Pelayanan Kesehatan Aplikasi E-Health Digital</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pasien</th>
                <th>Diagnosis</th>
                <th>Tinggi (cm)</th>
                <th>Berat (kg)</th>
                <th>Status IMT</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($_SESSION['data_pasien'] as $pasien): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td style="font-weight: bold;"><?= htmlspecialchars($pasien['nama']); ?></td>
                <td><?= htmlspecialchars($pasien['diagnosis']); ?></td>
                <td><?= $pasien['tinggi']; ?></td>
                <td><?= $pasien['berat']; ?></td>
                <td><?= $pasien['status_imt']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>