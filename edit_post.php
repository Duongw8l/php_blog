<?php
if (session_start() === PHP_SESSION_NONE) {
    session_start();
}

// if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
//     header("Location: login.php");
//     exit();
// }
include 'db.php';
$targetFolder = 'uploads/';
$mess = '';

if (isset($_GET['id'])) {
    $idTarget = mysqli_real_escape_string($conn, $_GET['id']);
}

$sqlTargetDf = "SELECT * FROM `posts` WHERE id = {$idTarget}";
$resultTargetDf = mysqli_query($conn, $sqlTargetDf);

if ($resultTargetDf && mysqli_num_rows($resultTargetDf) > 0) {
    while ($rowDf = mysqli_fetch_assoc($resultTargetDf)) {
        $titleDf = $rowDf['title'];
        $contentDf = $rowDf['content'];
        $thumbnailDf = $rowDf['thumbnail'];
    }
}
if (isset($_POST['btnupdate'])) {
    $newTitle = $_POST['title'] ?? '';
    $newContent = $_POST['content'] ?? '';

    foreach ($_SESSION['user'] as $key) {
        $userId = $key['id'];
    }

    $newFileName = basename($_FILES['thumbnail']['name']);
    $newUploadTarget = $targetFolder . $newFileName;
    $newFileSize = $_FILES['thumbnail']['size'];

    if (!empty($newFileName) && $_FILES['thumbnail']['error'] === 0) {
        $targetFileChange = $thumbnailDf;
        if (file_exists($targetFileChange)) {
            unlink($targetFileChange);
        }

        if ($newFileSize < 20 * 1024 * 1024) {
            move_uploaded_file($_FILES['thumbnail']['tmp_name'], $newUploadTarget);

            $sqlUpdateFile = "UPDATE posts
                        SET `thumbnail`='{$newUploadTarget}'
                        WHERE id = $idTarget
                        ";
            $resultUpdateFile = mysqli_query($conn, $sqlUpdateFile);
        } else {
            $mess = "<p style='color: red ; font-weight: bold'>" . 'Chúc mừng bạn :)) Cật nhật bài viết thất bai!';
        }
    }

    $sqlUpdate =   "UPDATE `posts` SET 
                        `title`='{$newTitle}',
                        `content`='{$newContent}'
                        WHERE id = $idTarget
                        ";

    $resultUpdate = mysqli_query($conn, $sqlUpdate);

    if ($resultUpdate) {
        $mess =  "<p style='color: green ; font-weight: bold'>" . 'Chúc mừng bạn! Cật nhật bài viết thành công!';
    } else {
        $mess = "<p style='color: red ; font-weight: bold'>" . 'Chúc mừng bạn :)) Cật nhật bài viết thất bai!';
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
            <div class="col-md-8 offset-md-2">
                <div class="card shadow">
                    <div class="card-header bg-warning text-white">
                        <h4 class="mb-0"><i class="bi bi-pencil"></i> Chỉnh sửa bài viết</h4>
                    </div>
                    <div class="card-body">


                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Tiêu đề bài viết <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control" required
                                    value="<?php echo $titleDf ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nội dung bài viết <span class="text-danger">*</span></label>
                                <textarea name="content" class="form-control" rows="10" required><?php echo $contentDf; ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Ảnh thumbnail</label>
                                <input type="file" name="thumbnail" class="form-control" accept="image/jpeg,image/jpg,image/png,image/gif">
                                <small class="text-muted">Chấp nhận JPG, JPEG, PNG. Tối đa 2MB.</small>
                            </div>

                            <div class="alert alert-warning">
                                <i class="bi bi-info-circle"></i> Sau khi cập nhật, bài viết sẽ được gửi lại để admin duyệt.
                            </div>
                            <?php echo $mess; ?>
                            <button type="submit" name="btnupdate" class="btn btn-warning">
                                <i class="bi bi-save"></i> Cập nhật bài viết
                            </button>
                            <a href="my_posts.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Quay lại
                            </a>
                        </form>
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