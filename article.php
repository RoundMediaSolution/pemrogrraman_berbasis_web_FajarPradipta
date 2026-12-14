<div class="container">
    <h2 class="fw-bold mb-3">article</h2>

    <!-- Button trigger modal -->
    <button type="button" class="btn btn-secondary mb-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg"></i> Tambah Article
    </button>

    <div class="row">
        <div class="table-responsive">
            <table class="table table-hover align-middle bg-white shadow-sm">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th class="w-25">Judul</th>
                        <th class="w-50">Isi</th>
                        <th class="w-25">Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM article ORDER BY tanggal DESC";
                    $hasil = $conn->query($sql);
                    $no = 1;

                    while ($row = $hasil->fetch_assoc()) {
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <strong><?= htmlspecialchars($row["judul"], ENT_QUOTES, 'UTF-8') ?></strong>
                                <br><small class="text-muted">pada : <?= htmlspecialchars($row["tanggal"], ENT_QUOTES, 'UTF-8') ?></small>
                                <br><small class="text-muted">oleh : <?= htmlspecialchars($row["username"], ENT_QUOTES, 'UTF-8') ?></small>
                            </td>
                            <td><?= nl2br(htmlspecialchars($row["isi"], ENT_QUOTES, 'UTF-8')) ?></td>
                            <td>
                                <?php
                                if ($row["gambar"] != '') {
                                    if (file_exists('img/' . $row["gambar"])) {
                                        echo '<img src="img/' . htmlspecialchars($row["gambar"], ENT_QUOTES, 'UTF-8') . '" class="img-fluid rounded" style="max-height: 140px;" alt="Gambar Artikel">';
                                    }
                                }
                                ?>
                            </td>
                            <td class="text-nowrap">
                                <a href="#" title="edit" class="badge rounded-pill text-bg-success text-decoration-none me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row["id"] ?>">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" title="delete" class="badge rounded-pill text-bg-danger text-decoration-none" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $row["id"] ?>">
                                    <i class="bi bi-x-circle"></i>
                                </a>
                            </td>
                        </tr>

                        <!-- Awal Modal Edit -->
                        <div class="modal fade" id="modalEdit<?= $row["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="editLabel<?= $row["id"] ?>" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="editLabel<?= $row["id"] ?>">Edit Article</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form method="post" action="" enctype="multipart/form-data">
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="judulEdit<?= $row["id"] ?>" class="form-label">Judul</label>
                                                <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                                <input type="text" id="judulEdit<?= $row["id"] ?>" class="form-control" name="judul" placeholder="Tuliskan Judul Artikel" value="<?= htmlspecialchars($row["judul"], ENT_QUOTES, 'UTF-8') ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="isiEdit<?= $row["id"] ?>" class="form-label">Isi</label>
                                                <textarea id="isiEdit<?= $row["id"] ?>" class="form-control" rows="4" placeholder="Tuliskan Isi Artikel" name="isi" required><?= htmlspecialchars($row["isi"], ENT_QUOTES, 'UTF-8') ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label for="gambarEdit<?= $row["id"] ?>" class="form-label">Ganti Gambar</label>
                                                <input type="file" id="gambarEdit<?= $row["id"] ?>" class="form-control" name="gambar">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label d-block">Gambar Lama</label>
                                                <?php
                                                if ($row["gambar"] != '') {
                                                    if (file_exists('img/' . $row["gambar"])) {
                                                        echo '<img src="img/' . htmlspecialchars($row["gambar"], ENT_QUOTES, 'UTF-8') . '" class="img-fluid rounded" style="max-height: 160px;" alt="Gambar Artikel">';
                                                    }
                                                }
                                                ?>
                                                <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($row["gambar"], ENT_QUOTES, 'UTF-8') ?>">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <input type="submit" value="simpan" name="simpan" class="btn btn-primary">
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- Akhir Modal Edit -->

                        <!-- Awal Modal Hapus -->
                        <div class="modal fade" id="modalHapus<?= $row["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="hapusLabel<?= $row["id"] ?>" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="hapusLabel<?= $row["id"] ?>">Konfirmasi Hapus Article</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form method="post" action="">
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Yakin akan menghapus artikel "<strong><?= htmlspecialchars($row["judul"], ENT_QUOTES, 'UTF-8') ?></strong>"?</label>
                                                <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                                <input type="hidden" name="gambar" value="<?= htmlspecialchars($row["gambar"], ENT_QUOTES, 'UTF-8') ?>">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">batal</button>
                                            <input type="submit" value="hapus" name="hapus" class="btn btn-primary">
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- Akhir Modal Hapus -->
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Modal Tambah Article -->
        <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modalTambahLabel">Tambah Article</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post" action="" enctype="multipart/form-data">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul</label>
                                <input type="text" id="judul" class="form-control" name="judul" placeholder="Tuliskan Judul Artikel" required>
                            </div>
                            <div class="mb-3">
                                <label for="isi" class="form-label">Isi</label>
                                <textarea id="isi" class="form-control" rows="4" placeholder="Tuliskan Isi Artikel" name="isi" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="gambar" class="form-label">Gambar</label>
                                <input type="file" id="gambar" class="form-control" name="gambar">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <input type="submit" value="simpan" name="simpan" class="btn btn-primary">
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Akhir Modal Tambah Article -->
    </div>
</div>

<?php
include "upload_foto.php";

// Jika tombol simpan (insert atau update) diklik
if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = date("Y-m-d H:i:s");
    $username = $_SESSION['username'];
    $gambar = '';
    $nama_gambar = $_FILES['gambar']['name'];

    // Jika ada file baru yang dikirim
    if ($nama_gambar != '') {
        $cek_upload = upload_foto($_FILES["gambar"]);
        if ($cek_upload['status']) {
            $gambar = $cek_upload['message'];
        } else {
            echo "<script>alert('" . addslashes($cek_upload['message']) . "'); document.location='admin.php?page=article';</script>";
            die;
        }
    }

    // Cek apakah ada id yang dikirimkan dari form edit
    if (isset($_POST['id']) && $_POST['id'] !== '') {
        $id = (int) $_POST['id'];

        if ($nama_gambar == '') {
            // Jika tidak ganti gambar, pakai gambar lama
            $gambar = $_POST['gambar_lama'];
        } else {
            // Jika ganti gambar, hapus gambar lama jika ada
            if (!empty($_POST['gambar_lama']) && file_exists("img/" . $_POST['gambar_lama'])) {
                unlink("img/" . $_POST['gambar_lama']);
            }
        }

        $stmt = $conn->prepare("UPDATE article SET judul = ?, isi = ?, gambar = ?, tanggal = ?, username = ? WHERE id = ?");
        $stmt->bind_param("sssssi", $judul, $isi, $gambar, $tanggal, $username, $id);
        $simpan = $stmt->execute();
        $stmt->close();

        if ($simpan) {
            echo "<script>alert('Update data sukses'); document.location='admin.php?page=article';</script>";
        } else {
            echo "<script>alert('Update data gagal'); document.location='admin.php?page=article';</script>";
        }
    } else {
        // Insert data baru
        $stmt = $conn->prepare("INSERT INTO article (judul, isi, gambar, tanggal, username) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $judul, $isi, $gambar, $tanggal, $username);
        $simpan = $stmt->execute();
        $stmt->close();

        if ($simpan) {
            echo "<script>alert('Simpan data sukses'); document.location='admin.php?page=article';</script>";
        } else {
            echo "<script>alert('Simpan data gagal'); document.location='admin.php?page=article';</script>";
        }
    }
}

// Jika tombol hapus diklik
if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id'];
    $gambar = $_POST['gambar'] ?? '';

    if ($gambar != '' && file_exists("img/" . $gambar)) {
        unlink("img/" . $gambar);
    }

    $stmt = $conn->prepare("DELETE FROM article WHERE id = ?");
    $stmt->bind_param("i", $id);
    $hapus = $stmt->execute();
    $stmt->close();

    if ($hapus) {
        echo "<script>alert('Hapus data sukses'); document.location='admin.php?page=article';</script>";
    } else {
        echo "<script>alert('Hapus data gagal'); document.location='admin.php?page=article';</script>";
    }
}
?>