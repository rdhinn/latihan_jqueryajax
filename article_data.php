<?php
include "koneksi.php"; // Baris wajib agar data tidak hilang

// 1. Logika Perhitungan Pagination
$hlm = (isset($_POST['hlm'])) ? $_POST['hlm'] : 1; // Mengambil halaman aktif dari AJAX
$limit = 3; // Menampilkan hanya 3 artikel per halaman
$limit_start = ($hlm - 1) * $limit; // Menghitung offset data

// 2. Query Ambil Data dengan LIMIT bertahap
$sql = "SELECT * FROM article ORDER BY tanggal DESC LIMIT $limit_start, $limit"; // Menampilkan data secara bertahap
$hasil = $conn->query($sql);
?>

<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>No</th>
                <th class="w-25">Judul</th>
                <th class="w-50">Isi</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = $limit_start + 1; // Penomoran berlanjut sesuai halaman
            while ($row = $hasil->fetch_assoc()) {
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td>
                        <strong><?= $row['judul'] ?></strong><br>
                        <small class="text-muted">pada: <?= $row['tanggal'] ?><br>oleh: <?= $row['username'] ?></small>
                    </td>
                    <td><?= $row['isi'] ?></td>
                    <td>
                        <?php if ($row['gambar'] && file_exists("img/" . $row['gambar'])) { ?>
                            <img src="img/<?= $row['gambar'] ?>" style="width:100px; border-radius:12px;">
                        <?php } ?>
                    </td>
                    <td class="text-center text-nowrap">
                        <button class="btn btn-success btn-sm" data-bs-toggle="modal"
                            data-bs-target="#modalEdit<?= $row["id"] ?>">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                            data-bs-target="#modalHapus<?= $row["id"] ?>">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>

                <div class="modal fade" id="modalEdit<?= $row["id"] ?>" tabindex="-1">
                </div>
                <div class="modal fade" id="modalHapus<?= $row["id"] ?>" tabindex="-1">
                </div>

            <?php } ?>
        </tbody>
    </table>

    <hr>

    <?php
    $sql1 = "SELECT * FROM article"; // Mencari jumlah keseluruhan data
    $hasil1 = $conn->query($sql1);
    $total_records = $hasil1->num_rows; // Mendapatkan total data artikel
    ?>
    <div class="d-flex justify-content-between align-items-center">
        <p class="text-muted">Total article : <?php echo $total_records; ?></p>

        <nav class="mb-2">
            <ul class="pagination justify-content-end">
                <?php
                $jumlah_page = ceil($total_records / $limit); // Menentukan berapa halaman yang tersedia
                $jumlah_number = 1; // Jumlah nomor halaman ke kanan dan kiri dari halaman aktif
                $start_number = ($hlm > $jumlah_number) ? $hlm - $jumlah_number : 1;
                $end_number = ($hlm < ($jumlah_page - $jumlah_number)) ? $hlm + $jumlah_number : $jumlah_page;

                // Tombol First dan Previous
                if ($hlm == 1) {
                    echo '<li class="page-item disabled"><a class="page-link" href="#">First</a></li>';
                    echo '<li class="page-item disabled"><a class="page-link" href="#"><span aria-hidden="true">&laquo;</span></a></li>';
                } else {
                    $link_prev = ($hlm > 1) ? $hlm - 1 : 1;
                    echo '<li class="page-item halaman" id="1"><a class="page-link" href="#">First</a></li>';
                    echo '<li class="page-item halaman" id="' . $link_prev . '"><a class="page-link" href="#"><span aria-hidden="true">&laquo;</span></a></li>';
                }

                // Tombol Angka (Numbering)
                for ($i = $start_number; $i <= $end_number; $i++) {
                    $link_active = ($hlm == $i) ? ' active' : '';
                    echo '<li class="page-item halaman ' . $link_active . '" id="' . $i . '"><a class="page-link" href="#">' . $i . '</a></li>';
                }

                // Tombol Next dan Last
                if ($hlm == $jumlah_page || $total_records == 0) {
                    echo '<li class="page-item disabled"><a class="page-link" href="#"><span aria-hidden="true">&raquo;</span></a></li>';
                    echo '<li class="page-item disabled"><a class="page-link" href="#">Last</a></li>';
                } else {
                    $link_next = ($hlm < $jumlah_page) ? $hlm + 1 : $jumlah_page;
                    echo '<li class="page-item halaman" id="' . $link_next . '"><a class="page-link" href="#"><span aria-hidden="true">&raquo;</span></a></li>';
                    echo '<li class="page-item halaman" id="' . $jumlah_page . '"><a class="page-link" href="#">Last</a></li>';
                }
                ?>
            </ul>
        </nav>
    </div>
</div>