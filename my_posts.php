<?php
if (session_start() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
include 'db.php';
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
                                </li>
                                <li class='nav-item'>
                                        <li class='nav-item dropdown'>
                                        <a class='nav-link dropdown-toggle' href='#' id='userMenu' role='button' 
                                        data-bs-toggle='dropdown' aria-expanded='false'>
                                            <i class='bi bi-person-circle'></i> ";
                        foreach ($_SESSION['user'] as $key => $value) {
                            echo $key;
                        }
                        echo "</a>

                                        <ul class='dropdown-menu dropdown-menu-end' aria-labelledby='userMenu'>
                                            <li>
                                                <a class='dropdown-item' href='logout.php'>
                                                    <i class='bi bi-door-open'></i> Đăng xuất
                                                </a>
                                            </li>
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
                <h2><i class="bi bi-file-earmark-text"></i> Bài viết của tôi</h2>
                <hr>

                <a href="post_create.php" class="btn btn-primary mb-3">
                    <i class="bi bi-plus-circle"></i> Tạo bài viết mới
                </a>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Tiêu đề</th>
                                <th>Trạng thái</th>
                                <th>Ngày tạo</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($_SESSION['user'] as $key) {
                                $userId = $key['id'];
                            }

                            $sqlYouPosts = "SELECT * FROM `posts` WHERE user_id = {$userId}";
                            $resultYouPosts = mysqli_query($conn, $sqlYouPosts);

                            if ($resultYouPosts && mysqli_num_rows($resultYouPosts) > 0) {
                                while ($rowYouPosts = mysqli_fetch_assoc($resultYouPosts)) {
                                    echo "<tr>
                                <td>
                                    <a href='post_detail.php?id={$rowYouPosts['id']}'>{$rowYouPosts['title']}</a>
                                </td>
                                <td>
                                    <span class='badge bg-success badge-status'>{$rowYouPosts['status']}</span>
                                </td>
                                <td>2{$rowYouPosts['created_at']}</td>
                                <td>
                                    <a href='edit_post.php?id={$rowYouPosts['id']}' class='btn btn-sm btn-warning'>
                                        <i class='bi bi-pencil'></i> Sửa
                                    </a>
                                    <a href='post_delete.php?id={$rowYouPosts['id']}'
                                        class='btn btn-sm btn-danger'
                                        onclick=\"return confirm('Bạn có chắc muốn xóa bài viết này?')\">
                                        <i class='bi bi-trash'></i> Xóa
                                    </a>
                                </td>
                            </tr>";
                                }
                            }
                            ?>

                        </tbody>
                    </table>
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