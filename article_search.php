<?php
require_once "config.php";

$keyword = $_POST['keyword'] ?? '';
$page = isset($_POST['page']) ? max(1, (int) $_POST['page']) : 1;
$limit = 5;

$search = "%" . $keyword . "%";

$countSql = "SELECT COUNT(*) AS total FROM article
             WHERE judul LIKE ? OR isi LIKE ? OR tanggal LIKE ? OR username LIKE ?";
$countStmt = $conn->prepare($countSql);
$countStmt->bind_param("ssss", $search, $search, $search, $search);
$countStmt->execute();
$countRes = $countStmt->get_result()->fetch_assoc();
$totalRows = (int) ($countRes['total'] ?? 0);
$countStmt->close();

$totalPages = max(1, (int) ceil($totalRows / $limit));
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $limit;

$sql = "SELECT * FROM article
        WHERE judul LIKE ? OR isi LIKE ? OR tanggal LIKE ? OR username LIKE ?
        ORDER BY tanggal DESC
        LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssii", $search, $search, $search, $search, $limit, $offset);
$stmt->execute();
$hasil = $stmt->get_result();

ob_start();
$no = $offset + 1;
if ($hasil && $hasil->num_rows > 0) {
    while ($row = $hasil->fetch_assoc()) {
        $idRow = (int) $row["id"];
        $judulSafe = htmlspecialchars($row["judul"], ENT_QUOTES, 'UTF-8');
        $tanggalSafe = htmlspecialchars($row["tanggal"], ENT_QUOTES, 'UTF-8');
        $usernameSafe = htmlspecialchars($row["username"], ENT_QUOTES, 'UTF-8');
        $isiSafe = nl2br(htmlspecialchars($row["isi"], ENT_QUOTES, 'UTF-8'));
        $isiRawSafe = htmlspecialchars($row["isi"], ENT_QUOTES, 'UTF-8');
        $gambarSafe = htmlspecialchars($row["gambar"], ENT_QUOTES, 'UTF-8');
?>
        <tr>
            <td><?= $no++ ?></td>
            <td>
                <strong><?= $judulSafe ?></strong>
                <br>pada : <?= $tanggalSafe ?>
                <br>oleh : <?= $usernameSafe ?>
            </td>
            <td><?= $isiSafe ?></td>
            <td>
                <?php
                if ($row["gambar"] != '') {
                    if (file_exists('img/' . $row["gambar"])) {
                        echo '<img src="img/' . rawurlencode($row["gambar"]) . '" class="img-fluid rounded" style="max-height: 140px;" alt="Gambar Artikel">';
                    }
                }
                ?>
            </td>
            <td class="text-nowrap">
                <a href="#" title="edit" class="badge rounded-pill text-bg-success text-decoration-none me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $idRow ?>">
                    <i class="bi bi-pencil"></i>
                </a>
                <a href="#" title="delete" class="badge rounded-pill text-bg-danger text-decoration-none" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $idRow ?>">
                    <i class="bi bi-x-circle"></i>
                </a>
            </td>
        </tr>

        <div class="modal fade" id="modalEdit<?= $idRow ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="editLabel<?= $idRow ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="editLabel<?= $idRow ?>">Edit Article</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post" action="" enctype="multipart/form-data">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="judulEdit<?= $idRow ?>" class="form-label">Judul</label>
                                <input type="hidden" name="id" value="<?= $idRow ?>">
                                <input type="text" id="judulEdit<?= $idRow ?>" class="form-control" name="judul" placeholder="Tuliskan Judul Artikel" value="<?= $judulSafe ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="isiEdit<?= $idRow ?>" class="form-label">Isi</label>
                                <textarea id="isiEdit<?= $idRow ?>" class="form-control" rows="4" placeholder="Tuliskan Isi Artikel" name="isi" required><?= $isiRawSafe ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="gambarEdit<?= $idRow ?>" class="form-label">Ganti Gambar</label>
                                <input type="file" id="gambarEdit<?= $idRow ?>" class="form-control" name="gambar">
                            </div>
                            <div class="mb-3">
                                <label class="form-label d-block">Gambar Lama</label>
                                <?php
                                if ($row["gambar"] != '') {
                                    if (file_exists('img/' . $row["gambar"])) {
                                        echo '<img src="img/' . rawurlencode($row["gambar"]) . '" class="img-fluid rounded" style="max-height: 160px;" alt="Gambar Artikel">';
                                    }
                                }
                                ?>
                                <input type="hidden" name="gambar_lama" value="<?= $gambarSafe ?>">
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

        <div class="modal fade" id="modalHapus<?= $idRow ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="hapusLabel<?= $idRow ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="hapusLabel<?= $idRow ?>">Konfirmasi Hapus Article</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post" action="">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Yakin akan menghapus artikel "<strong><?= $judulSafe ?></strong>"?</label>
                                <input type="hidden" name="id" value="<?= $idRow ?>">
                                <input type="hidden" name="gambar" value="<?= $gambarSafe ?>">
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
<?php
    }
} else {
?>
    <tr>
        <td colspan="5" class="text-center text-muted py-4">Tidak ada artikel yang cocok dengan kata kunci.</td>
    </tr>
<?php
}
$rowsHtml = ob_get_clean();

ob_start();
if ($totalRows > 0) {
?>
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 mt-2">
        <small class="text-muted">
            Menampilkan <?= $offset + 1 ?>–<?= min($offset + $limit, $totalRows) ?> dari <?= $totalRows ?> artikel (Halaman <?= $page ?> / <?= $totalPages ?>)
        </small>
        <nav aria-label="Article Pagination">
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link page-btn" href="#" data-page="<?= max(1, $page - 1) ?>" aria-label="Previous">&laquo;</a>
                </li>
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                        <a class="page-link page-btn" href="#" data-page="<?= $p ?>"><?= $p ?></a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link page-btn" href="#" data-page="<?= min($totalPages, $page + 1) ?>" aria-label="Next">&raquo;</a>
                </li>
            </ul>
        </nav>
    </div>
<?php
}
$paginationHtml = ob_get_clean();

$stmt->close();

echo json_encode([
    'rows' => $rowsHtml,
    'pagination' => $paginationHtml
]);
