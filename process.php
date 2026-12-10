<?php

abstract class Payment {
    abstract public function pay(float $amount): string;
}

class VisaPayment extends Payment {
    public function pay(float $amount): string {
        return "Bạn đã thanh toán " . number_format($amount) . " VNĐ bằng Visa.";
    }
}

class MomoPayment extends Payment {
    public function pay(float $amount): string {
        return "Bạn đã thanh toán " . number_format($amount) . " VNĐ bằng Momo.";
    }
}

class ZaloPayment extends Payment {
    public function pay(float $amount): string {
        return "Bạn đã thanh toán " . number_format($amount) . " VNĐ bằng Zalo Pay.";
    }
}

// Nhận dữ liệu từ form
$amount = (float) $_POST['amount'];
$method = $_POST['method'];

if ($amount <= 0) {
    $result = "Vui lòng nhập số tiền hợp lệ!";
} else {

    switch ($method) {
        case "visa":
            $payment = new VisaPayment();
            break;

        case "momo":
            $payment = new MomoPayment();
            break;

        case "zalo":
            $payment = new ZaloPayment();
            break;
    }

    $result = $payment->pay($amount);
}

// Chuyển kết quả sang result.php
session_start();
$_SESSION['result'] = $result;

header("Location: result.php");
exit();

?>
