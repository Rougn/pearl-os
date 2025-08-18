<?php
require_once '../global-library/database.php';
require_once '../include/functions.php';
$order_number = $_GET['order_number'] ?? 'null';

?>

<div class="screen rfid-screen" id="tableRfidScreen" style="margin-top: 100px;">
    <div class="order-type-icon" style="display:flex; justify-content:center; align-items:center;">
        <div id="buzz-animation" style="width: 350px; height: 350px;"></div>
    </div>
    <div class="rfid-instruction">Tap Your Buzz Number</div>
    <div class="rfid-subtext">Please tap your Buzz number on the reader below</div>
    <input type="text" id="orderNumber" value="<?php echo $order_number; ?>" style="display: none;">
    <input type="text" id="rfidInput" autocomplete="off" autocorrect="off" spellcheck="false" style="
        position: absolute;
        top: -1000px;
        left: -1000px;
        opacity: 0;
        z-index: -1;
    ">
    <div class="back-menu-container">
        <button type="button" class="btn btn-large btn-back-menu" id="backMenuBtn">BACK</button>
    </div>
</div>