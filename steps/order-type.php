<?php
require_once '../global-library/database.php';
require_once '../include/functions.php';
?>
<div class="screen active" id="orderTypeScreen">
    <div class="order-type-container">

        <div class="order-type-ads">
            <img class="order-type-ads-image" src="<?php echo WEB_ROOT; ?>assets/images/sample-ads.jpg">
        </div>

        <div class="order-type-option-container">

            <div class="order-type-option">
                <div class="order-type-card" onclick="selectOrderType('dine-in')">
                    <div class="order-type-icon" style="display:flex; justify-content:center; align-items:center;">
                        <div id="dinein-animation"></div>
                    </div>
                    <div class="order-type-title">dine in</div>
                </div>

                <div class="order-type-card" onclick="selectOrderType('takeout')">
                    <div class="order-type-icon" style="display:flex; justify-content:center; align-items:center;">
                        <div id="takeout-animation"></div>
                    </div>
                    <div class="order-type-title">take out</div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>

</script>