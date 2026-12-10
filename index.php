
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form thanh toán</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #eaf2ff;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 500px;
            margin-top: 100px;
        }

        .payment-form {
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h2 {
            color: #2563eb;
            text-align: center;
            margin-bottom: 25px;
        }

        .btn-payment {
            background-color: #2563eb;
            color: white;
            width: 100%;
        }

        .btn-payment:hover {
            background-color: #1d4ed8;
            color: white;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="payment-form">

        <h2>FORM THANH TOÁN</h2>

        <form action="process.php" method="POST">

            <div class="mb-3">
                <label class="form-label">Nhập số tiền:</label>
                <input type="number" name="amount"
                       class="form-control"
                       placeholder="Nhập số tiền..."
                       min="1" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Chọn phương thức thanh toán:</label>

                <select name="method" class="form-select">
                    <option value="visa">Visa</option>
                    <option value="momo">Momo</option>
                    <option value="zalo">Zalo Pay</option>
                </select>
            </div>

            <button type="submit" class="btn btn-payment">
                Thanh toán
            </button>

        </form>

    </div>

</div>

</body>
</html>
