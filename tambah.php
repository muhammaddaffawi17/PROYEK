<div class="modal fade" id="modalInput" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Input Data Rekam Medis</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body row g-3">
                    <div class="col-6">
                        <label class="form-label small fw-medium text-secondary mb-1">Nama Pasien</label>
                        <input type="text" name="nama_pasien" class="form-control form-control-sm" required placeholder="Contoh: Budi">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-medium text-secondary mb-1">Diagnosis</label>
                        <input type="text" name="diagnosis" class="form-control form-control-sm" required placeholder="Contoh: Flu">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-medium text-secondary mb-1">Tinggi Badan (cm)</label>
                        <input type="number" name="tinggi" class="form-control form-control-sm" required placeholder="0">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-medium text-secondary mb-1">Berat Badan (kg)</label>
                        <input type="number" name="berat" class="form-control form-control-sm" required placeholder="0">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-medium text-secondary mb-1">Upload Berkas Medis</label>
                        <input type="file" name="berkas" class="form-control form-control-sm">
                    </div>
                    <div class="col-12 text-center mt-2">
                        <label class="form-label small fw-medium text-secondary d-block text-start mb-1">Tanda Tangan Digital Pasien:</label>
                        <div class="wadah-canvas">
                            <canvas id="canvas-ttd" class="canvas-ttd" width="440" height="150"></canvas>
                            <div class="text-end mt-1">
                                <button type="button" class="btn btn-link btn-sm text-decoration-none p-0 text-muted" id="hapus-ttd" style="font-size: 0.75rem;">🔄 Bersihkan TTD</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark btn-sm px-4">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>