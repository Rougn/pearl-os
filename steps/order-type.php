<?php
require_once '../global-library/database.php';
require_once '../include/functions.php';
?>
<div class="screen active" id="orderTypeScreen">
    <div style="text-align: center; padding: 50px; height: 100%; display: flex; flex-direction: column; justify-content: center;margin-top:150px;">
        <!-- <h1 style="font-size: 3rem; margin-bottom: 20px; color: #333333;">How would you like your order?</h1>
        <p style="font-size: 1.5rem; color: #666666; margin-bottom: 50px;">Please select your preferred dining option</p> -->

        <div style="display: flex; justify-content: center; margin: 0 auto;">

            <div class="order-type-card" onclick="selectOrderType('dine-in')">
                <div class="order-type-icon" style="display:flex; justify-content:center; align-items:center;">
                    <div id="dinein-animation" style="width: 150px; height: 150px;"></div>
                </div>
                <div class="order-type-title">DINE IN</div>
                <!-- <div class="order-type-desc">Enjoy your meal at our cafe</div> -->
            </div>

            <div class="order-type-card" onclick="selectOrderType('takeout')">
                <div class="order-type-icon" style="display:flex; justify-content:center; align-items:center;">
                    <div id="takeout-animation" style="width: 150px; height: 150px;"></div>
                </div>
                <div class="order-type-title">TAKE OUT</div>
                <!-- <div class="order-type-desc">Order to go</div> -->
            </div>

        </div>
    </div>
</div>

<script>
    
</script>