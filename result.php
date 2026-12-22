<?php
session_start();

$result = $_SESSION['result'] ?? "Chưa có kết quả thanh toán.";
unset($_SESSION['result']);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kết quả thanh toán</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #eaf2ff;
        }

        .result-box {
            max-width: 500px;
            margin: 120px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="result-box">

        <h2 class="text-success mb-4">Thanh toán thành công!</h2>

        <div class="alert alert-success">
            <?php echo htmlspecialchars($result); ?>
        </div>

        <a href="index.php" class="btn btn-primary">
            Quay lại thanh toán
        </a>

    </div>
</div>

</body>
</html>
