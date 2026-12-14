<?php
session_start();
require_once "config.php";

$isAdminLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true
    && isset($_SESSION['username']) && $_SESSION['username'] === 'admin';

$articles = [];
$sql = "SELECT id, judul, isi, gambar, tanggal, username FROM article ORDER BY tanggal DESC";
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $articles[] = $row;
    }
}

$galleryItems = [];
$sqlGal = "SELECT id, judul, gambar FROM gallery ORDER BY tanggal DESC";
$resGal = $conn->query($sqlGal);
if ($resGal) {
    while ($rowGal = $resGal->fetch_assoc()) {
        if (!empty($rowGal['gambar']) && file_exists('img/' . $rowGal['gambar'])) {
            $galleryItems[] = [
                'judul' => $rowGal['judul'],
                'src' => 'img/' . rawurlencode($rowGal['gambar'])
            ];
        }
    }
}

if (count($galleryItems) === 0) {
    $galleryItems = [
        ['judul' => 'Classic Anime Car', 'src' => 'img/car.jpeg'],
        ['judul' => 'Classic Rally Car', 'src' => 'img/car2.jpeg'],
        ['judul' => 'Mecha', 'src' => 'img/mecha.jpeg']
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>My Journal</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
        <style>
            :root { --bs-primary: #0284c7; --bs-primary-rgb: 2, 132, 199; }
            body { background-color: #f0f9ff; color: #334155; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; transition: background-color 0.25s ease, color 0.25s ease; }
            .bg-custom-light { background-color: #e0f2fe; transition: background-color 0.25s ease; }
            .btn-custom { background-color: #0284c7; color: #ffffff; }
            .btn-custom:hover { background-color: #0369a1; color: #ffffff; }
            .card-custom { border: none; border-radius: 12px; transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.25s ease, color 0.25s ease; }
            .card-custom:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(2, 132, 199, 0.15) !important; }
            .card-article-img { height: 200px; width: 100%; object-fit: cover; }
            .modal-header { background-color: #e0f2fe; border-bottom: 2px solid #bae6fd; }
            #tanggalJam { font-size: 1rem; font-weight: 600; }
            .tanggal-posting { font-size: 0.85rem; }
            #scrollToTopBtn { position: fixed; bottom: 24px; right: 24px; width: 44px; height: 44px; border-radius: 50%; display: none; align-items: center; justify-content: center; z-index: 1050; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2); }

            body.dark-theme { background-color: #121212 !important; color: #f1f5f9 !important; }
            body.dark-theme .bg-white { background-color: #1e1e1e !important; color: #f1f5f9 !important; }
            body.dark-theme .bg-light { background-color: #181818 !important; color: #f1f5f9 !important; }
            body.dark-theme .bg-custom-light { background-color: #1f2937 !important; color: #f1f5f9 !important; }
            body.dark-theme .navbar { background-color: #1a1a1a !important; }
            body.dark-theme .navbar .navbar-brand, body.dark-theme .navbar .nav-link { color: #f1f5f9 !important; }
            body.dark-theme .card { background-color: #242424 !important; color: #f1f5f9 !important; }
            body.dark-theme h1, body.dark-theme h2, body.dark-theme h3, body.dark-theme h5, body.dark-theme .text-dark { color: #f8fafc !important; }
            body.dark-theme .text-secondary, body.dark-theme .text-muted { color: #cbd5e1 !important; }
            body.dark-theme .modal-content, body.dark-theme .modal-footer { background-color: #1e1e1e !important; color: #f1f5f9 !important; }
            body.dark-theme .modal-header { background-color: #27272a !important; border-bottom-color: #3f3f46 !important; }
        </style>
    </head>
    <body id="schedule" class="bg-light">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm sticky-top">
            <div class="container">
                <a class="navbar-brand fw-bold text-primary fs-4" href="#home"><i class="bi bi-journal-bookmark-fill me-2"></i>Journal Saya</a>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto fw-semibold align-items-md-center">
                        <li class="nav-item">
                            <a class="nav-link" href="#home">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#article">Article</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#gallery">Gallery</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#jadwal">Schedule</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#profile">Profile</a>
                        </li>
                        <?php if ($isAdminLoggedIn): ?>
                            <li class="nav-item">
                                <a class="nav-link text-primary fw-bold" href="admin.php?page=article">Admin</a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item ms-md-3 mt-2 mt-md-0 d-flex gap-2">
                            <?php if ($isAdminLoggedIn): ?>
                                <a href="logout.php" class="btn btn-outline-secondary btn-sm" title="Logout">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </a>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-primary btn-sm" title="Login">
                                    <i class="bi bi-box-arrow-in-right"></i> Login
                                </a>
                            <?php endif; ?>
                            <button id="btnDark" type="button" class="btn btn-dark btn-sm" title="Dark Mode">
                                <i class="bi bi-moon-stars-fill"></i> Dark
                            </button>
                            <button id="btnLight" type="button" class="btn btn-danger btn-sm" title="Light Mode">
                                <i class="bi bi-sun-fill"></i> Light
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <section id="home" class="py-5 bg-custom-light">
            <div class="container">
                <div class="row align-items-center flex-column-reverse flex-md-row g-4">
                    <div class="col-md-7 text-center text-md-start">
                        <h1 class="display-5 fw-bold text-dark mb-3">Selamat Datang di My Journal</h1>
                        <p class="lead text-secondary mb-4">
                            Tempat berbagi kisah, catatan harian, artikel informatif, dan dokumentasi momen-momen berharga dalam tampilan yang bersih serta modern.
                        </p>
                        <p id="tanggalJam" class="text-dark mb-4"></p>
                        <a href="#article" class="btn btn-custom btn-lg px-4 rounded-pill shadow-sm">
                            Mulai Membaca <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="col-md-5 text-center">
                        <img src="img/vector%20profile.jpeg" alt="Image" class="img-fluid rounded-4 shadow-sm" style="max-height: 320px; width: 100%; object-fit: cover;">
                    </div>
                </div>
            </div>
        </section>

        <section id="article" class="py-5 bg-white">
            <div class="container">
                <h2 class="text-center fw-bold text-dark mb-4">Article</h2>
                <div class="row g-4">
                    <?php if (count($articles) > 0): ?>
                        <?php foreach ($articles as $art): ?>
                            <?php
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
                                            <i class="bi bi-calendar3 me-1"></i>Diposting: <span></span>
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
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12 text-center py-4">
                            <p class="text-muted mb-0">Belum ada artikel yang dipublikasikan. Silakan login sebagai admin untuk menambahkan artikel.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <section id="gallery" class="py-5 bg-custom-light">
            <div class="container">
                <h2 class="text-center fw-bold text-dark mb-4"><b>AI Image Gallery</b></h2>
                <div class="row justify-content-center">
                    <div class="col-12 col-lg-10">
                        <div id="journalGalleryCarousel" class="carousel slide shadow-sm rounded-4 overflow-hidden" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                <?php foreach ($galleryItems as $idx => $item): ?>
                                    <button type="button" data-bs-target="#journalGalleryCarousel" data-bs-slide-to="<?= $idx ?>" <?= $idx === 0 ? 'class="active"' : '' ?>></button>
                                <?php endforeach; ?>
                            </div>
                            <div class="carousel-inner" style="max-height: 420px;">
                                <?php foreach ($galleryItems as $idx => $item): ?>
                                    <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                                        <img src="<?= $item['src'] ?>" class="d-block rounded-4 w-100" style="max-height: 420px; object-fit: cover;" alt="<?= htmlspecialchars($item['judul'], ENT_QUOTES, 'UTF-8') ?>">
                                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded-3 p-2">
                                            <h5><?= htmlspecialchars($item['judul'], ENT_QUOTES, 'UTF-8') ?></h5>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#journalGalleryCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#journalGalleryCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-white py-5" id="jadwal">
            <div class="container">
                <h2 class="text-center mb-4"><b>Jadwal Kuliah</b></h2>
                <div class="row g-4">
                    <div class="col-12 col-lg-4 col-md-6">
                        <div class="card shadow h-100">
                            <h3 class="card-header h5 bg-primary text-white fw-bold text-center">SENIN</h3>
                            <div class="card-body text-center">
                                <p class="fw-bold mb-1">KRIPTOGRAFI</p>
                                <p class="mb-1">Jam : 18.30-21.00</p>
                                <p class="mb-0">Lokasi : Kulino</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4 col-md-6">
                        <div class="card shadow h-100">
                            <h3 class="bg-success card-header fw-bold h5 text-center text-white">SELASA</h3>
                            <div class="card-body text-center">
                                <p class="fw-bold mb-1">PEMROGRAMAN BERBASIS WEB</p>
                                <p class="mb-1">Jam : 18.30-20.10</p>
                                <p class="mb-0">Lokasi : Kulino</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4 col-md-6">
                        <div class="card shadow h-100">
                            <h3 class="card-header h5 bg-primary text-white fw-bold text-center">RABU</h3>
                            <div class="card-body text-center">
                                <p class="fw-bold mb-1">FISIKA</p>
                                <p class="mb-2">Jam : 18.30-20.10 &middot; Lokasi : Kulino</p>
                                <p class="fw-bold mb-1">PENAMBANGAN DATA</p>
                                <p class="mb-0">Jam : 18.30-20.10 &middot; Lokasi : Kulino</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4 col-md-6">
                        <div class="card shadow h-100">
                            <h3 class="bg-success card-header fw-bold h5 text-center text-white">KAMIS</h3>
                            <div class="card-body text-center">
                                <p class="fw-bold mb-1">LOGIKA INFORMATIKA</p>
                                <p class="mb-2">Jam : 15.30-18.00 &middot; Lokasi : Kulino</p>
                                <p class="fw-bold mb-1">KALKULUS / REKAYASA PERANGKAT LUNAK / SISTEM OPERASI</p>
                                <p class="mb-0">Jam : 18.30-21.00 &middot; Lokasi : Kulino</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-custom-light py-5" id="profile">
            <div class="container">
                <div class="row align-items-center g-4">
                    <div class="col-12 col-md-4 text-center">
                        <img src="img/pp.png" alt="Fajar Pradipta ZN" width="180" height="180" class="rounded-circle shadow-sm" style="object-fit: cover;">
                    </div>
                    <div class="col-12 col-md-8">
                        <h3 class="fw-bold">Fajar Pradipta ZN</h3>
                        <p class="mb-1">A11.2025.16594</p>
                        <p class="mb-1">FAKULTAS : S1 TEKNIK INFORMATIKA</p>
                        <p class="mb-1">CONTACT : +6282242425901</p>
                        <p class="mb-0">EMAIL : fajar.pradiptazn@gmail.com</p>
                    </div>
                </div>
            </div>
        </section>

        <footer class="bg-white border-top py-4">
            <div class="container text-center">
                <p class="mb-0 text-muted">&copy; 2026 <strong>Fajar Pradipta ZN</strong>. All Rights Reserved.</p>
            </div>
        </footer>

        <button id="scrollToTopBtn" type="button" class="btn btn-danger" title="Scroll to Top" aria-label="Scroll to Top">
            <i class="bi bi-arrow-up"></i>
        </button>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script type="text/javascript">
            function tampilkanTanggalJam() {
                const waktu = new Date();
                const tanggal = waktu.getDate() + "/" + (waktu.getMonth() + 1) + "/" + waktu.getFullYear();
                const jam =
                    String(waktu.getHours()).padStart(2, "0") + ":" +
                    String(waktu.getMinutes()).padStart(2, "0") + ":" +
                    String(waktu.getSeconds()).padStart(2, "0");

                document.getElementById("tanggalJam").innerHTML = tanggal + " " + jam;
            }

            tampilkanTanggalJam();
            setInterval(tampilkanTanggalJam, 1000);

            const daftarTanggalPosting = document.getElementsByClassName("tanggal-posting");
            for (let i = 0; i < daftarTanggalPosting.length; i++) {
                const rawTanggal = daftarTanggalPosting[i].getAttribute("data-tanggal");
                const tglObj = rawTanggal ? new Date(rawTanggal + "T00:00:00") : new Date();
                const tglTerformat =
                    tglObj.getDate() + "/" + (tglObj.getMonth() + 1) + "/" + tglObj.getFullYear();
                const targetSpan = daftarTanggalPosting[i].querySelector("span");
                if (targetSpan) {
                    targetSpan.innerHTML = tglTerformat;
                }
            }

            const scrollToTopBtn = document.getElementById("scrollToTopBtn");

            window.addEventListener("scroll", function () {
                if (window.scrollY > 200) {
                    scrollToTopBtn.style.display = "flex";
                } else {
                    scrollToTopBtn.style.display = "none";
                }
            });

            scrollToTopBtn.addEventListener("click", function () {
                window.scrollTo({
                    top: 0,
                    behavior: "smooth"
                });
            });

            const btnDark = document.getElementById("btnDark");
            const btnLight = document.getElementById("btnLight");

            btnDark.addEventListener("click", function () {
                document.body.classList.add("dark-theme");
            });

            btnLight.addEventListener("click", function () {
                document.body.classList.remove("dark-theme");
            });
        </script>
    </body>
</html>