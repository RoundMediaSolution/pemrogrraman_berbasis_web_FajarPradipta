<?php
require_once "config.php";

$keyword = $_POST['keyword'] ?? '';
$page = isset($_POST['page']) ? max(1, (int) $_POST['page']) : 1;
$limit = 6;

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

$sql = "SELECT id, judul, isi, gambar, tanggal, username FROM article
        WHERE judul LIKE ? OR isi LIKE ? OR tanggal LIKE ? OR username LIKE ?
        ORDER BY tanggal DESC
        LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssii", $search, $search, $search, $search, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

ob_start();
if ($result && $result->num_rows > 0) {
    while ($art = $result->fetch_assoc()) {
        $idArt = (int) $art['id'];
        $judulSafe = htmlspecialchars($art['judul'], ENT_QUOTES, 'UTF-8');
        $isiPlain = strip_tags($art['isi']);
        $cuplikan = mb_strlen($isiPlain) > 125 ? mb_substr($isiPlain, 0, 125) . '...' : $isiPlain;
        $cuplikanSafe = htmlspecialchars($cuplikan, ENT_QUOTES, 'UTF-8');
        $isiFullSafe = nl2br(htmlspecialchars($art['isi'], ENT_QUOTES, 'UTF-8'));
        $tglRaw = htmlspecialchars(substr($art['tanggal'], 0, 10), ENT_QUOTES, 'UTF-8');
        $tglLengkap = htmlspecialchars($art['tanggal'], ENT_QUOTES, 'UTF-8');
        $penulisSafe = htmlspecialchars($art['username'], ENT_QUOTES, 'UTF-8');
        $imgPath = (!empty($art['gambar']) && file_exists('img/' . $art['gambar']))
            ? 'img/' . rawurlencode($art['gambar'])
            : 'img/vector%20profile.jpeg';

        $tglObj = $tglRaw ? new DateTime($tglRaw . " 00:00:00") : new DateTime();
        $tglTerformat = htmlspecialchars($tglObj->format("j/n/Y"), ENT_QUOTES, 'UTF-8');
?>
        <div class="col-12 col-md-4">
            <div class="card card-custom h-100 shadow-sm border-top border-4 border-primary">
                <img src="<?= $imgPath ?>" class="card-img-top card-article-img" alt="<?= $judulSafe ?>">
                <div class="card-body p-4">
                    <span class="badge bg-info text-dark mb-2">Artikel</span>
                    <h5 class="card-title fw-bold text-dark"><?= $judulSafe ?></h5>
                    <p class="card-text text-muted"><?= $cuplikanSafe ?></p>
                </div>
                <div class="card-footer bg-transparent border-0 p-4 pt-0">
                    <p class="tanggal-posting text-muted mb-2" data-tanggal="<?= $tglRaw ?>">
                        <i class="bi bi-calendar3 me-1"></i>Diposting: <span><?= $tglTerformat ?></span>
                    </p>
                    <button type="button" class="btn btn-outline-primary btn-sm rounded-pill fw-semibold" data-bs-toggle="modal" data-bs-target="#modalArtikel<?= $idArt ?>">
                        Baca Selengkapnya <i class="bi bi-arrow-up-right-circle ms-1"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalArtikel<?= $idArt ?>" tabindex="-1" aria-labelledby="modalArtikelLabel<?= $idArt ?>" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-lg">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold text-primary mb-0" id="modalArtikelLabel<?= $idArt ?>"><?= $judulSafe ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4 lh-base">
                        <p class="text-muted small mb-3">
                            <i class="bi bi-person me-1"></i><?= $penulisSafe ?> &middot; <i class="bi bi-clock ms-1 me-1"></i><?= $tglLengkap ?>
                        </p>
                        <img src="<?= $imgPath ?>" class="img-fluid rounded-3 mb-3" style="max-height: 300px; width: 100%; object-fit: cover;" alt="<?= $judulSafe ?>">
                        <div><?= $isiFullSafe ?></div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
<?php
    }
} else {
?>
    <div class="col-12 text-center py-4">
        <p class="text-muted mb-0">Tidak ada artikel yang cocok dengan kata kunci.</p>
    </div>
<?php
}
$cardsHtml = ob_get_clean();

ob_start();
if ($totalRows > 0 && $totalPages > 1) {
?>
    <nav class="mt-4" aria-label="Artikel Pagination">
        <ul class="pagination justify-content-center mb-0">
            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                <a class="page-link page-article-btn" href="#" data-page="<?= max(1, $page - 1) ?>" aria-label="Previous">&laquo;</a>
            </li>
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                    <a class="page-link page-article-btn" href="#" data-page="<?= $p ?>"><?= $p ?></a>
                </li>
            <?php endfor; ?>
            <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                <a class="page-link page-article-btn" href="#" data-page="<?= min($totalPages, $page + 1) ?>" aria-label="Next">&raquo;</a>
            </li>
        </ul>
    </nav>
<?php
}
$paginationHtml = ob_get_clean();

$stmt->close();

echo json_encode([
    'cards' => $cardsHtml,
    'pagination' => $paginationHtml
]);
