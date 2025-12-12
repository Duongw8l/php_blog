<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
//     header("Location: login.php");
//     exit();
// }
include 'db.php';

if (isset($_SESSION['user']) && !empty($_SESSION['user'])) {
    foreach ($_SESSION['user'] as $key) {
        $userRole = $key['role'];
        $userId = $key['id'];
    }
} else {
    $userRole = 'user';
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
            <div class="col-md-10 offset-md-1">
                <!-- Thông tin bài viết -->
                <article class="card shadow mb-4">



                    <?php
                    if (isset($_GET['id'])) {
                        $id = mysqli_real_escape_string($conn, $_GET['id']);

                        $sqlPosts = "SELECT posts.*, users.username , users.ho_ten
                            FROM posts 
                            INNER JOIN users ON posts.user_id = users.id
                            WHERE posts.id = {$id}  
                            ";

                        $resultPosts = mysqli_query($conn, $sqlPosts);

                        if ($resultPosts && mysqli_num_rows($resultPosts) > 0) {
                            while ($row = mysqli_fetch_assoc($resultPosts)) {
                                echo "<img src='{$row['thumbnail']}'
                                    class='card-img-top' style='max-height: 400px; object-fit: cover;' alt='Thumbnail'>

                                <div class='card-body'>
                                    <h1 class='card-title'>{$row['title']}</h1>
                                    <div class='mb-3'>
                                        <span class='badge bg-secondary'>
                                            <i class='bi bi-person'></i>{$row['ho_ten']}</span>
                                        <span class='badge bg-info'>
                                            <i class='bi bi-calendar'></i> {$row['created_at']} </span>
                                        <span class='badge bg-success'>{$row['status']}</span>
                                    </div>
                                    <hr>
                                    <div class='post-content'>{$row['content']}</div>

                                    <hr>

                                    <div class='d-flex justify-content-between'>
                                        <a href='index.php' class='btn btn-secondary'>
                                            <i class='bi bi-arrow-left'></i> Quay lại
                                        </a>";

                                foreach ($_SESSION['user'] as $key => $value) {
                                    if ($key === 'admin') {
                                        echo "<a href='admin/posts_pending.php' class='btn btn-primary'>
                                                <i class='bi bi-gear'></i> Quản lý bài viết
                                            </a>";
                                        echo "<div>
                                                <a href='edit_post.php?id={$row['id']}' class='btn btn-warning btn-sm'>
                                                    <i class='bi bi-pencil-square'></i> Sửa
                                                </a>

                                                <a href='delete_post.php?id={$row['id']}' 
                                                class='btn btn-danger btn-sm'
                                                onclick=\"return confirm('Xóa thật không?');\">
                                                    <i class='bi bi-trash'></i> Xóa
                                                </a>
                                            </div>";
                                    } else {
                                        if ($row['user_id'] === $userId) {
                                            echo "<div>
                                                <a href='edit_post.php?id={$row['id']}' class='btn btn-warning btn-sm'>
                                                    <i class='bi bi-pencil-square'></i> Sửa
                                                </a>

                                                <a href='delete_post.php?id={$row['id']}' 
                                                class='btn btn-danger btn-sm'
                                                onclick=\"return confirm('Xóa thật không?');\">
                                                    <i class='bi bi-trash'></i> Xóa
                                                </a>
                                            </div>";
                                        }
                                    }
                                }
                                echo "</div>            
                                </div>
                                </article>";
                            }
                        }
                    }
                    ?>
                    <!-- Phần bình luận -->
                    <div class="card shadow">
                        <div class="card-header bg-light">
                            <h4><i class="bi bi-chat-dots"></i> Bình luận </h4>
                        </div>
                        <div class="card-body">


                            <!-- Form thêm comment -->
                            <form method="POST" action="" class="mb-4">
                                <div class="mb-3">
                                    <input name="content" class="form-control" rows="3"
                                        placeholder="Nhập bình luận của bạn..." required>
                                </div>
                                <?php
                                if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
                                    echo "<a href='login.php'>Đăng nhập </a>";
                                } else {
                                    echo "<button type='submit' name='add_comment' class='btn btn-primary'>
                                        <i class='bi bi-send'></i> Gửi bình luận
                                    </button>";
                                }
                                ?>
                            </form>

                            <hr>

                            <!-- Danh sách comments -->
                            <?php

                            if (isset($_POST['add_comment'])) {

                                $comment = $_POST['content'] ?? '';

                                if (!empty($comment) && $userId > 0) {
                                    $sqlInsertComment = "INSERT INTO `comments`(`post_id`, `user_id`, `comment`) 
                                                        VALUES ('{$id}', '{$userId}', '{$comment}')";

                                    $resultInsertComment = mysqli_query($conn, $sqlInsertComment);

                                    if ($resultInsertComment) {
                                        echo "<script>
                                            window.location.href = 'post_detail.php?id=$id';
                                        </script>";
                                    } else {
                                        echo "Lỗi: " . mysqli_error($conn);
                                    }
                                } else {
                                    echo "<script>alert('Vui lòng nhập nội dung!');</script>";
                                }
                            }

                            $sqlComment = "SELECT comments.*, users.username, posts.title 
                                            FROM comments 
                                            INNER JOIN users ON comments.user_id = users.id
                                            INNER JOIN posts ON comments.post_id = posts.id";
                            $resultComment = mysqli_query($conn, $sqlComment);

                            if ($resultComment && mysqli_num_rows($resultComment) > 0) {
                                while ($rowComment = mysqli_fetch_assoc($resultComment)) {
                                    if ($rowComment['post_id'] === $id) {
                                        echo " <div class='comment-box'>
                                            <div class='d-flex justify-content-between align-items-start'>
                                                <div>
                                                    <strong>{$rowComment['username']}</strong>
                                                    <small class='text-muted'>
                                                        | <i class='bi bi-calendar'></i> {$rowComment['created_at']} </small>
                                                </div>";
                                        if (isset($_SESSION['user']) && !empty($_SESSION['user']) && $rowComment['user_id'] === $userId) {
                                            echo "<a href='post_detail.php?id={$id}&delete_comment={$rowComment['id']}'
                                                class='btn btn-sm btn-danger'
                                                onclick=\"return confirm('Bạn có chắc muốn xóa bình luận này?')\">
                                                <i class='bi bi-trash'></i>
                                            </a>";
                                        } else if ($userRole === 'admin') {
                                            echo "<a href='post_detail.php?id={$id}&delete_comment={$rowComment['id']}'
                                                class='btn btn-sm btn-danger'
                                                onclick=\"return confirm('Bạn có chắc muốn xóa bình luận này?')\">
                                                <i class='bi bi-trash'></i>{$rowComment['id']}
                                            </a>";
                                        }

                                        echo "</div>
                                            <p class='mt-2 mb-0'>{$rowComment['comment']}</p>
                                        </div>";
                                    }
                                }
                            }

                            if (isset($_GET['delete_comment'])) {
                                $deleteTargetComment = mysqli_real_escape_string($conn, $_GET['delete_comment']);

                                $sqlDeleteTargetComment = "DELETE FROM `comments` 
                                                        WHERE id = {$deleteTargetComment}";

                                $resultDeleteTargetComment = mysqli_query($conn, $sqlDeleteTargetComment);
                                if ($resultDeleteTargetComment) {
                                    // echo $id;
                                    echo "<script>
                                        alert('Đã xóa bình luận thành công!');
                                        window.location.href = 'post_detail.php?id=$id';
                                    </script>";
                                }
                            }

                            ?>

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