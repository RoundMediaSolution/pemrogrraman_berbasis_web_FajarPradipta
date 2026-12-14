<div class="container">
    <h2 class="fw-bold mb-3">gallery</h2>

    <!-- Button trigger modal -->
    <button type="button" class="btn btn-secondary mb-2" data-bs-toggle="modal" data-bs-target="#modalTambahGallery">
        <i class="bi bi-plus-lg"></i> Tambah Gambar
    </button>

    <div class="row">
        <div class="table-responsive">
            <table class="table table-hover align-middle bg-white shadow-sm">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th class="w-25">Judul</th>
                        <th class="w-50">Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sqlGal = "SELECT * FROM gallery ORDER BY tanggal DESC";
                    $hasilGal = $conn->query($sqlGal);
                    $noGal = 1;

                    while ($rowGal = $hasilGal->fetch_assoc()) {
                    ?>
                        <tr>
                            <td><?= $noGal++ ?></td>
                            <td>
                                <strong><?= htmlspecialchars($rowGal["judul"], ENT_QUOTES, 'UTF-8') ?></strong>
                                <br><small class="text-muted">pada : <?= htmlspecialchars($rowGal["tanggal"], ENT_QUOTES, 'UTF-8') ?></small>
                                <br><small class="text-muted">oleh : <?= htmlspecialchars($rowGal["username"], ENT_QUOTES, 'UTF-8') ?></small>
                            </td>
                            <td>
                                <?php
                                if ($rowGal["gambar"] != '' && file_exists('img/' . $rowGal["gambar"])) {
                                    echo '<img src="img/' . htmlspecialchars($rowGal["gambar"], ENT_QUOTES, 'UTF-8') . '" class="img-fluid rounded" style="max-height: 140px;" alt="' . htmlspecialchars($rowGal["judul"], ENT_QUOTES, 'UTF-8') . '">';
                                }
                                ?>
                            </td>
                            <td class="text-nowrap">
                                <a href="#" title="edit" class="badge rounded-pill text-bg-success text-decoration-none me-1" data-bs-toggle="modal" data-bs-target="#modalEditGallery<?= $rowGal["id"] ?>">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" title="delete" class="badge rounded-pill text-bg-danger text-decoration-none" data-bs-toggle="modal" data-bs-target="#modalHapusGallery<?= $rowGal["id"] ?>">
                                    <i class="bi bi-x-circle"></i>
                                </a>
                            </td>
                        </tr>

                        <!-- Modal Edit Gallery -->
                        <div class="modal fade" id="modalEditGallery<?= $rowGal["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="editGalLabel<?= $rowGal["id"] ?>" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="editGalLabel<?= $rowGal["id"] ?>">Edit Gambar Gallery</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form method="post" action="" enctype="multipart/form-data">
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="judulGalEdit<?= $rowGal["id"] ?>" class="form-label">Judul</label>
                                                <input type="hidden" name="id" value="<?= $rowGal["id"] ?>">
                                                <input type="text" id="judulGalEdit<?= $rowGal["id"] ?>" class="form-control" name="judul" placeholder="Tuliskan Judul Gambar" value="<?= htmlspecialchars($rowGal["judul"], ENT_QUOTES, 'UTF-8') ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="gambarGalEdit<?= $rowGal["id"] ?>" class="form-label">Ganti Gambar</label>
                                                <input type="file" id="gambarGalEdit<?= $rowGal["id"] ?>" class="form-control" name="gambar">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label d-block">Gambar Lama</label>
                                                <?php
                                                if ($rowGal["gambar"] != '' && file_exists('img/' . $rowGal["gambar"])) {
                                                    echo '<img src="img/' . htmlspecialchars($rowGal["gambar"], ENT_QUOTES, 'UTF-8') . '" class="img-fluid rounded" style="max-height: 160px;" alt="Gambar Lama">';
                                                }
                                                ?>
                                                <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($rowGal["gambar"], ENT_QUOTES, 'UTF-8') ?>">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <input type="submit" value="simpan" name="simpan_gallery" class="btn btn-primary">
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Hapus Gallery -->
                        <div class="modal fade" id="modalHapusGallery<?= $rowGal["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="hapusGalLabel<?= $rowGal["id"] ?>" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="hapusGalLabel<?= $rowGal["id"] ?>">Konfirmasi Hapus Gambar</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form method="post" action="">
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Yakin akan menghapus gambar "<strong><?= htmlspecialchars($rowGal["judul"], ENT_QUOTES, 'UTF-8') ?></strong>"?</label>
                                                <input type="hidden" name="id" value="<?= $rowGal["id"] ?>">
                                                <input type="hidden" name="gambar" value="<?= htmlspecialchars($rowGal["gambar"], ENT_QUOTES, 'UTF-8') ?>">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">batal</button>
                                            <input type="submit" value="hapus" name="hapus_gallery" class="btn btn-primary">
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Modal Tambah Gallery -->
        <div class="modal fade" id="modalTambahGallery" tabindex="-1" aria-labelledby="modalTambahGalleryLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modalTambahGalleryLabel">Tambah Gambar Gallery</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post" action="" enctype="multipart/form-data">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="judulGal" class="form-label">Judul</label>
                                <input type="text" id="judulGal" class="form-control" name="judul" placeholder="Tuliskan Judul Gambar" required>
                            </div>
                            <div class="mb-3">
                                <label for="gambarGal" class="form-label">Gambar</label>
                                <input type="file" id="gambarGal" class="form-control" name="gambar" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <input type="submit" value="simpan" name="simpan_gallery" class="btn btn-primary">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include_once "upload_foto.php";

if (isset($_POST['simpan_gallery'])) {
    $judul = $_POST['judul'];
    $tanggal = date("Y-m-d H:i:s");
    $username = $_SESSION['username'];
    $gambar = '';
    $nama_gambar = $_FILES['gambar']['name'];

    if ($nama_gambar != '') {
        $cek_upload = upload_foto($_FILES["gambar"]);
        if ($cek_upload['status']) {
            $gambar = $cek_upload['message'];
        } else {
            echo "<script>alert('" . addslashes($cek_upload['message']) . "'); document.location='admin.php?page=gallery';</script>";
            die;
        }
    }

    if (isset($_POST['id']) && $_POST['id'] !== '') {
        $id = (int) $_POST['id'];

        if ($nama_gambar == '') {
            $gambar = $_POST['gambar_lama'];
        } else {
            if (!empty($_POST['gambar_lama']) && file_exists("img/" . $_POST['gambar_lama'])) {
                unlink("img/" . $_POST['gambar_lama']);
            }
        }

        $stmt = $conn->prepare("UPDATE gallery SET judul = ?, gambar = ?, tanggal = ?, username = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $judul, $gambar, $tanggal, $username, $id);
        $simpan = $stmt->execute();
        $stmt->close();

        if ($simpan) {
            echo "<script>alert('Update data gallery sukses'); document.location='admin.php?page=gallery';</script>";
        } else {
            echo "<script>alert('Update data gallery gagal'); document.location='admin.php?page=gallery';</script>";
        }
    } else {
        if ($gambar == '') {
            echo "<script>alert('Silakan pilih file gambar terlebih dahulu'); document.location='admin.php?page=gallery';</script>";
            die;
        }

        $stmt = $conn->prepare("INSERT INTO gallery (judul, gambar, tanggal, username) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $judul, $gambar, $tanggal, $username);
        $simpan = $stmt->execute();
        $stmt->close();

        if ($simpan) {
            echo "<script>alert('Simpan data gallery sukses'); document.location='admin.php?page=gallery';</script>";
        } else {
            echo "<script>alert('Simpan data gallery gagal'); document.location='admin.php?page=gallery';</script>";
        }
    }
}

if (isset($_POST['hapus_gallery'])) {
    $id = (int) $_POST['id'];
    $gambar = $_POST['gambar'] ?? '';

    if ($gambar != '' && file_exists("img/" . $gambar)) {
        unlink("img/" . $gambar);
    }

    $stmt = $conn->prepare("DELETE FROM gallery WHERE id = ?");
    $stmt->bind_param("i", $id);
    $hapus = $stmt->execute();
    $stmt->close();

    if ($hapus) {
        echo "<script>alert('Hapus data gallery sukses'); document.location='admin.php?page=gallery';</script>";
    } else {
        echo "<script>alert('Hapus data gallery gagal'); document.location='admin.php?page=gallery';</script>";
    }
}
?>