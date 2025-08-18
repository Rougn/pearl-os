<?php
require_once '../global-library/database.php';
require_once '../include/functions.php';
$order_number = $_GET['order_number'] ?? 'null';

$ORDER_LIST = $conn->prepare("
    SELECT SUM(p_price * p_qty) AS total_price
    FROM tbl_order_cart
    WHERE order_id = :order_id
      AND is_deleted != '1'
");
$ORDER_LIST->execute([
    ':order_id' => $order_number,
]);

$totalData = $ORDER_LIST->fetch(PDO::FETCH_ASSOC);
$totalPrice = $totalData['total_price'] ?? 0;

$ORDER_TYPE = $conn->prepare("
    SELECT order_type 
    FROM tbl_order_cart 
    WHERE order_id = :order_id 
      AND is_deleted != '1'
    LIMIT 1
");
$ORDER_TYPE->execute([
    ':order_id' => $order_number,
]);

$orderTypeData = $ORDER_TYPE->fetch(PDO::FETCH_ASSOC);
$orderType = $orderTypeData['order_type'] ?? 'N/A';

?>

<div class="screen success-screen" id="successScreen" onclick="skipCountdown()">
    <div class="svg-container">
        <svg class="ft-green-tick" xmlns="http://www.w3.org/2000/svg" height="130" width="130" viewBox="0 0 48 48" aria-hidden="true">
            <circle class="circle" fill="#5bb543" cx="24" cy="24" r="22" />
            <path class="tick" fill="none" stroke="#FFF" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" stroke-miterlimit="10" d="M14 27l5.917 4.917L34 17" />
        </svg>
    </div>

    <div class="success-message">Order Confirmed!</div>
    <div class="order-number">#<span id="orderNumber"><?php echo $order_number; ?></span></div>
    <div style="font-size: 1.5rem; margin-bottom: 30px;">
        <div style="margin-bottom: 15px;">
            <strong>Order Type</strong> <br>
            <span style="color: #ff6b35;"><?php echo $orderType; ?></span>
        </div>
        <div>
            <strong>Total</strong> <br>
            <span>₱<?php echo $totalPrice; ?></span>
        </div>
    </div>

    <div id="preparationMessage" style="font-size: 1.2rem; margin-bottom: 40px;">
        Your order will be ready.<br>
        <strong>Go to the cashier and pay.</strong>
    </div>

    <div id="countdownText" style="font-size: 1rem; color: gray;">Returning to menu in <span id="countdown">5</span> seconds...</div>
</div>