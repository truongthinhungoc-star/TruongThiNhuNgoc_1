<?php
    include 'header.php';
    require_once __DIR__ . '/connect.php';
    error_reporting(2);

    // Chỉnh sửa sản phẩm
    if (isset($_GET['idProduct'])) {
        if (isset($_GET['es'])) {
            echo "<script type=\"text/javascript\">alert(\"Bạn đã sửa sản phẩm thành công!\");</script>";
        }
        if (isset($_GET['ef'])) {
            echo "<script type=\"text/javascript\">alert(\"Sửa sản phẩm thất bại!\");</script>";
        }
    }

    if (isset($_GET['idProduct'])) {
        $idProduct = (int)$_GET['idProduct'];
        $sql = "SELECT * FROM products WHERE id = " . $idProduct;
        $result = mysqli_query($conn, $sql);
?>

<!-- Page Content -->
<div id="page-wrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"> Chỉnh sửa sản phẩm </h1>
            </div>
            <!-- /.col-lg-12 -->

            <div class="col-lg-7" style="padding-bottom:120px">
                <?php
                    if ($result && $row = mysqli_fetch_assoc($result)) {
                        $imgName = (string)$row['image'];
                        if ($imgName === '') {
                            $thumImage = '';
                        } elseif (strpos($imgName, 'uploads/') === 0 || strpos($imgName, '../') === 0) {
                            $thumImage = $imgName;
                        } else {
                            $thumImage = 'uploads/' . $imgName;
                        }
                ?>
                <form action="productedit-back.php?idProduct=<?php echo (int)$row['id']; ?>" method="POST"
                    enctype="multipart/form-data">
                    <div class="form-group">
                        <label> Tên sản phẩm </label>
                        <input type="text" class="form-control" name="txtName"
                            value="<?php echo htmlspecialchars((string)$row['name'], ENT_QUOTES, 'UTF-8'); ?>"
                            required>
                    </div>
                    <!-- //Tên sản phẩm -->

                    <div class="form-group">
                        <label> Danh mục sản phẩm </label>
                        <select class="form-control" name="category">
                            <?php
                                $idCategory = (int)$row['category_id'];
                                $sqlCate = "SELECT * FROM categories ORDER BY id ASC";
                                $resCate = mysqli_query($conn, $sqlCate);
                                while ($resCate && $rowCate = mysqli_fetch_assoc($resCate)) {
                                    $selected = ((int)$rowCate['id'] === $idCategory) ? ' selected' : '';
                            ?>
                            <option value="<?php echo (int)$rowCate['id']; ?>"<?php echo $selected; ?>>
                                <?php echo htmlspecialchars((string)$rowCate['name'], ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                            <?php
                                }
                            ?>
                        </select>
                    </div>
                    <!-- //Danh mục sản phẩm -->

                    <div class="form-group">
                        <label> Chọn hình ảnh sản phẩm </label>
                        <input type="file" name="FileImage">
                        <?php if ($thumImage !== ''): ?>
                            <img src="<?php echo htmlspecialchars($thumImage, ENT_QUOTES, 'UTF-8'); ?>" width="150px" height="150px" style="margin-top:8px;">
                        <?php endif; ?>
                        <input type="hidden" name="oldImage" value="<?php echo htmlspecialchars($imgName, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <!-- //Hình ảnh sản phẩm -->

                    <div class="form-group">
                        <label> Mô tả sản phẩm </label>
                        <textarea class="form-control" rows="3"
                            name="txtDescript"><?php echo htmlspecialchars((string)$row['description'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </div>
                    <!-- //Mô tả sản phẩm -->

                    <div class="row">
                        <div class="col-md-6 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label> Giá sản phẩm </label>
                                <input type="number" class="form-control" name="txtPrice"
                                    value="<?php echo htmlspecialchars((string)$row['price'], ENT_QUOTES, 'UTF-8'); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6 col-xs-6">
                            <div class="form-group">
                                <label> Phần trăm giảm (nếu có) </label>
                                <input type="number" class="form-control" name="txtSalePrice"
                                    value="<?php echo (int)$row['saleprice']; ?>" min="0" max="50">
                            </div>
                        </div>
                    </div>
                    <!-- //Giá sản phẩm -->

                    <div class="form-group">
                        <label> Số lượng sản phẩm </label>
                        <input type="number" class="form-control" name="txtNumber"
                            value="<?php echo (int)$row['quantity']; ?>">
                    </div>
                    <!-- //Số lượng sản phẩm -->

                    <div class="form-group">
                        <label> Nhập từ cho khách hàng tìm kiếm </label>
                        <input class="form-control" name="txtKeyword"
                            value="<?php echo htmlspecialchars((string)$row['keyword'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <!-- //keyword search sản phẩm -->

                    <div class="form-group">
                        <label> Tình trạng sản phẩm </label>
                        <?php if ((int)$row['status'] === 0): ?>
                            <label class="radio-inline">
                                <input name="status" value="0" type="radio" checked> Còn hàng
                            </label>
                            <label class="radio-inline">
                                <input name="status" value="1" id="hide" type="radio"> Hết hàng
                            </label>
                        <?php else: ?>
                            <label class="radio-inline">
                                <input name="status" value="0" type="radio"> Còn hàng
                            </label>
                            <label class="radio-inline">
                                <input name="status" value="1" id="hide" type="radio" checked> Hết hàng
                            </label>
                        <?php endif; ?>
                    </div>
                    <!-- //Tình trạng đơn hàng -->

                    <button type="submit" name="editProduct" class="btn btn-warning btn-lg">Chỉnh sửa sản phẩm</button>
                </form>
                <?php
                    } else {
                        echo "<p>Không tìm thấy sản phẩm.</p>";
                    }
                ?>
            </div><!-- /.col -->
        </div><!-- /.row -->
    </div><!-- /.container-fluid -->
</div><!-- /#page-wrapper -->
<?php
    }
?>