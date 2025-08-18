<style>
    .custom-offcanvas-bottom {
        position: fixed;
        left: 0;
        bottom: -100%;
        /* Hidden below screen initially */
        width: 100%;
        height: 100%;
        /* Adjust as needed */
        background: #fff;
        z-index: 9999;
        transition: bottom 0.4s ease;
        display: flex;
        flex-direction: column;
        box-shadow: 0 -5px 15px rgba(0, 0, 0, 0.2);
    }

    .custom-offcanvas-bottom.active {
        bottom: 0;
        /* Slide up */
    }

    .offcanvas-body {
        flex: 1;
        overflow: hidden;
        /* background-color: #ff6b35; */
    }

    .offcanvas-footer {
        background-color: #ff6b35;
        width: 100%;
        text-align: center;
        padding: 15px 10px;
        font-size: 1.5rem;
        font-weight: bold;
        color: #fff;
    }

    .footer-text {
        width: 100%;
    }


    .start-first-container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .start-second-container {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        height: 100%;
    }

    .start-second-container video {
        width: 100%;
        height: 92vh;
        object-fit: fill;
        z-index: 1010;
    }

    .custom-modal {
        display: none;
        position: fixed;
        z-index: 10000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        justify-content: center;
        align-items: center;
    }

    .custom-modal-content {
        background: white;
        width: 90%;
        max-width: 1200px;
        border-radius: 10px;
        overflow: hidden;
        display: flex;
        flex-direction: row;
    }

    .modal-left {
        flex: 1;
        /* background: #f5f5f5; */
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-left img {
        width: 100%;
        height: auto;
        object-fit: contain;
        padding: 20px;
        border-radius: 40px;
    }

    .modal-right {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 30px 20px;
    }

    .order-info {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .order-info h4 {
        margin-bottom: 10px;
        font-weight: bold;
    }

    .order-info p {
        margin-bottom: 20px;
    }

    .main-order-container {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    .customized-order-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        margin: 20px 0;
    }

    .order-price-container {
        font-size: 24px;
        font-weight: bold;
        color: #ff6b35;
    }

    .order-quantity-container {
        display: flex;
        align-items: center;
        gap: 15px;
        font-size: 18px;
    }

    .order-quantity-container button {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 2px solid #e0e0e0;
        background-color: white;
        color: #666;
        font-size: 18px;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .order-quantity-container button:hover {
        border-color: #ff6b35;
        color: #ff6b35;
        background-color: #fff5f2;
    }

    .order-quantity-container button:active {
        transform: scale(0.95);
    }

    .order-quantity-container span {
        font-size: 20px;
        font-weight: 600;
        color: #333;
        min-width: 30px;
        text-align: center;
    }

    .product-size-container {
        display: flex;
        justify-content: space-between;
        /* or center, or flex-start as you prefer */
        gap: 5px;
        /* optional spacing between buttons */
        margin-bottom: 10px;
        font-size: 15px;
        padding: 5px;
        flex-wrap: nowrap;
        /* ensures all stay in one row */
    }

    .product-size {
        flex: 1;
        justify-content: center;
        align-items: center;
        text-align: center;
        padding: 8px 0;
        border: 1px solid #ff6b35;
        border-radius: 13px;
        cursor: pointer;
        background-color: #fff;
        font-size: 13px;
    }

    .product-size.active {
        background-color: #ff6b35;
        color: white;
        border-color: #ff6b35;
    }

    .product-size-name {
        font-weight: bold;
    }

    .btn-footer-container {
        display: flex;
        justify-content: space-between;
        margin-top: auto;
    }

    .btn-footer-container button {
        flex: 1;
        padding: 15px;
        margin: 0 5px;
        font-size: 16px;
        font-weight: bold;
        border: none;
        border-radius: 8px;
    }

    .btn-footer-container .btn-cancel-order {
        color: #333;
        border: 2px solid #ddd;
        border-radius: 30px;
    }

    .btn-footer-container .btn-order-now {
        background-color: #ff6b35;
        color: white;
        border-radius: 30px;
    }

    .btn-order-now.disabled {
        background-color: #cccccc;
        cursor: not-allowed;
    }

    .cancel-clear-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .back-menu-container {
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
    }

    .btn-back-menu {
        border-radius: 30px !important;
        background-color: #ff6b35 !important;
        color: white !important;
        width: 200px !important;
    }

    .btn-back-menu:hover {
        border-radius: 30px !important;
        background-color: #aaa !important;
        color: white !important;
    }

    .btn-order-checkout {
        border-radius: 30px !important;
        background-color: #ff6b35 !important;
        color: white !important;
    }

    .btn-order-clear {
        border-radius: 30px !important;
        color: white !important;
    }

    .btn-order-cancel {
        border-radius: 30px !important;
        color: white !important;
        border: 1px solid white !important;
    }

    .btn-order-cancel:hover {
        border-radius: 30px !important;
        background-color: #ff6b35 !important;
        border: 1px solid #ff6b35 !important;
        color: white !important;
    }

    .confirm-clear-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }

    .confirm-clear-content {
        background: #fff;
        padding: 20px 30px;
        border-radius: 10px;
        max-width: 400px;
        text-align: center;
    }

    .confirm-clear-text {
        margin-bottom: 20px;
        font-size: 18px;
    }

    .confirm-clear-buttons {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        /* Optional: spacing between buttons */
        margin-top: auto;
    }

    .confirm-clear-buttons button {
        flex: 1;
        /* Equal width */
        text-align: center;
        padding: 10px 0;
        /* Adjust padding as needed */
        font-size: 16px;
    }

    .confirm-clear-buttons .btn-cancel-order {
        color: #333;
        border: 2px solid #ddd;
        border-radius: 30px;
        background: #fff;
    }

    .confirm-clear-buttons .btn-order-now {
        background-color: #ff6b35;
        color: white;
        border-radius: 30px;
        border: none;
    }

    #clearorderBtn:disabled,
    #clearorderBtn.disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .swal-custom-popup {
        border-radius: 20px !important;
    }


    @supports (animation: grow .5s cubic-bezier(.25, .25, .25, 1) forwards) {
        .tick {
            stroke-opacity: 0;
            stroke-dasharray: 29px;
            stroke-dashoffset: 29px;
            animation: draw .5s cubic-bezier(.25, .25, .25, 1) forwards;
            animation-delay: .6s
        }

        .circle {
            fill-opacity: 0;
            stroke: #219a00;
            stroke-width: 16px;
            transform-origin: center;
            transform: scale(0);
            animation: grow 1s cubic-bezier(.25, .25, .25, 1.25) forwards;
        }
    }

    @keyframes grow {
        60% {
            transform: scale(.8);
            stroke-width: 4px;
            fill-opacity: 0;
        }

        100% {
            transform: scale(.9);
            stroke-width: 8px;
            fill-opacity: 1;
            fill: #219a00;
        }
    }

    @keyframes draw {

        0%,
        100% {
            stroke-opacity: 1;
        }

        100% {
            stroke-dashoffset: 0;
        }
    }

    .svg-container {
        margin-top: 100px;
    }

    .swal-proceed-button {
        background-color: #ff6b35 !important;
        border-radius: 30px !important;
        color: white !important;
        padding: 10px 20px !important;
        font-size: 1rem;
    }

    .swal-cancel-button {
        border-radius: 30px !important;
        padding: 10px 20px !important;
        font-size: 1rem;
    }

    .tap-icon-start {
        animation: pulse 2s infinite;
        width: 40px;
        height: auto;
        margin-right: 5px;
    }

    .volume-toggle {
        position: absolute;
        top: 10px;
        right: 10px;
        color: white;
        background-color: white;
        padding: 5px 10px;
        border-radius: 50%;
        cursor: pointer;
        z-index: 1011;
    }

    .volume-toggle-image {
        width: 15px;
        height: auto;
    }
</style>

<?php
include 'modal/add-product.php';
include 'modal/clear-order.php';
?>

<div id="myOffcanvas" class="custom-offcanvas-bottom">
    <div class="offcanvas-body">
        <div class="col-12 col-md-12">
            <div class="start-second-container">

                <!-- Volume Button -->
                <div id="volumeToggle" class="volume-toggle">
                    <img src="<?php echo WEB_ROOT; ?>assets/images/high-volume.png" class="volume-toggle-image">
                </div>

                <!-- Video -->
                <video id="adVideo" src="<?php echo WEB_ROOT; ?>assets/video/angry-monkei-commercial.mp4" autoplay loop muted playsinline></video>

            </div>
        </div>
    </div>

    <div class="offcanvas-footer">
        <div class="footer-text">
            <img src="<?php echo WEB_ROOT; ?>assets/images/tap-icon.png" class="tap-icon-start">
            TAP TO ORDER
        </div>
    </div>
</div>



<script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.7.4/lottie.min.js"></script>

<div class="main-ordering-screen">
    <div id="main-ordering-container">

    </div>
</div>

<script>
    let currentOrderType = ''; // Global variable to store the selected order type
    let inactivityTimer;
    let autoCancelTimer; // new timer for force cancel

    // ⏳ Inactivity handling
    function resetInactivityTimer() {
        clearTimeout(inactivityTimer);
        inactivityTimer = setTimeout(() => {
            handleInactivity();
        }, 120000); // 2 minutes
    }

    function handleInactivity() {
        const isActive = document.getElementById('myOffcanvas').classList.contains('active');
        if (!isActive) {
            Swal.fire({
                title: 'Need More Time?',
                text: 'Do you need more minutes to continue your transaction?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                allowOutsideClick: false, // prevent closing without choice
                customClass: {
                    popup: 'swal-custom-popup',
                    confirmButton: 'swal-proceed-button',
                    cancelButton: 'swal-cancel-button'
                },
                didOpen: () => {
                    // start 1 min auto cancel if no action
                    autoCancelTimer = setTimeout(() => {
                        Swal.close();
                        goBackToMenu(); // force cancel
                    }, 60000); // 1 min
                }
            }).then((result) => {
                clearTimeout(autoCancelTimer); // clear force cancel timer
                if (result.isConfirmed) {
                    resetInactivityTimer();
                } else {
                    goBackToMenu();
                }
            });
        }
    }

    // 📦 Offcanvas control
    function openOffcanvas() {
        const video = document.getElementById('adVideo');
        document.getElementById('myOffcanvas').classList.add('active');

        // 🔊 Play video with audio
        video.muted = false;
        video.currentTime = 0; // optional: restart from beginning
        video.play();
    }

    function closeOffcanvas() {
        const video = document.getElementById('adVideo');
        document.getElementById('myOffcanvas').classList.remove('active');

        // ⏸ Pause video and stop audio
        video.pause();
        video.currentTime = 0; // optional: reset to start
        video.muted = true;

        resetInactivityTimer();
    }


    // 🚀 Main logic
    document.addEventListener('DOMContentLoaded', function() {
        openOffcanvas();
        resetInactivityTimer();

        const offcanvas = document.getElementById('myOffcanvas');
        const video = document.getElementById('adVideo');
        const volumeBtn = document.getElementById('volumeToggle');

        // 🟢 Clicking anywhere but the volume icon closes the offcanvas
        offcanvas.addEventListener('click', function(e) {
            const clickedInside = e.target.closest('#volumeToggle');
            if (!clickedInside) {
                closeOffcanvas(); // TAP TO ORDER
            }
        });

        // 🔊 Volume icon click: unmute and play
        volumeBtn.addEventListener('click', function(e) {
            e.stopPropagation(); // Don't trigger offcanvas close
            video.muted = false;
            video.play();
        });

        // ⏱ Inactivity reset
        ['click', 'touchstart', 'mousemove'].forEach(event => {
            document.addEventListener(event, resetInactivityTimer);
        });
    });


    function loadOrderTypeScreen() {
        // 🗑️ Clear saved cart when going back to order type screen
        localStorage.removeItem("currentOrder");

        var xhr = new XMLHttpRequest();
        xhr.open('GET', 'steps/order-type.php', true);
        xhr.onload = function() {
            if (xhr.status === 200) {
                document.getElementById('main-ordering-container').innerHTML = xhr.responseText;

                lottie.loadAnimation({
                    container: document.getElementById('dinein-animation'),
                    renderer: 'svg',
                    loop: true,
                    autoplay: true,
                    path: '<?php echo WEB_ROOT; ?>assets/json/Dine-in.json'
                });

                lottie.loadAnimation({
                    container: document.getElementById('takeout-animation'),
                    renderer: 'svg',
                    loop: true,
                    autoplay: true,
                    path: '<?php echo WEB_ROOT; ?>assets/json/Take-out.json'
                });

            } else {
                document.getElementById('main-ordering-container').innerHTML = '<p>Error loading screen.</p>';
            }
        };
        xhr.send();
    }


    function selectOrderType(orderType) {
        currentOrderType = orderType; // Save selected order type here

        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'steps/menu.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onload = function() {
            if (xhr.status === 200) {
                document.getElementById('main-ordering-container').innerHTML = xhr.responseText;
                updateScrollButtons();
                const container = document.getElementById('tabsContainer');
                if (container) container.addEventListener('scroll', updateScrollButtons);

                const firstTab = document.querySelector('.tab-button.active');
                if (firstTab) {
                    const categoryId = firstTab.dataset.category || 'All';
                    switchCategory(categoryId, firstTab);
                }

                // ✅ Restore cart from localStorage after menu reload
                restoreCartFromLocalStorage();

            } else {
                document.getElementById('main-ordering-container').innerHTML = '<p>Error loading menu.</p>';
            }
        };
        xhr.send('order_type=' + encodeURIComponent(orderType));
    }

    // 🔄 Restore cart items from localStorage
    function restoreCartFromLocalStorage() {
        const savedOrder = localStorage.getItem("currentOrder");
        if (!savedOrder) return;

        const orderData = JSON.parse(savedOrder);

        // Restore only if order_type matches current one
        if (orderData.order_type !== currentOrderType) return;

        orderData.items.forEach(item => {
            // ✅ Try to find product element in the menu
            const productEl = document.querySelector(`.order-item[data-pid="${item.p_id}"]`);
            if (productEl) {
                const qtyEl = productEl.querySelector('.quantity');
                if (qtyEl) qtyEl.textContent = item.p_quantity;
            }

            // ✅ Also rebuild cart UI (if you have a separate cart sidebar)
            addToCart(item.p_id, item.p_name, item.p_size ?? '', item.p_price, item.p_quantity);

        });
    }



    function scrollCategories(direction) {
        const container = document.getElementById('tabsContainer');
        const scrollAmount = 250;
        if (!container) return;

        if (direction === 'left') {
            container.scrollBy({
                left: -scrollAmount,
                behavior: 'smooth'
            });
        } else if (direction === 'right') {
            container.scrollBy({
                left: scrollAmount,
                behavior: 'smooth'
            });
        }
    }

    function updateScrollButtons() {
        const container = document.getElementById('tabsContainer');
        const scrollLeft = document.getElementById('scrollLeft');
        const scrollRight = document.getElementById('scrollRight');
        if (!container || !scrollLeft || !scrollRight) return;

        if (container.scrollLeft <= 5) {
            scrollLeft.classList.add('hidden');
        } else {
            scrollLeft.classList.remove('hidden');
        }

        if (container.scrollWidth - container.clientWidth - container.scrollLeft <= 5) {
            scrollRight.classList.add('hidden');
        } else {
            scrollRight.classList.remove('hidden');
        }
    }

    function switchCategory(categoryId, clickedElement) {
        fetch('steps/ajax/load-product.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'categoryId=' + encodeURIComponent(categoryId)
            })
            .then(response => response.json())
            .then(data => {
                let html = '';

                const isAll = (categoryId === 'All' || categoryId === '' || categoryId === undefined);

                data.groups.forEach(group => {
                    if (isAll) {
                        html += `<h4 class="category-title mt-2">${group.categoryTitle}</h4>`;
                    }
                    html += '<div class="row">';

                    group.products.forEach(item => {
                        const sizesJSON = encodeURIComponent(JSON.stringify(item.sizes));

                        html += `
                            <div class="col-12 col-md-4" style="margin-top:10px;">
                                <div class="menu-item"
                                    onclick="openCustomModal('${item.p_id}', '${item.name}', '${item.price}', '${item.description}', '${item.image}', '${sizesJSON}')"> 
                                    <img class="item-image" src="${item.image}" alt="${item.name}">
                                    <div class="item-data-container">
                                        <div class="item-name">${item.name}</div>
                                        <div class="item-price">₱${item.price}</div>
                                    </div>
                                </div>
                            </div>
                        `;
                    });

                    html += '</div>';
                });

                document.querySelector('.menu-items').innerHTML = html;

            })
            .catch(() => {
                document.querySelector('.menu-items').innerHTML = '<p>Error loading items.</p>';
            });

        document.querySelectorAll('.tab-button').forEach(tab => tab.classList.remove('active'));
        if (clickedElement) {
            clickedElement.classList.add('active');
        }
    }

    function openCustomModal(p_id, name, price, description, image, sizesJSON) {
        let selectedPrice = parseFloat(price);
        let selectedQuantity = 1;

        document.getElementById('modalProductName').textContent = name;
        document.getElementById('modalProductDescription').textContent = description || '-';
        document.getElementById('modalProductImage').src = image;

        const addButton = document.querySelector('.btn-order-now');
        const qtySpan = document.querySelector('.order-quantity-container span');
        qtySpan.textContent = selectedQuantity;

        const sizes = JSON.parse(decodeURIComponent(sizesJSON));
        const sizeContainer = document.querySelector('.product-size-container');
        sizeContainer.innerHTML = '';

        function updatePriceDisplay() {
            const totalPrice = selectedPrice * selectedQuantity;
            document.getElementById('modalProductPrice').textContent = '₱' + totalPrice.toFixed(2);
        }

        function enableAddButton(enable) {
            addButton.disabled = !enable;
            if (enable) addButton.classList.remove('disabled');
            else addButton.classList.add('disabled');
        }

        enableAddButton(sizes.length === 0);

        if (sizes.length > 0) {
            sizes.forEach(sizeObj => {
                const div = document.createElement('div');
                div.className = 'product-size';
                div.onclick = () => {
                    document.querySelectorAll('.product-size').forEach(el => el.classList.remove('active'));
                    div.classList.add('active');

                    selectedPrice = parseFloat(sizeObj.price);
                    updatePriceDisplay();
                    enableAddButton(true);
                };

                div.innerHTML = `
                <span class="product-size-name">${sizeObj.size}</span><br>
                <span class="product-size-price">₱${parseFloat(sizeObj.price).toFixed(2)}</span>
            `;
                sizeContainer.appendChild(div);
            });
        }

        const minusBtn = document.querySelector('.order-quantity-container button:first-child');
        const plusBtn = document.querySelector('.order-quantity-container button:last-child');

        minusBtn.onclick = () => {
            if (selectedQuantity > 1) {
                selectedQuantity--;
                qtySpan.textContent = selectedQuantity;
                updatePriceDisplay();
            }
        };

        plusBtn.onclick = () => {
            selectedQuantity++;
            qtySpan.textContent = selectedQuantity;
            updatePriceDisplay();
        };

        selectedQuantity = 1;
        qtySpan.textContent = selectedQuantity;
        updatePriceDisplay();

        addButton.onclick = () => {
            const selectedSizeEl = document.querySelector('.product-size.active');
            const selectedSize = selectedSizeEl ? selectedSizeEl.querySelector('.product-size-name').textContent : '';

            addToCart(p_id, name, selectedSize, selectedPrice, selectedQuantity);
            closeCustomModal();
        };

        const modal = document.getElementById('addProductModal');
        modal.style.display = 'flex';
    }

    function addToCart(p_id, productName, productSize, unitPrice, quantity) {
        const orderItemsContainer = document.getElementById('orderItems');
        const emptyCartMessage = document.querySelector('.empty-cart');

        if (emptyCartMessage) emptyCartMessage.style.display = 'none';

        let itemFound = false;
        const existingItems = orderItemsContainer.querySelectorAll('.order-item');

        existingItems.forEach(item => {
            const name = item.querySelector('.order-item-name').textContent.trim();
            const size = item.querySelector('.order-item-size').textContent.trim();

            if (name === productName && size === productSize) {
                let qtySpan = item.querySelector('.quantity');
                let existingQty = parseInt(qtySpan.textContent);
                existingQty += quantity;
                qtySpan.textContent = existingQty;

                item.setAttribute('data-unit-price', unitPrice);
                item.querySelector('.order-item-price').textContent = '₱' + (existingQty * unitPrice).toFixed(2);
                itemFound = true;
            }
        });

        if (!itemFound) {
            const newItem = document.createElement('div');
            newItem.className = 'order-item';
            newItem.setAttribute('data-pid', p_id); // ✅ store product id
            newItem.setAttribute('data-unit-price', unitPrice);

            newItem.innerHTML = `
            <div class="order-item-info">
                <div class="order-item-name">${productName}</div>
                <div class="order-item-price">₱${(unitPrice * quantity).toFixed(2)}</div>
                <div class="order-item-size">${productSize}</div>
            </div>
            <div class="order-item-controls">
                <button class="qty-btn">-</button>
                <span class="quantity">${quantity}</span>
                <button class="qty-btn">+</button>
            </div>
        `;

            const minusBtn = newItem.querySelector('.qty-btn:first-child');
            const plusBtn = newItem.querySelector('.qty-btn:last-child');
            const qtySpan = newItem.querySelector('.quantity');

            minusBtn.onclick = () => {
                let qty = parseInt(qtySpan.textContent);
                if (qty > 1) {
                    qty--;
                    qtySpan.textContent = qty;
                    newItem.querySelector('.order-item-price').textContent = '₱' + (qty * unitPrice).toFixed(2);
                } else {
                    newItem.remove();
                    checkEmptyCart();
                }
                updateOrderTotal();
            };

            plusBtn.onclick = () => {
                let qty = parseInt(qtySpan.textContent);
                qty++;
                qtySpan.textContent = qty;
                newItem.querySelector('.order-item-price').textContent = '₱' + (qty * unitPrice).toFixed(2);
                updateOrderTotal();
            };

            orderItemsContainer.appendChild(newItem);
        }

        updateOrderTotal();
    }


    function checkEmptyCart() {
        const orderItemsContainer = document.getElementById('orderItems');
        const emptyCartMessage = document.querySelector('.empty-cart');

        const hasItems = orderItemsContainer.querySelectorAll('.order-item').length > 0;

        if (!hasItems) {
            emptyCartMessage.style.display = 'block';
        } else {
            emptyCartMessage.style.display = 'none';
        }
    }

    function updateOrderTotal() {
        const orderItems = document.querySelectorAll('.order-item');
        let total = 0;

        orderItems.forEach(item => {
            const qty = parseInt(item.querySelector('.quantity').textContent) || 0;
            const unitPrice = parseFloat(item.getAttribute('data-unit-price')) || 0;
            total += qty * unitPrice;
        });

        document.getElementById('totalAmount').textContent = '₱' + total.toFixed(2);

        updateClearOrderButton();
        checkEmptyCart();
    }

    function submitOrder() {
        const orderItems = document.querySelectorAll('.order-item');
        let orderData = {
            order_type: currentOrderType || '',
            items: []
        };

        orderItems.forEach(item => {
            const qty = parseInt(item.querySelector('.quantity').textContent) || 0;
            const unitPrice = parseFloat(item.getAttribute('data-unit-price')) || 0;
            const productId = item.getAttribute('data-pid'); // ✅ real p_id
            const productName = item.querySelector('.order-item-name').textContent.trim();
            const productSize = item.querySelector('.order-item-size').textContent.trim();
            const fullProductName = productName;

            orderData.items.push({
                p_id: productId,
                p_name: fullProductName,
                p_quantity: qty,
                p_size: productSize,
                p_price: unitPrice
            });
        });

        Swal.fire({
            title: 'Confirm Order',
            text: 'Are you sure you want to place this order?',
            icon: 'question',
            showCancelButton: true,
            cancelButtonText: 'Cancel',
            confirmButtonText: 'Proceed',
            reverseButtons: true,
            customClass: {
                popup: 'swal-custom-popup',
                confirmButton: 'swal-proceed-button',
                cancelButton: 'swal-cancel-button'
            }
        }).then((result) => {
            if (result.isConfirmed) {

                // 🗄️ Option 1: store globally
                window.currentOrder = orderData;

                // 🗄️ Option 2: store persistently (across page reloads)
                localStorage.setItem("currentOrder", JSON.stringify(orderData));
                console.log(orderData)

                Swal.fire({
                    title: 'Processing',
                    html: 'Please wait a moment.',
                    customClass: {
                        popup: 'swal-custom-popup'
                    },
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                setTimeout(() => {
                    Swal.close();

                    // 🚀 Directly load RFID screen
                    loadRFIDScreen();

                }, 2000);
            }
        });
    }

    function bindBackButton() {
        const backBtn = document.getElementById('backMenuBtn');
        if (backBtn) {
            backBtn.onclick = function() {
                if (currentOrderType) {
                    selectOrderType(currentOrderType); // 🔙 go back to menu of selected order type
                } else {
                    location.reload(); // fallback to first screen
                }
            };
        }
    }

    function loadRFIDScreen() {
        fetch('steps/rfid.php')
            .then(response => response.text())
            .then(html => {
                document.getElementById('main-ordering-container').innerHTML = html;

                const rfidInput = document.getElementById('rfidInput');
                let debounceTimer;

                lottie.loadAnimation({
                    container: document.getElementById('buzz-animation'),
                    renderer: 'svg',
                    loop: true,
                    autoplay: true,
                    path: '<?php echo WEB_ROOT; ?>assets/json/buzzer-rfid.json'
                });

                if (rfidInput) {
                    rfidInput.disabled = false;
                    rfidInput.readOnly = false;
                    rfidInput.setAttribute('inputmode', 'none');
                    rfidInput.focus();

                    rfidInput.addEventListener('touchstart', e => e.preventDefault());
                    rfidInput.addEventListener('mousedown', e => e.preventDefault());

                    rfidInput.addEventListener('input', () => {
                        clearTimeout(debounceTimer);

                        debounceTimer = setTimeout(() => {
                            const scannedCode = rfidInput.value.trim();
                            console.log('Scanned RFID:', scannedCode);

                            if (scannedCode !== '') {
                                let orderData = window.currentOrder ?
                                    window.currentOrder :
                                    JSON.parse(localStorage.getItem("currentOrder")) || [];

                                // 🛠 normalize: if it's an array with one object, unwrap it
                                if (Array.isArray(orderData) && orderData.length === 1 && orderData[0].items) {
                                    orderData = orderData[0];
                                } else if (Array.isArray(orderData)) {
                                    orderData = {
                                        items: orderData
                                    };
                                }

                                processRFID(orderData, scannedCode);
                                rfidInput.value = '';
                            }
                        }, 150);
                    });

                    bindBackButton();


                    document.addEventListener('click', () => {
                        setTimeout(() => {
                            rfidInput.focus();
                        }, 50);
                    });
                }
            })
            .catch(err => {
                console.error('Failed to load RFID screen:', err);
            });
    }

    function processRFID(orderData, rfidCode) {
        const params = new URLSearchParams();

        console.log("processRFID received:", orderData);

        if (!orderData || !Array.isArray(orderData.items)) {
            console.error("❌ Invalid orderData passed to processRFID:", orderData);
            return;
        }


        // ✅ Normalize order type to match PHP expected values
        let normalizedOrderType = currentOrderType;
        if (normalizedOrderType === "dine-in") normalizedOrderType = "dinein";
        if (normalizedOrderType === "take-out") normalizedOrderType = "takeout";

        params.append('rfid_code', rfidCode);
        params.append('order_type', normalizedOrderType);

        // Append cart items
        orderData.items.forEach(item => {
            params.append('p_id[]', item.p_id);
            params.append('p_name[]', item.p_name);
            params.append('p_quantity[]', item.p_quantity);
            params.append('p_price[]', item.p_price);
            params.append('p_size[]', item.p_size || '');
        });

        fetch('process.php?action=order', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: params.toString()
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const orderNumber = data.order_number;
                    fetch('steps/order-complete.php?order_number=' + encodeURIComponent(orderNumber))
                        .then(r => r.text())
                        .then(html => {
                            document.getElementById('main-ordering-container').innerHTML = html;
                            const successScreen = document.getElementById('successScreen');
                            if (successScreen) successScreen.onclick = skipCountdown;
                            setTimeout(() => startCountdown(), 2000);
                        });
                } else {
                    Swal.fire({
                        title: 'Buzz Number Not Detected',
                        text: data.message || 'Please make sure you scan the buzz number at the reader.',
                        icon: 'warning',
                        confirmButtonText: 'OK',
                        customClass: {
                            popup: 'swal-custom-popup',
                            confirmButton: 'swal-proceed-button'
                        }
                    });
                }
            });
    }


    let countdownSeconds = 5;
    let countdownInterval;

    function startCountdown() {
        countdownSeconds = 5;
        countdownInterval = setInterval(() => {
            countdownSeconds--;
            const countdownEl = document.getElementById('countdown');
            if (countdownEl) {
                countdownEl.textContent = countdownSeconds;
            }

            if (countdownSeconds <= 0) {
                clearInterval(countdownInterval);
                goBackToMenu();
            }
        }, 1000);
    }

    function skipCountdown() {
        clearInterval(countdownInterval);
        goBackToMenu();
    }

    function goBackToMenu() {
        loadOrderTypeScreen(); // ✅ Return directly to your main order screen
        openOffcanvas(); // Optional if you want the video to play again
    }

    function updateClearOrderButton() {
        const clearButton = document.getElementById('clearorderBtn');
        const orderItems = document.querySelectorAll('.order-item:not(.empty-cart)');

        if (orderItems.length > 0) {
            clearButton.disabled = false;
            clearButton.classList.remove('disabled');
        } else {
            clearButton.disabled = true;
            clearButton.classList.add('disabled');
        }
    }


    function closeCustomModal() {
        document.getElementById('addProductModal').style.display = 'none';
    }

    // Disable ESC key from closing modal
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            event.preventDefault();
        }
    });

    function openConfirmCancelModal() {
        Swal.fire({
            title: 'Cancel Order?',
            text: 'Your current transaction will be cancelled and you will return to the main menu.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Cancel',
            cancelButtonText: 'Keep Order',
            reverseButtons: true,
            allowOutsideClick: false,
            customClass: {
                popup: 'swal-custom-popup',
                confirmButton: 'swal-proceed-button',
                cancelButton: 'swal-cancel-button'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                goBackToMenu(); // return to video
            }
        });
    }


    function openConfirmClearModal() {
        Swal.fire({
            title: 'Clear Cart?',
            text: 'Do you want to remove all of the orders in the cart?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Clear',
            cancelButtonText: 'No',
            reverseButtons: true,
            customClass: {
                popup: 'swal-custom-popup',
                confirmButton: 'swal-proceed-button',
                cancelButton: 'swal-cancel-button'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                clearOrder();
            }
        });
    }

    function clearOrder() {
        const orderItemsContainer = document.getElementById('orderItems');
        orderItemsContainer.innerHTML = `
        <div class="empty-cart">Your cart is empty<br>Add items to get started!</div>
    `;

        const totalAmount = document.getElementById('totalAmount');
        totalAmount.textContent = '₱0.00';

        updateOrderTotal();
    }


    document.addEventListener('DOMContentLoaded', function() {
        const firstTab = document.querySelector('.tab-button.active');
        if (firstTab) {
            const categoryId = firstTab.dataset.category || 'All';
            switchCategory(categoryId, firstTab);
        }
    });

    window.onload = loadOrderTypeScreen;
</script>