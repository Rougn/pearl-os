<div id="addProductModal" class="custom-modal">
    <div class="custom-modal-content">
        <div class="modal-left">
            <img id="modalProductImage" src="" alt="">
        </div>
        <div class="modal-right">
            <div class="main-order-container">
                <div class="order-info">
                    <h4 id="modalProductName"></h4>
                    <p id="modalProductDescription"></p>
                </div>

                <div class="customized-order-container">
                    <div class="order-price-container" id="modalProductPrice"></div>
                    <div class="order-quantity-container">
                        <button>-</button>
                        <span>1</span>
                        <button>+</button>
                    </div>
                </div>

            </div>
            <div class="product-size-container">

                <div class="product-size">
                    <div class="product-size-name"></div>
                    <div class="product-size-price"></div>
                </div>

            </div>
            <div class="btn-footer-container">
                <button class="btn btn-cancel-order" onclick="closeCustomModal()">Cancel</button>
                <button class="btn btn-order-now">Add to Order</button>
            </div>
        </div>
    </div>
</div>