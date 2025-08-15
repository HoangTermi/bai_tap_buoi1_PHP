<?php
// Tạo thư mục uploads nếu chưa có
if (!is_dir('uploads')) {
    mkdir('uploads', 0777, true);
}

// Xử lý upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($_FILES["fileUpload"]["name"]);
    
    if (move_uploaded_file($_FILES["fileUpload"]["tmp_name"], $targetFile)) {
        echo "<p style='color:lime;'>Tệp " . htmlspecialchars(basename($_FILES["fileUpload"]["name"])) . " đã được tải lên thành công.</p>";
    } else {
        echo "<p style='color:red;'>Xin lỗi, đã có lỗi khi tải tệp.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài tập buổi 1</title>
    <style>
        body {
            background-color: black;
            font-family: Arial, sans-serif;
            color: white;
            text-align: center;
        }

        h1 {
            color: #7CFC00; /* xanh lá tươi */
        }

        .upload-box {
            border: 2px dashed #7CFC00;
            border-radius: 10px;
            width: 500px;
            margin: 20px auto;
            padding: 20px;
        }

        .upload-box h2 {
            color: white;
        }

        .upload-btn {
            background-color: #7CFC00;
            color: black;
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .upload-btn:hover {
            background-color: #6ee500;
        }
    </style>
</head>
<body>

    <h1>Bài tập buổi 1</h1>

    <?php for ($i = 1; $i <= 3; $i++): ?>
        <div class="upload-box">
            <h2>Mục <?php echo $i; ?></h2>
            <form method="post" enctype="multipart/form-data">
                <input type="file" name="fileUpload" required>
                <br><br>
                <button type="submit" class="upload-btn">Upload</button>
            </form>
        </div>
    <?php endfor; ?>

</body>
</html>
