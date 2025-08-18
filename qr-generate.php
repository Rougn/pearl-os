<?php
require_once 'global-library/database.php';
require_once 'vendor/autoload.php';

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

// 1. Generate token
$token = bin2hex(random_bytes(16));

// 2. Save to DB
$stmt = $conn->prepare("INSERT INTO qr_sessions (qr_token) VALUES (?)");
$stmt->execute([$token]);

// 3. Build the URL for login (or use token directly)
$url = "https://pearlpos.com/qr-login.php?token=" . $token;

// 4. Build the QR Code
$builder = new Builder(
    writer: new PngWriter(),
    data: $url,
    size: 300,
    margin: 10
);

// 5. Generate the QR Code Image
$result = $builder->build();

// 6. Output Image
header('Content-Type: image/png');
echo $result->getString();
exit;
