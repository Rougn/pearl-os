<?php
require_once '../global-library/database.php';
include($_SERVER["DOCUMENT_ROOT"] . '/' . WEB_ROOT . '/include/global-css.php');
include($_SERVER["DOCUMENT_ROOT"] . '/' . WEB_ROOT . '/include/global-js.php');

$order_number = $_GET['order_number'] ?? 'null';
?>

<div class="screen" id="menuScreen">

    <div class="category-tabs-wrapper">
        <div class="scroll-btn left">
            <button class="scroll-btn-container" id="scrollLeft" onclick="scrollCategories('left')">‹</button>
        </div>
        <div class="category-tabs-container" id="tabsContainer" onscroll="updateScrollButtons()">
            <div class="category-tabs" id="categoryTabs">
                <div class="tab-button active" data-category="All" onclick="switchCategory('All', this)">All</div>
                <?php
                $CATEGORY = $conn->prepare("SELECT * FROM tbl_category WHERE is_deleted != 1 ORDER BY cat_name ASC");
                $CATEGORY->execute();
                while ($cat = $CATEGORY->fetch(PDO::FETCH_ASSOC)):
                    $catId = htmlspecialchars($cat['c_id']);
                ?>
                    <div class="tab-button" data-category="<?php echo $catId; ?>" onclick="switchCategory('<?php echo $catId; ?>', this)">
                        <?php echo htmlspecialchars($cat['cat_name']); ?>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
        <div class="scroll-btn right">
            <button class="scroll-btn-container" id="scrollRight" onclick="scrollCategories('right')">›</button>
        </div>
    </div>
    <div class="menu-content">
        <div class="menu-items">

        </div>


        <div class="order-summary">

            <div class="order-title">MY ORDER</div>
            <div class="order-items" id="orderItems">
                <div class="empty-cart">Your cart is empty<br>Add items to get started!</div>
            </div>
            <div class="order-total" id="orderTotal">
                <div class="total-title">Total: </div>
                <span class="total-amount" id="totalAmount">₱0.00</span>
            </div>

            <div id="hiddenInputsContainer"></div>

            <div class="check-out-container">
                <button type="button" class="btn btn-large btn-order-checkout" id="checkoutBtn" onclick="submitOrder()">CHECKOUT</button>
            </div>
            <div class="cancel-clear-container">
                <button type="button" class="btn btn-large btn-order-cancel" id="cancelorderBtn" onclick="openConfirmCancelModal()">CANCEL ORDER</button>
                <button type="button" class="btn btn-large btn-order-clear" id="clearorderBtn" disabled onclick="openConfirmClearModal()">CLEAR ORDER</button>
            </div>

        </div>

    </div>
</div>