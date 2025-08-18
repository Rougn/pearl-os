<?php
require_once 'global-library/database.php';
require_once 'include/functions.php';

checkUser();

$action = isset($_GET['action']) ? $_GET['action'] : '';
switch ($action) {

	case 'order':
		add_order();
		break;

	default:
		// if action is not defined or unknown
		// move to main category page
		header('Location: index.php');
}

/*
    Get Order Number Data
*/
function add_order()
{
	include 'global-library/database.php';
	$userId = $_SESSION['user_id'];

	$rfidCode   = $_POST['rfid_code'] ?? '';
	$orderType  = $_POST['order_type'] ?? '';

	// ✅ make sure these are arrays
	$pId        = isset($_POST['p_id']) ? (array)$_POST['p_id'] : [];
	$pName      = isset($_POST['p_name']) ? (array)$_POST['p_name'] : [];
	$pQuantity  = isset($_POST['p_quantity']) ? (array)$_POST['p_quantity'] : [];
	$pPrice     = isset($_POST['p_price']) ? (array)$_POST['p_price'] : [];
	$pSize     = isset($_POST['p_size']) ? (array)$_POST['p_size'] : [];

	// quick validation
	if (empty($pId) || empty($pName) || empty($pQuantity) || empty($pPrice)) {
		echo json_encode(['success' => false, 'message' => 'No products in order.']);
		exit;
	}

	$stmt = $conn->prepare("SELECT * FROM tbl_rfid WHERE rf_text = :rfid_code AND is_deleted != '1'");
	$stmt->bindParam(':rfid_code', $rfidCode, PDO::PARAM_STR);
	$stmt->execute();
	$stmt_data = $stmt->fetch(PDO::FETCH_ASSOC);

	if (!$stmt_data) {
		echo json_encode(['success' => false, 'message' => 'RFID code not found']);
		exit;
	}

	// ✅ Validate order type
	if ($orderType !== 'dinein' && $orderType !== 'takeout') {
		echo json_encode(['success' => false, 'message' => 'Invalid order type']);
		exit;
	}

	$orderType = ($orderType === 'dinein') ? 'Dine In' : 'Take Out';

	// fetch current order number
	$stmt = $conn->prepare("SELECT order_id FROM tbl_order_number WHERE on_id = '1' AND is_deleted != '1'");
	$stmt->execute();
	$stmt_data = $stmt->fetch(PDO::FETCH_ASSOC);

	if (!$stmt_data || empty($stmt_data['order_id'])) {
		die('No active order ID found.');
	}

	$order_number = $stmt_data['order_id'];

	// insert products
	$insertItem = $conn->prepare("INSERT INTO tbl_order_cart
        (order_id, buzz_number, p_id, p_name, p_price, p_qty, order_type, date_added, added_by, date_set_aside, set_aside_by, is_set_aside)
        VALUES (:order_id, :rfidCode, :p_id, :p_name, :p_price, :p_qty, :order_type, NOW(), :added_by, NOW(), :set_aside_by, 1)");

	for ($i = 0; $i < count($pId); $i++) {
		$pid    = $pId[$i] ?? 0;
		$pname  = $pName[$i] ?? '';
		$psize  = $pSize[$i] ?? '';
		$pqty   = $pQuantity[$i] ?? 1;
		$pprice = $pPrice[$i] ?? 0;

		// ✅ Combine size with product name if available
		if (!empty($psize)) {
			$pname .= ' ' . $psize;
		}

		$insertItem->bindParam(':order_id', $order_number, PDO::PARAM_INT);
		$insertItem->bindParam(':rfidCode', $rfidCode, PDO::PARAM_STR);
		$insertItem->bindParam(':p_id', $pid, PDO::PARAM_INT);
		$insertItem->bindParam(':p_name', $pname, PDO::PARAM_STR);
		$insertItem->bindParam(':p_price', $pprice);
		$insertItem->bindParam(':p_qty', $pqty, PDO::PARAM_INT);
		$insertItem->bindParam(':order_type', $orderType, PDO::PARAM_STR);
		$insertItem->bindParam(':added_by', $userId, PDO::PARAM_INT);
		$insertItem->bindParam(':set_aside_by', $userId, PDO::PARAM_INT);

		$insertItem->execute();
	}


	// get new order number for next time
	$glo = $conn->prepare("SELECT MAX(max_order_id) AS overall_max_order_id
                            FROM (
                                SELECT MAX(order_id) AS max_order_id FROM tbl_order_cart
                                UNION ALL
                                SELECT MAX(order_number) AS max_order_id FROM tbl_order
                            ) AS combined");
	$glo->execute();
	$glo_data = $glo->fetch(PDO::FETCH_ASSOC);

	$latestId = isset($glo_data['overall_max_order_id']) && $glo_data['overall_max_order_id'] !== null
		? (int)$glo_data['overall_max_order_id'] + 1
		: 1000;

	$updateOrderNumber = $conn->prepare("UPDATE tbl_order_number SET order_id = :order_id WHERE on_id = '1' AND is_deleted != '1'");
	$updateOrderNumber->bindParam(':order_id', $latestId, PDO::PARAM_INT);
	$updateOrderNumber->execute();

	echo json_encode([
		'success' => true,
		'order_number' => $order_number
	]);
}
