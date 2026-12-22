<meta charset="utf-8">
<?php
    require_once('connect.php');

    $noimage = isset($_GET['notimage']) ? 'Vui lòng chọn hình ảnh hợp lệ!' : '';

    $categories = [];
    if (isset($conn) && $conn instanceof mysqli) {
        $sql = "SELECT id, name FROM categories ORDER BY id ASC";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $categories[] = $row;
            }
            mysqli_free_result($result);
        }
    }
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Thêm sản phẩm</title>
    <style>
        .pa-wrap, .pa-wrap * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }
        .pa-wrap {
            width: 100%;
            max-width: 780px;
            padding: 18px 20px 60px;
            background: #fff;
            color: #222;
        }
        .pa-field {
            margin-bottom: 16px;
        }
        .pa-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 6px;
            color: #222;
        }
        .pa-control {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #cfcfcf;
            border-radius: 3px;
            font-size: 13px;
            color: #222;
            background: #fff;
        }
        .pa-control:focus {
            outline: none;
            border-color: #66afe9;
            box-shadow: 0 0 4px rgba(102, 175, 233, 0.45);
        }
        textarea.pa-control {
            height: 92px;
            resize: vertical;
        }
        .pa-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }
        .pa-preview {
            display: none;
            margin-top: 10px;
            width: 120px;
            height: 135px;
            object-fit: cover;
            border: 1px solid #ddd;
        }
        .pa-status {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin: 16px 0 18px;
            font-size: 13px;
        }
        .pa-status .pa-label {
            margin: 0;
        }
        .pa-status label {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-weight: 400;
            cursor: pointer;
        }
        .pa-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }
        .pa-btn-add {
            background: #f0ad4e;
            border: 1px solid #e6a13e;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 22px;
            border-radius: 4px;
            cursor: pointer;
        }
        .pa-btn-add:hover {
            background: #e49c36;
        }
        .pa-btn-reset {
            background: #777;
            border: 1px solid #666;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 18px;
            border-radius: 4px;
            cursor: pointer;
        }
        .pa-err {
            color: #d9534f;
            font-size: 12px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
<div class="pa-wrap">
    <form action="productadd-back.php" method="POST" enctype="multipart/form-data">
        <div class="pa-field">
            <label class="pa-label" for="txtName">Tên sản phẩm</label>
            <input id="txtName" class="pa-control" type="text" name="txtName" placeholder="Nhập tên sản phẩm" required>
        </div>

        <div class="pa-field">
            <label class="pa-label" for="category">Danh mục sản phẩm</label>
            <select id="category" class="pa-control" name="category" required>
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo (int)$cat['id']; ?>">
                            <?php echo htmlspecialchars((string)$cat['name'], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                <?php else: ?>
                    <option value="">Chưa có danh mục</option>
                <?php endif; ?>
            </select>
        </div>

        <div class="pa-field">
            <label class="pa-label" for="FileImage">Chọn hình ảnh sản phẩm</label>
            <input id="FileImage" type="file" name="FileImage" accept="image/*" required>
            <?php if ($noimage !== ''): ?>
                <div class="pa-err"><?php echo htmlspecialchars($noimage, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
            <img id="previewImg" class="pa-preview" alt="Xem trước ảnh">
        </div>

        <div class="pa-field">
            <label class="pa-label" for="txtDescript">Mô tả sản phẩm</label>
            <textarea id="txtDescript" class="pa-control" name="txtDescript" placeholder="Nhập mô tả chi tiết sản phẩm"></textarea>
        </div>

        <div class="pa-row-2">
            <div class="pa-field">
                <label class="pa-label" for="txtPrice">Giá sản phẩm</label>
                <input id="txtPrice" class="pa-control" type="number" name="txtPrice" min="20000" step="1000" placeholder="Nhập giá sản phẩm" required>
            </div>
            <div class="pa-field">
                <label class="pa-label" for="txtSalePrice">Phần trăm giảm (nếu có)</label>
                <input id="txtSalePrice" class="pa-control" type="number" name="txtSalePrice" value="0" min="0" max="50">
            </div>
        </div>

        <div class="pa-field">
            <label class="pa-label" for="txtNumber">Số lượng sản phẩm</label>
            <input id="txtNumber" class="pa-control" type="number" name="txtNumber" value="1" min="1" required>
        </div>

        <div class="pa-field">
            <label class="pa-label" for="txtKeyword">Nhập từ cho khách hàng tìm kiếm</label>
            <input id="txtKeyword" class="pa-control" type="text" name="txtKeyword" placeholder="Nhập từ khóa tìm kiếm">
        </div>

        <div class="pa-status">
            <span class="pa-label">Tình trạng sản phẩm</span>
            <label>
                <input type="radio" name="status" value="1" checked>
                Còn hàng
            </label>
            <label>
                <input type="radio" name="status" value="0">
                Hết hàng
            </label>
        </div>

        <div class="pa-actions">
            <button type="submit" name="addProduct" class="pa-btn-add">Thêm sản phẩm</button>
            <button type="reset" class="pa-btn-reset" id="btnReset">Thiết lập lại</button>
        </div>
    </form>
</div>

<script>
    const fileInput = document.getElementById('FileImage');
    const previewImg = document.getElementById('previewImg');
    const resetBtn = document.getElementById('btnReset');

    fileInput.addEventListener('change', function (e) {
        const file = e.target.files && e.target.files[0];
        if (!file) return;
        previewImg.src = URL.createObjectURL(file);
        previewImg.style.display = 'block';
    });

    resetBtn.addEventListener('click', function () {
        previewImg.removeAttribute('src');
        previewImg.style.display = 'none';
    });
</script>
</body>
</html>