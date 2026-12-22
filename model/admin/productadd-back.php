<?php
require_once 'connect.php';

if (isset($_POST['addProduct'])) {
    $namePr = trim($_POST['txtName'] ?? '');
    $categoryPr = (int)($_POST['category'] ?? 0);
    $pricePr = (float)($_POST['txtPrice'] ?? 0);
    $salePricePr = (int)($_POST['txtSalePrice'] ?? 0);
    $quantityPr = (int)($_POST['txtNumber'] ?? 0);
    $keywordPr = trim($_POST['txtKeyword'] ?? '');
    $descriptPr = trim($_POST['txtDescript'] ?? '');
    $status = (int)($_POST['status'] ?? 0);

    $image = '';
    $uploadOk = 0;

    if (!empty($_FILES['FileImage']['name'])) {
        $originalName = basename($_FILES['FileImage']['name']);
        $check = @getimagesize($_FILES['FileImage']['tmp_name']);

        if ($check !== false) {
            // Tạo thư mục uploads nếu chưa có
            $uploadDir = __DIR__ . '/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Tránh trùng tên file ảnh
            $safeName = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $originalName);
            $targetFile = $uploadDir . $safeName;

            if (move_uploaded_file($_FILES['FileImage']['tmp_name'], $targetFile)) {
                $image = $safeName;
                $uploadOk = 1;
            } else {
                header('Location: product-add.php?notimage=notimage');
                exit();
            }
        } else {
            header('Location: product-add.php?notimage=notimage');
            exit();
        }
    } else {
        header('Location: product-add.php?notimage=notimage');
        exit();
    }

    if ($uploadOk === 1 && isset($conn) && $conn instanceof mysqli) {
        $sql = "INSERT INTO products (name, category_id, image, description, price, saleprice, created, quantity, keyword, status)
                VALUES (?, ?, ?, ?, ?, ?, NOW(), ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                'sissdiisi',
                $namePr,
                $categoryPr,
                $image,
                $descriptPr,
                $pricePr,
                $salePricePr,
                $quantityPr,
                $keywordPr,
                $status
            );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header('Location: product-list.php?addps=success');
            exit();
        }
            mysqli_stmt_close($stmt);
        }
    }

    header('Location: product-add.php?addpf=fail');
    exit();
}

header('Location: product-add.php');
exit();