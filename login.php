<?php
//memulai session atau melanjutkan session yang sudah ada
session_start();

//menyertakan code dari file koneksi
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['user'];

    //menggunakan fungsi enkripsi md5 supaya sama dengan password  yang tersimpan di database
    $password = md5($_POST['pass']);

    //prepared statement
    $stmt = $conn->prepare("SELECT username 
                          FROM user 
                          WHERE username=? AND password=?");

    //parameter binding 
    $stmt->bind_param("ss", $username, $password);//username string dan password string

    //database executes the statement
    $stmt->execute();

    //menampung hasil eksekusi
    $hasil = $stmt->get_result();

    //mengambil baris dari hasil sebagai array asosiatif
    $row = $hasil->fetch_array(MYSQLI_ASSOC);

    //check apakah ada baris hasil data user yang cocok
    if (!empty($row)) {
        //jika ada, simpan variable username pada session
        $_SESSION['username'] = $row['username'];

        //mengalihkan ke halaman admin
        header("location:admin.php");
    } else {
        //jika tidak ada (gagal), alihkan kembali ke halaman login
        header("location:login.php");
    }

    //menutup koneksi database
    $stmt->close();
    $conn->close();
} else {
    ?>
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Login | My Daily Journal</title>

        <!-- Bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

        <style>
            body {
                background: linear-gradient(145deg, #f2f2f2, #ffffff);
                height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                font-family: "Poppins", sans-serif;
            }

            .login-card {
                border-radius: 35px;
                padding: 40px;
                background: #fff;
                box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
                transition: transform .3s ease;
            }

            .login-card:hover {
                transform: translateY(-5px);
            }

            .form-control {
                border-radius: 15px;
                padding: 12px 15px;
                border: 1.5px solid #ddd;
                transition: .2s ease;
            }

            .form-control:focus {
                border-color: #db2f41;
                box-shadow: 0 0 8px rgba(219, 47, 65, 0.3);
            }

            .btn-login {
                background: #db2f41;
                border: none;
                padding: 12px;
                border-radius: 15px;
                font-weight: 600;
            }

            .btn-login:hover {
                background: #b01f31;
            }

            .icon-user {
                color: #db2f41;
            }
        </style>
    </head>

    <body>

        <div class="container">
            <div class="col-12 col-sm-8 col-md-5 mx-auto">

                <div class="login-card">
                    <div class="text-center mb-3">
                        <i class="bi bi-person-circle display-4 icon-user"></i>
                        <p class="mt-2 fs-5 fw-semibold">My Daily Journal</p>
                        <hr>
                    </div>



                    <form action="" method="post">

                        <input type="text" name="user" class="form-control mb-3" placeholder="Username" required>

                        <input type="password" name="pass" class="form-control mb-3" placeholder="Password" required>

                        <button type="submit" class="btn btn-login w-100">
                            Login
                        </button>

                    </form>

                </div>

            </div>
        </div>

    </body>

    </html>

    <?php
}
?>