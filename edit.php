<?php
include 'setup.php';

// Aksi ASYNC AJAX simpan Tanda Tangan Dokter
if (isset($_POST['action']) && $_POST['action'] == 'save_ttd') {
    $id = $_POST['id'];
    $sig = $_POST['signature'];
    $stmt = $conn->prepare("UPDATE patients SET signature = ? WHERE id = ?");
    $stmt->bind_param("si", $sig, $id);
    $stmt->execute();
    exit;
}

// Proses Handler Form Update Data Tradisional
if (isset($_POST['update'])) {
    $id     = $_POST['id'];
    $nama   = $_POST['nama_pasien'];
    $keluhan= $_POST['keluhan'];
    $biaya  = $_POST['biaya'];
    $status = $_POST['status_rawat'];

    if (!empty($_FILES['foto_pasien']['name'])) {
        $ext = pathinfo($_FILES['foto_pasien']['name'], PATHINFO_EXTENSION);
        $foto_name = time() . '_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['foto_pasien']['tmp_name'], 'uploads/' . $foto_name);
        
        $stmt = $conn->prepare("UPDATE patients SET nama_pasien=?, keluhan=?, biaya=?, status_rawat=?, foto_pasien=? WHERE id=?");
        $stmt->bind_param("ssissi", $nama, $keluhan, $biaya, $status, $foto_name, $id);
    } else {
        $stmt = $conn->prepare("UPDATE patients SET nama_pasien=?, keluhan=?, biaya=?, status_rawat=? WHERE id=?");
        $stmt->bind_param("ssisi", $nama, $keluhan, $biaya, $status, $id);
    }
    $stmt->execute();
    header("Location: index.php");
    exit;
}

// Melempar struktur HTML Modal Edit untuk dipanggil Asinkron oleh index.php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $res = $conn->query("SELECT * FROM patients WHERE id = $id");
    $row = $res->fetch_assoc();
    ?>
    <div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px;">
          <div class="modal-header border-0 px-4 pt-4">
            <h5 class="modal-title fw-bold">✏️ Edit Rekam Medis Pasien</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <form action="edit.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $row['id']; ?>">
            <div class="modal-body px-4 py-2">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Pasien</label>
                    <input type="text" name="nama_pasien" class="form-control" value="<?= htmlspecialchars($row['nama_pasien']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Keluhan / Diagnosa</label>
                    <textarea name="keluhan" class="form-control" rows="3" required><?= htmlspecialchars($row['keluhan']); ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Biaya Perawatan (Rp)</label>
                    <input type="number" name="biaya" class="form-control" value="<?= $row['biaya']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Status Rawat</label>
                    <select name="status_rawat" class="form-select">
                        <option value="Rawat Jalan" <?= $row['status_rawat']=='Rawat Jalan'?'selected':''; ?>>Rawat Jalan</option>
                        <option value="Gawat Darurat" <?= $row['status_rawat']=='Gawat Darurat'?'selected':''; ?>>Gawat Darurat</option>
                        <option value="Selesai / Pulang" <?= $row['status_rawat']=='Selesai / Pulang'?'selected':''; ?>>Selesai / Pulang</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold">Ganti Foto Pasien (Kosongkan jika tidak diubah)</label>
                    <input type="file" name="foto_pasien" class="form-control">
                </div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4">
                <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal" style="border-radius:8px;">Batal</button>
                <button type="submit" name="update" class="btn text-white px-4" style="background-color: #e91e63; border-radius:8px;">Simpan Perubahan</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <?php
}
?>