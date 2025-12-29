<?php
include "koneksi.php";

// --- FUNGSI UPLOAD FOTO ---
function upload_foto($File)
{
    $uploadOk = 1;
    $hasil = array();
    $message = '';
    $FileName = $File['name'];
    $TmpLocation = $File['tmp_name'];
    $FileSize = $File['size'];
    $FileExt = strtolower(pathinfo($FileName, PATHINFO_EXTENSION));
    $Allowed = array('jpg', 'png', 'gif', 'jpeg');

    if ($FileSize > 500000) {
        $message .= "File terlalu besar, max 500KB. ";
        $uploadOk = 0;
    }
    if (!in_array($FileExt, $Allowed)) {
        $message .= "Hanya JPG, JPEG, PNG & GIF yang diizinkan. ";
        $uploadOk = 0;
    }

    if ($uploadOk == 1) {
        if (!is_dir("img")) {
            mkdir("img", 0755, true);
        }
        $NewName = date("YmdHis") . '.' . $FileExt;
        $UploadDestination = "img/" . $NewName;

        if (move_uploaded_file($TmpLocation, $UploadDestination)) {
            $message = $NewName;
            $hasil['status'] = true;
        } else {
            $message = "Gagal mengunggah file.";
            $hasil['status'] = false;
        }
    } else {
        $hasil['status'] = false;
    }
    $hasil['message'] = $message;
    return $hasil;
}

// --- PROSES SIMPAN / UPDATE ---
if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = date("Y-m-d H:i:s");
    $username = "admin";
    $id = isset($_POST['id']) ? $_POST['id'] : null;
    $gambar = isset($_POST['gambar_lama']) ? $_POST['gambar_lama'] : '';

    if ($_FILES['gambar']['name'] != '') {
        $upload = upload_foto($_FILES['gambar']);
        if ($upload['status']) {
            if ($gambar && file_exists("img/" . $gambar)) {
                unlink("img/" . $gambar);
            }
            $gambar = $upload['message'];
        } else {
            echo "<script>alert('" . $upload['message'] . "'); window.history.back();</script>";
            die();
        }
    }

    if ($id) {
        $stmt = $conn->prepare("UPDATE article SET judul=?, isi=?, gambar=?, tanggal=?, username=? WHERE id=?");
        $stmt->bind_param("sssssi", $judul, $isi, $gambar, $tanggal, $username, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO article (judul, isi, gambar, tanggal, username) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $judul, $isi, $gambar, $tanggal, $username);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Berhasil disimpan!'); window.location='admin.php?page=article';</script>";
    }
    $stmt->close();
}

// --- PROSES HAPUS ---
if (isset($_POST['hapus'])) {
    $id = $_POST['id'];
    $gambar = $_POST['gambar'];
    if ($gambar && file_exists("img/" . $gambar)) {
        unlink("img/" . $gambar);
    }

    $stmt = $conn->prepare("DELETE FROM article WHERE id=?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='admin.php?page=article';</script>";
    }
    $stmt->close();
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
    /* Mengatur body agar menjadi container flex vertikal */
    body {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        margin: 0;
    }

    /* Bagian container utama akan mengambil sisa ruang yang tersedia */
    .container {
        flex: 1 0 auto;
        padding-bottom: 50px;
        /* Memberi ruang agar tidak mepet ke footer */
    }

    /* Pengaturan footer agar selalu berada di bawah */
    footer {
        flex-shrink: 0;
        background-color: #212529;
        color: white;
        padding: 20px 0;
        width: 100%;
    }

    /* Memastikan tabel dan pagination rapi */
    .table-responsive {
        background: #fff;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, .06);
        margin-bottom: 30px;
    }
</style>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Manajemen Artikel</h4>
        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg"></i> Tambah Article
        </button>
    </div>

    <div id="article_data"></div>
</div>

<div class="modal fade" id="modalTambah" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Article</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" class="form-control" name="judul" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Isi</label>
                        <textarea class="form-control" name="isi" rows="5" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar</label>
                        <input type="file" class="form-control" name="gambar">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function () {
        load_data();
        function load_data(hlm) {
            $.ajax({
                url: "article_data.php",
                method: "POST",
                data: { hlm: hlm },
                success: function (data) {
                    $('#article_data').html(data);
                }
            });
        }
        $(document).on('click', '.halaman', function () {
            var hlm = $(this).attr("id");
            load_data(hlm);
        });
    });
</script>