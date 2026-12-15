<div class="container">
    <h2 class="fw-bold mb-3">article</h2>

    <div class="row mb-2 align-items-center g-2">
        <div class="col-md-6">
            <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-lg"></i> Tambah Article
            </button>
        </div>
        <div class="col-md-6">
            <div class="input-group">
                <input type="text" id="search" class="form-control" placeholder="Cari Artikel...">
                <span class="input-group-text">
                    <i class="bi bi-search"></i>
                </span>
            </div>
        </div>
    </div>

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
                <tbody id="result">
                </tbody>
            </table>
        </div>
        <div id="pagination"></div>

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
    </div>
</div>

<script>
let currentKeyword = '';
let currentPage = 1;

function loadData(keyword = currentKeyword, page = currentPage) {
    currentKeyword = keyword;
    currentPage = page;

    $.ajax({
        url: "article_search.php",
        type: "POST",
        dataType: "json",
        data: {
            keyword: currentKeyword,
            page: currentPage
        },
        success: function(res) {
            $("#result").html(res.rows);
            $("#pagination").html(res.pagination);
        }
    });
}

loadData('', 1);

$("#search").on("keyup", function() {
    let keyword = $(this).val();
    if (keyword.length >= 3 || keyword.length === 0) {
        loadData(keyword, 1);
    }
});

$(document).on("click", "#pagination .page-btn", function(e) {
    e.preventDefault();
    if ($(this).closest(".page-item").hasClass("disabled")) {
        return;
    }
    let targetPage = parseInt($(this).data("page"), 10) || 1;
    loadData(currentKeyword, targetPage);
});
</script>

<?php
include_once "upload_foto.php";

if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = date("Y-m-d H:i:s");
    $username = $_SESSION['username'];
    $gambar = '';
    $nama_gambar = $_FILES['gambar']['name'];

    if ($nama_gambar != '') {
        $cek_upload = upload_foto($_FILES["gambar"]);
        if ($cek_upload['status']) {
            $gambar = $cek_upload['message'];
        } else {
            echo "<script>alert('" . addslashes($cek_upload['message']) . "'); document.location='admin.php?page=article';</script>";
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
