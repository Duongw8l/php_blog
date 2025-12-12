<?php
if (session_start() === PHP_SESSION_NONE) {
    session_start();
}
include 'db.php';

$username = '';
$hoTen = '';
$pass = '';
$cPass = '';
$error = [];
$done = '';

if (isset($_POST['btnregister'])) {
    $username = $_POST['username'] ?? '';
    $hoTen = $_POST['full_name'] ?? '';
    $pass = $_POST['password'] ?? '';
    $cPass = $_POST['confirm_password'] ?? '';

    if (strlen($username) < 3) {
        $error[] = "<p style='color: red; font-weight: bold'>" . "Tài khoản Tối thiểu 3 ký tự!";
    }
    if (strlen($pass) < 6) {
        $error[] = "<p style='color: red; font-weight: bold'>" . "Mật khẩu Tối thiểu 6 ký tự!";
    }
    if ($cPass !== $pass) {
        $error[] = "<p style='color: red; font-weight: bold'>" . "Mật khẩu bạn nhập lại phải giống với mật khẩu trước đó!";
    }

    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $error[] = "<p style='color: red; font-weight: bold'>Tài khoản đã được đăng ký!</p>";
    }


    if (empty($error)) {
        $sqlInsert = "  INSERT INTO `users`( `username`, `ho_ten`, `password`) 
                        VALUES ('{$username}','{$hoTen}','{$pass}')";

        $resultInsert = mysqli_query($conn, $sqlInsert);

        if ($resultInsert) {
            $done = "<p style='color: green; font-weight: bold'>" . "Chúc mừng!Tài khoản của bạn đã được đăng ký thành công :)";
        }
    }
}



?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Blog - Hệ thống Blog Sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        html,
        body {
            height: 100%;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main.container {
            flex: 1 0 auto;
        }

        footer {
            margin-top: auto;
        }

        .navbar-brand {
            font-weight: bold;
        }

        .post-thumbnail {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .comment-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .badge-status {
            font-size: 0.85em;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-journal-text"></i> Mini Blog
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <!-- Menu User/Guest -->
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="bi bi-house-door"></i> Trang chủ
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="login.php">
                            <i class="bi bi-box-arrow-in-right"></i> Đăng nhập
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">
                            <i class="bi bi-person-plus"></i> Đăng ký
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-4">

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="bi bi-person-plus"></i> Đăng ký tài khoản</h4>
                    </div>
                    <div class="card-body">

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Tên đăng nhập</label>
                                <input type="text" name="username" class="form-control" required
                                    value="">
                                <small class="text-muted">Tối thiểu 3 ký tự</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Họ và tên</label>
                                <input type="text" name="full_name" class="form-control" required
                                    value="">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Mật khẩu</label>
                                <input type="password" name="password" class="form-control" required>
                                <small class="text-muted">Tối thiểu 6 ký tự</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Xác nhận mật khẩu</label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100" name="btnregister">
                                <i class="bi bi-person-plus"></i> Đăng ký
                            </button>
                        </form>

                        <?php
                        if (!empty($error)) {
                            foreach ($error as $loi) {
                                echo $loi . "<br>";
                            }
                        } else {
                            echo $done;
                        }
                        ?>

                        <hr>
                        <p class="text-center mb-0">
                            Đã có tài khoản? <a href="login.php">Đăng nhập ngay</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <footer class="bg-light text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">&copy; 2025 Mini Blog - Hệ thống Blog cho Sinh viên</p>
            <!-- <p class="mb-0 text-muted">Phát triển bởi PHP thuần + MySQLi + Bootstrap 5</p> -->
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>