<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ . '/connect.php';
    error_reporting(2);

    // Đếm số lượt liên hệ mới
    $resultContacts = 0;
    if (isset($conn)) {
        $sqlContacts = "SELECT COUNT(*) AS newContacts FROM contacts WHERE status = 0";
        $resContacts = mysqli_query($conn, $sqlContacts);
        if ($resContacts) {
            $row = mysqli_fetch_assoc($resContacts);
            $resultContacts = (int)($row['newContacts'] ?? 0);
            mysqli_free_result($resContacts);
        }
    }

    // Đếm đơn đặt hàng mới
    $newOrders = 0;
    if (isset($conn)) {
        $sqlOrder = "SELECT COUNT(*) AS newOrders FROM view_groupby_idorder WHERE status = 0";
        $resOrder = mysqli_query($conn, $sqlOrder);
        if ($resOrder) {
            $rowOrder = mysqli_fetch_assoc($resOrder);
            $newOrders = (int)($rowOrder['newOrders'] ?? 0);
            mysqli_free_result($resOrder);
        }
    }
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Fashion MyLiShop</title>
    <link rel="icon" type="image/png" href="../images/logohong.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="bower_components/metisMenu/dist/metisMenu.min.css" rel="stylesheet">
    <link href="dist/css/sb-admin-2.css" rel="stylesheet">
    <link href="bower_components/datatables-plugins/integration/bootstrap/3/dataTables.bootstrap.css" rel="stylesheet">
    <link href="bower_components/datatables-responsive/css/dataTables.responsive.css" rel="stylesheet">
    <style type="text/css">
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #f8fafc;
            color: #222;
            font-family: Arial, Helvetica, sans-serif;
        }

        /* Sidebar tối cố định bên trái */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 220px;
            height: 100vh;
            overflow-y: auto;
            background: #2f3b4c;
            color: #cbd5e1;
            padding-bottom: 24px;
            z-index: 100;
        }
        .brand {
            padding: 14px 16px;
            text-align: center;
            background: #25303e;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .brand img {
            max-width: 145px;
            max-height: 48px;
            object-fit: contain;
            display: block;
            margin: 0 auto;
        }
        .header-badges {
            display: flex;
            justify-content: space-around;
            align-items: center;
            padding: 10px 8px;
            background: #2b3643;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .badge-link {
            position: relative;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 16px;
            padding: 4px 8px;
        }
        .badge-link:hover { color: #fff; }
        .top-message {
            position: absolute;
            top: -2px;
            right: -2px;
            background: #fff;
            color: #111;
            border-radius: 999px;
            min-width: 16px;
            height: 16px;
            line-height: 16px;
            text-align: center;
            font-size: 10px;
            font-weight: 700;
            padding: 0 3px;
        }

        .nav-dash {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 12px;
            padding: 10px 12px;
            background: #d9534f;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            font-size: 13.5px;
            font-weight: 600;
        }
        .nav-group-title {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            color: #e2e8f0;
            font-size: 13.5px;
            font-weight: 600;
            background: rgba(255,255,255,.04);
        }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 16px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 13.5px;
        }
        .nav-sub {
            padding-left: 36px;
            font-size: 13px;
            background: rgba(0,0,0,.14);
        }
        .nav-link:hover, .nav-link.active {
            background: #3d4d63;
            color: #fff;
        }

        /* Vùng nội dung bên phải */
        #page-wrapper,
        .content {
            margin-left: 220px;
            min-height: 100vh;
            padding: 24px 28px 60px;
            background: #f8fafc;
        }

        @media (max-width: 820px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }
            #page-wrapper,
            .content {
                margin-left: 0;
                padding: 16px;
            }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="brand">
            <a href="index.php">
                <img src="../images/logohong.png" alt="MyLiShop" onerror="this.style.display='none';">
            </a>
        </div>

        <div class="header-badges">
            <a class="badge-link" href="contact-new.php" title="Danh sách liên hệ mới">
                <i class="fa fa-envelope-o" aria-hidden="true"></i>
                <span class="top-message"><?php echo $resultContacts; ?></span>
            </a>
            <a class="badge-link" href="neworder.php" title="Đơn đặt hàng mới">
                <i class="fa fa-building" aria-hidden="true"></i>
                <span class="top-message"><?php echo $newOrders; ?></span>
            </a>
            <?php if (!empty($_SESSION['usernameAdmin'])): ?>
                <a class="badge-link" href="logout.php" title="Đăng xuất">
                    <i class="fa fa-sign-out" aria-hidden="true"></i>
                </a>
            <?php endif; ?>
        </div>

        <a class="nav-dash" href="index.php"><i class="fa fa-dashboard"></i> Dashboard</a>

        <a class="nav-link" href="category-list.php"><i class="fa fa-bar-chart-o"></i> Danh mục sản phẩm</a>

        <div class="nav-group-title"><i class="fa fa-cube"></i> Sản phẩm</div>
        <a class="nav-link nav-sub" href="product-list.php">Danh sách sản phẩm</a>
        <a class="nav-link nav-sub" href="product-add.php">Thêm sản phẩm</a>

        <div class="nav-group-title"><i class="fa fa-shopping-cart"></i> Đơn hàng</div>
        <a class="nav-link nav-sub" href="order-list.php">Danh sách đơn hàng</a>
        <a class="nav-link nav-sub" href="neworder.php">Đơn đặt hàng mới</a>

        <a class="nav-link" href="user-list.php"><i class="fa fa-users"></i> Tài khoản người dùng</a>

        <div class="nav-group-title"><i class="fa fa-comments-o"></i> Liên hệ</div>
        <a class="nav-link nav-sub" href="contact-list.php">Tin nhắn liên hệ</a>
        <a class="nav-link nav-sub" href="contact-new.php">Tin nhắn chưa đọc</a>

        <?php if (!empty($_SESSION['usernameAdmin'])): ?>
            <a class="nav-link" href="logout.php">
                <i class="fa fa-sign-out"></i> Đăng xuất (<?php echo htmlspecialchars((string)$_SESSION['usernameAdmin'], ENT_QUOTES, 'UTF-8'); ?>)
            </a>
        <?php endif; ?>
    </aside>