<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'db.php';

if (isset($_SESSION['user']) && !empty($_SESSION['user'])) {
    foreach ($_SESSION['user'] as $key) {
        $userRole = $key['role'];
    }
} else {
    $userRole = 'user';
}
$isLogin = fn() => isset($_SESSION['user']) && !empty($_SESSION['user']);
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

                    <?php
                    if (isset($_SESSION['user'])) {
                        echo "  <li class='nav-item'>
                                    <a class='nav-link' href='post_create.php'>
                                        <i class='bi bi-plus-circle'></i> Tạo bài viết
                                    </a>
                                </li>
                                <li class='nav-item'>
                                    <a class='nav-link' href='my_posts.php'>
                                        <i class='bi bi-file-earmark-text'></i> Bài viết của tôi
                                    </a>
                                </li>";

                        if ($userRole === 'admin') {
                            echo "<li class='nav-item'>
                                <a class='nav-link' href='admin/posts_pending.php'>
                                    <i class='bi bi-house-door'></i> Bài chờ duyệt
                                </a>
                            </li>";
                            echo "<li class='nav-item'>
                                <a class='nav-link' href='admin/admin.php'>
                                    <i class='bi bi-house-door'></i> Trang chủ Admin
                                </a>
                            </li>";
                        }


                        echo   "<li class='nav-item'>
                                        <li class='nav-item dropdown'>
                                        <a class='nav-link dropdown-toggle' href='#' id='userMenu' role='button' 
                                        data-bs-toggle='dropdown' aria-expanded='false'>
                                            <i class='bi bi-person-circle'></i> ";
                        foreach ($_SESSION['user'] as $key => $value) {
                            echo $key;
                        }
                        echo "</a>

                                        <ul class='dropdown-menu dropdown-menu-end' aria-labelledby='userMenu'>
                                            <li>";
                       	if($isLogin()){
                            echo                   "<a class='dropdown-item' href='logout.php'>
                                                    <i class='bi bi-door-open'></i> Đăng xuất
                                                </a>";
                        }else{
                            echo                   "<a class='dropdown-item' href='login.php'>
                                                    <i class='bi bi-door-open'></i> Đăng nhập
                                                </a>";
                        }
                       echo             "</li>
                                        </ul>
                                    </li>
                                </li>";
                    } else {
                        echo "<li class='nav-item'>
                                <a class='nav-link' href='login.php'>
                                    <i class='bi bi-box-arrow-in-right'></i> Đăng nhập
                                </a>
                            </li>
                            <li class='nav-item'>
                                <a class='nav-link' href='register.php'>
                                    <i class='bi bi-person-plus'></i> Đăng ký
                                </a>
                            </li>";
                    }
                    ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-4">

        <div class="row">
            <div class="col-md-12">
                <h2><i class="bi bi-house-door"></i> Trang chủ - Danh sách bài viết</h2>
                <hr>

                <!-- Form tìm kiếm -->
                <form method="GET" action="" class="mb-4">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Tìm kiếm bài viết theo tiêu đề..."
                            value="">
                        <button type="submit" name="btnSearch" class="btn btn-primary">
                            <i class="bi bi-search"></i> Tìm kiếm
                        </button>
                    </div>
                </form>


                <div class="row">
                    <?php
                    $keyword = $_GET['search'] ?? '';
                    $searchNotification = "";
                    $dem = 0;
                    if ($keyword) {
                        $keyword = mysqli_real_escape_string($conn, $keyword); // tránh SQL injection

                        $sqlPosts = "SELECT *, posts.created_at AS time FROM posts INNER JOIN users ON posts.user_id = users.id 
                                    WHERE title LIKE '%$keyword%' 
                                    OR content LIKE '%$keyword%' 
                                    ORDER BY time DESC";

                        $resultPosts = mysqli_query($conn, $sqlPosts);

                        $sqlCount = "SELECT COUNT(*) as total FROM posts 
                                    WHERE title LIKE '%$keyword%' OR content LIKE '%$keyword%'";

                        $resultCount = $conn->query($sqlCount);
                        $totalPosts = $resultCount->fetch_assoc()['total'];

                        $searchNotification = "Có" . " " . "<b>" .  $totalPosts . "</b>" . " " . "kết quả cho từ khóa: " . "<b>" . $keyword . "</b>";
                    } else {
                        $sqlPosts = "SELECT posts.*, users.username , users.ho_ten
                                    FROM posts 
                                    INNER JOIN users ON posts.user_id = users.id
                                    ORDER BY posts.id DESC
                                    ";
                        $resultPosts = mysqli_query($conn, $sqlPosts);
                    }


                    if ($searchNotification !== "") {
                        echo "<div class='alert alert-info' role='alert'>{$searchNotification}</div>";
                    }

                    if ($resultPosts && mysqli_num_rows($resultPosts) > 0) {
                        while ($rowPosts = mysqli_fetch_assoc($resultPosts)) {

                            if ($rowPosts['status'] === 'đã duyệt') {
                                echo "<div class='col-md-12 mb-4'>
                                    <div class='card shadow-sm'>
                                        <div class='row g-0'>
                                            <div class='col-md-4'>
                                                <img src='{$rowPosts['thumbnail']}'
                                                    class='post-thumbnail rounded-start' alt='Thumbnail'>
                                            </div>
                                            <div class='col-md-8'>
                                                <div class='card-body'>
                                                    <h5 class='card-title'>
                                                        <a href=\"post_detail.php?id={$rowPosts['id']}\" class='text-decoration-none'>
                                                        {$rowPosts['title']} </a>
                                                    </h5>
                                                    <p class='card-text'>{$rowPosts['content']}</p>
                                                    <p class='card-text'>
                                                        <small class='text-muted'>
                                                            <i class='bi bi-person'></i> {$rowPosts['ho_ten']} |
                                                            <i class='bi bi-calendar'></i> {$rowPosts['created_at']} </small>
                                                    </p>
                                                    <a href=\"post_detail.php?id={$rowPosts['id']}\" class='btn btn-primary btn-sm'>
                                                        <i class='bi bi-book'></i> Đọc tiếp
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>";
                            }
                        }
                    } else {
                        echo "<div class='alert alert-warning text-center'>
                            <i class='bi bi-exclamation-triangle'></i> Chưa có bài viết nào hoặc không tìm thấy kết quả phù hợp.
                        </div>";
                    }
                    ?>
                </div>

                <!-- Phân trang -->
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