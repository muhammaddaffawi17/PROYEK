<?php
require_once 'setup.php';

// PROTEKSI: Jika session login kosong atau tidak true, tendang balik ke login.php
if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Health - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #f8f9fa; }
        .main-card { background: #ffffff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.04); }
        .wadah-canvas { display: inline-block; background: #fafafa; padding: 8px; border-radius: 6px; border: 1px dashed #bbb; max-width: 100%; }
        .canvas-ttd { background: #ffffff; cursor: crosshair; touch-action: none; display: block; }
        .img-pratinjau { max-width: 100%; max-height: 350px; object-fit: contain; border-radius: 4px; }
    </style>
</head>
<body>

    <div class="p-3 p-md-4">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
                <h5 class="m-0 fw-bold">🏥 Aplikasi E-Health</h5>
                <a href="logout.php" class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin keluar?')">Keluar</a>
            </div>

            <div class="main-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <div>
                        <button class="btn btn-dark btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalInput" onclick="playAudio('click')">
                            + Tambah Pasien Baru
                        </button>
                    </div>
                    <div id="tempatTombolBawaan" class="d-flex gap-2"></div>
                </div>

                <div class="table-responsive">
                    <table id="tabelSimpel" class="table table-hover align-middle table-sm w-100 m-0">
                        <thead>
                            <tr class="table-light text-secondary text-uppercase" style="font-size: 0.8rem;">
                                <th class="py-2">No</th>
                                <th class="py-2">Nama Pasien</th>
                                <th class="py-2">Diagnosis</th>
                                <th class="py-2">Tinggi (cm)</th>
                                <th class="py-2">Berat (kg)</th>
                                <th class="py-2">Status IMT</th>
                                <th class="py-2">Tanda Tangan</th>
                                <th class="py-2 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($_SESSION['data_pasien'] as $pasien): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($pasien['nama']); ?></td>
                                <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($pasien['diagnosis']); ?></span></td>
                                <td><?= $pasien['tinggi']; ?></td>
                                <td><?= $pasien['berat']; ?></td>
                                <td><span class="badge <?= $pasien['badge']; ?>"><?= $pasien['status_imt']; ?></span></td> 
                                <td><span class="text-success small">● Tersedia</span></td>
                                <td class="text-end">
                                    <button class="btn btn-light btn-sm border px-2 btn-lihat-berkas" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalMedia" 
                                            data-foto="<?= isset($pasien['foto_berkas']) ? $pasien['foto_berkas'] : ''; ?>"
                                            onclick="playAudio('click')">
                                        Lihat Berkas
                                    </button>
                                    <a href="hapus.php?id=<?= $pasien['id']; ?>" class="btn btn-outline-danger btn-sm px-2" onclick="return confirm('Hapus data ini?')">🗑️ Hapus</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php include_once 'tambah.php'; ?>
    <?php include_once 'detail.php'; ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

    <audio id="soundClick" src="https://assets.mixkit.co/active_storage/sfx/2568/2568-84.wav"></audio>

    <script>
        $(document).ready(function() {
            var table = $('#tabelSimpel').DataTable({ 
                "paging": false, 
                "info": false, 
                "searching": true, 
                "dom": 'Bfrtip',
                "buttons": [
                    {
                        extend: 'excelHtml5',
                        text: '🟢 Ekspor ke Excel',
                        className: 'btn btn-success btn-sm px-3 fw-medium me-1',
                        title: 'Laporan Rekam Medis Pasien E-Health',
                        exportOptions: { columns: [0, 1, 2, 3, 4, 5] }
                    },
                    {
                        extend: 'pdfHtml5',
                        text: '📄 Cetak Dokumen PDF',
                        className: 'btn btn-danger btn-sm px-3 fw-medium',
                        title: 'Laporan Data Rekam Medis E-Health',
                        exportOptions: { columns: [0, 1, 2, 3, 4, 5] }
                    }
                ]
            });
            table.buttons().container().appendTo('#tempatTombolBawaan');

            // LOGIKA INTERAKTIF UNTUK MENAMPILKAN FOTO DI MODAL DETAIL
            $('.btn-lihat-berkas').on('click', function() {
                var namaFoto = $(this).data('foto');
                var wadahIsiModal = $('#wadahPratinjauBerkas'); // Id div di dalam file detail.php
                
                if (namaFoto !== "" && namaFoto !== undefined) {
                    // Jika data foto tersedia di record, tampilkan elemen tag img menuju folder uploads/
                    wadahIsiModal.html('<img src="uploads/' + namaFoto + '" class="img-pratinjau" alt="Berkas Lampiran Medis">');
                } else {
                    // Jika kosong, kembalikan ke teks peringatan default bawaan
                    wadahIsiModal.html('<p class="text-muted my-4">Tidak ada lampiran dokumen tambahan untuk pasien ini.</p>');
                }
            });

            var canvas = document.getElementById('canvas-ttd');
            if(canvas) {
                var signaturePad = new SignaturePad(canvas, { penColor: "rgb(0, 0, 0)" });
                $('#modalInput').on('shown.bs.modal', function () { signaturePad.clear(); });
                $('#hapus-ttd').on('click', function() { signaturePad.clear(); });
            }
        });

        function playAudio(type) {
            try { if(type === 'click') document.getElementById('soundClick').play(); } catch (e) {}
        }
    </script>
</body>
</html>