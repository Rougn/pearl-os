<?php
require_once '../global-library/database.php';
include($_SERVER["DOCUMENT_ROOT"] . '/' . WEB_ROOT . '/include/global-css.php');
include($_SERVER["DOCUMENT_ROOT"] . '/' . WEB_ROOT . '/include/global-js.php');
?>

<div class="screen" id="menuScreen">

    <div class="order-menu-container">
        <div class="order-type-ads">
            <img class="order-type-ads-image" src="<?php echo WEB_ROOT; ?>assets/images/sample-ads.jpg">
        </div>

        <div class="order-menu-main-container">
            <div class="order-menu-content-container">
                <div class="order-menu-header">
                    <?php
                    $CATEGORY = $conn->prepare("SELECT * FROM tbl_category WHERE is_deleted != 1 ORDER BY cat_name ASC");
                    $CATEGORY->execute();
                    $isFirst = true; // Add this to make first tab active by default
                    while ($cat = $CATEGORY->fetch(PDO::FETCH_ASSOC)):
                        $catId = htmlspecialchars($cat['c_id']);
                        $activeClass = $isFirst ? 'active' : ''; // Add active class to first tab
                        $isFirst = false;
                    ?>
                        <div class="tab-button <?php echo $activeClass; ?>" data-category="<?php echo $catId; ?>" onclick="switchCategory('<?php echo $catId; ?>', this)">
                            <?php echo htmlspecialchars($cat['cat_name']); ?>
                        </div>
                    <?php endwhile; ?>
                </div>
                <div class="menu-product-container" id="menuScroll">

                </div>

            </div>
            <div class="product-order-main-container">
                <div class="product-order-container" id="orderBar">
                    <div class="product-order-count"></div>
                    <div class="product-order-cart-btn"><i class="mdi mdi-cart-variant"></i> View</div>
                    <div class="product-order-total-price"></div>
                    <div class="cart-icon">
                        <i class="mdi mdi-cart-variant"></i>
                    </div>
                </div>
            </div>

        </div>
        <div class="order-menu-detail-container"></div>
        <div class="order-menu-total-container"></div>
    </div>


</div>