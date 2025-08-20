<style>
    .screen {
        padding: 0 !important;
    }

    .order-type-container {
        display: flex;
        height: 100vh;
    }

    .order-type-ads {
        width: 50%;
        height: 100%;
    }

    .order-type-ads-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Right side */
    .order-type-option-container {
        width: 50%;
    }

    /* Right side */
    .order-type-option {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 50px;
        height: 100%;
    }

    .order-type-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        cursor: pointer;
        text-align: center;
        background: white;
        border: 2px solid #e0e0e0;
        border-radius: 30px;
        padding: 50px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        width: 400px;
        text-align: center;
        margin: 0px 30px 0px 30px;
    }

    .order-type-card:hover {
        border-color: #B85B24;
        transform: translateY(-10px);
        box-shadow: 0 16px 32px rgba(0, 0, 0, 0.2);
    }

    .order-type-icon {
        width: 100px;
        height: 100px;
    }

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
        position: relative;
        bottom: 0;
        /* Slide up */
    }

    .offcanvas-body {
        flex: 1;
        overflow: hidden;
        /* background-color: #ff6b35; */
    }

    .offcanvas-footer {
        background-color: #fff;
        position: absolute;
        width: 200px;
        text-align: center;
        padding: 10px;
        font-size: 18px;
        font-weight: bold;
        bottom: 60px;
        border-radius: 30px;
        color: #B85B24;
        z-index: 9999;
        left: 50%;
        transform: translateX(-50%);
    }

    .order-menu-container {
        display: flex;
        height: 100vh;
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
        height: 100vh;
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


    .product-size-name {
        font-weight: bold;
    }

    .btn-footer-container {
        position: absolute;
        display: flex;
        justify-content: center;
        width: 500px;
        bottom: 20px;
        transform: translateX(-50%);
        left: 50%;
        gap: 20px;
    }

    .btn-footer-container button {
        flex: 1;
        font-size: 16px;
        font-weight: bold;
        border: none;
        border-radius: 8px;
    }

    .btn-footer-container .btn-cancel-order {
        color: #333;
        border: 2px solid #ddd;
        border-radius: 30px;
        height: 50px;
        font-size: 14px;
    }

    .btn-footer-container .btn-order-now {
        background-color: #ff6b35;
        color: white;
        border-radius: 30px;
        height: 50px;
        font-size: 14px;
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
        text-align: center;
        padding: 10px 0;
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


                <div id="volumeToggle" class="volume-toggle">
                    <img src="<?php echo WEB_ROOT; ?>assets/images/high-volume.png" class="volume-toggle-image">
                </div>


                <video id="adVideo" src="<?php echo WEB_ROOT; ?>assets/video/angry-monkei-commercial.mp4" autoplay loop muted playsinline></video>

            </div>
        </div>
    </div>

    <div class="offcanvas-footer">
        <div class="footer-text">
            <!-- <img src="<?php echo WEB_ROOT; ?>assets/images/tap-icon.png" class="tap-icon-start"> -->
            order here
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

    window.cart = {};
    updateOrderBar(); // ensure bar is hidden at start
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
        currentOrderType = orderType;

        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'steps/menu.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onload = function() {
            if (xhr.status === 200) {
                document.getElementById('main-ordering-container').innerHTML = xhr.responseText;

                // WAIT for products to render, then set up scroll spy & scroll behavior
                loadAllProducts().then(() => {
                    initCategorySpy(); // 🔥 new scroll-spy replaces IntersectionObserver

                    const orderBar = document.getElementById("orderBar");
                    const scrollArea = document.getElementById("menuScroll");
                    let scrollTimer;

                    scrollArea.addEventListener("scroll", () => {
                        orderBar.classList.add("collapsed");
                        clearTimeout(scrollTimer);
                        scrollTimer = setTimeout(() => {
                            orderBar.classList.remove("collapsed");
                        }, 500);
                    });
                }).catch(err => console.error(err));
            }
        };
        xhr.send('order_type=' + encodeURIComponent(orderType));
    }


    function loadAllProducts() {
        return new Promise((resolve, reject) => {
            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'steps/ajax/load-product.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function() {
                if (xhr.status === 200) {
                    try {
                        var data = JSON.parse(xhr.responseText);

                        // 🔥 store products in memory so we can open details later
                        window.cachedProducts = {};
                        data.groups.forEach(group => {
                            group.products.forEach(p => {
                                window.cachedProducts[p.id] = p;
                            });
                        });

                        var container = document.querySelector('.menu-product-container');
                        container.innerHTML = ''; // Clear old content

                        data.groups.forEach(function(group, groupIndex) {
                            // Category Title
                            var categoryTitle = document.createElement('div');
                            categoryTitle.className = 'product-category-title';
                            categoryTitle.id = 'category-' + group.categoryId;
                            categoryTitle.textContent = group.categoryTitle;
                            container.appendChild(categoryTitle);

                            // Products
                            group.products.forEach(function(product) {
                                var productEl = document.createElement('div');
                                productEl.className = 'product-container';
                                productEl.innerHTML = `
                                <div class="product-image-container">
                                    <img class="product-image" src="${product.image}">
                                </div>
                                <div class="product-details-container">
                                    <div class="product-name">${product.name}</div>
                                    <div class="product-details">${product.description}</div>
                                </div>
                                <div class="product-price">₱${product.price}</div>
                            `;

                                window.cachedProducts = {};
                                data.groups.forEach(group => {
                                    group.products.forEach(p => {
                                        window.cachedProducts[p.p_id] = p; // use p_id
                                    });
                                });
                                // 🔥 Click -> load detail
                                productEl.addEventListener('click', function() {
                                    loadProductDetail(product.p_id);
                                });


                                container.appendChild(productEl);
                            });

                            // Divider after category (except last one)
                            if (groupIndex < data.groups.length - 1) {
                                var divider = document.createElement('div');
                                divider.className = 'product-category-divider';
                                container.appendChild(divider);
                            }
                        });

                        resolve(); // DOM is ready
                    } catch (e) {
                        console.error("Invalid JSON response", e);
                        reject(e);
                    }
                } else {
                    reject(new Error("Error loading products"));
                }
            };
            xhr.onerror = () => reject(new Error("Network error loading products"));
            xhr.send(); // no categoryId, loads all
        });
    }

    function loadProductDetail(productId) {
        const product = window.cachedProducts[productId];
        if (!product) {
            console.warn("Product not found in cache:", productId);
            return;
        }

        // Hide main list screen
        document.querySelector('.order-menu-main-container').style.display = "none";

        // Show detail screen
        const detailContainer = document.querySelector('.order-menu-detail-container');
        detailContainer.style.display = "block";

        detailContainer.innerHTML = `
        <div class="product-detail-card">
            <div class="product-detail-image-container">
                <img class="product-detail-image" src="${product.image}">
            </div>
            <div class="product-detail-name">${product.name}</div>
            <p class="product-detail-description">${product.description}</p>

            <div class="product-size-container">
                ${product.sizes && product.sizes.length 
                    ? product.sizes.map(size => `
                        <div class="product-detail-sizes" data-size="${size.size}" data-price="${size.price}">
                            <span class="product-size-name">${size.size}</span>
                            <br>
                            <span class="product-size-price">₱${size.price}</span>
                        </div>
                    `).join("") 
                    : ""
                }
            </div>


            <div class="btn-footer-container">
                <button class="btn btn-cancel-order">Cancel</button>
                <button class="btn btn-order-now disabled">Add to Order</button>
            </div>
        </div>
    `;

        // Cancel button
        detailContainer.querySelector(".btn-cancel-order").addEventListener("click", () => {
            detailContainer.style.display = "none";
            document.querySelector('.order-menu-main-container').style.display = "block";
        });

        // Size selection
        const sizeEls = detailContainer.querySelectorAll(".product-detail-sizes");
        let selectedSize = null;

        if (sizeEls.length) {
            sizeEls.forEach(el => {
                el.addEventListener("click", () => {
                    sizeEls.forEach(s => s.classList.remove("active")); // remove active from others
                    el.classList.add("active"); // highlight selected
                    selectedSize = {
                        size: el.dataset.size,
                        price: parseFloat(el.dataset.price)
                    };
                    detailContainer.querySelector(".btn-order-now").classList.remove("disabled");
                });
            });
        } else {
            // No sizes → enable button immediately
            detailContainer.querySelector(".btn-order-now").classList.remove("disabled");
        }

        // Add to Order button
        detailContainer.querySelector(".btn-order-now").addEventListener("click", () => {
            if (!selectedSize && product.sizes?.length) {
                alert("Please select a size");
                return;
            }

            let key = product.id;
            if (selectedSize) {
                key += "-" + selectedSize.size; // unique key for product+size
            }

            if (!window.cart[key]) {
                window.cart[key] = {
                    id: product.id,
                    name: product.name,
                    size: selectedSize ? selectedSize.size : null,
                    price: selectedSize ? selectedSize.price : parseFloat(product.price),
                    qty: 0
                };
            }
            window.cart[key].qty++;

            updateOrderBar();

            // go back to menu
            detailContainer.style.display = "none";
            document.querySelector('.order-menu-main-container').style.display = "block";
        });
    }

    function updateOrderBar() {
        let totalItems = 0;
        let totalPrice = 0;

        Object.values(window.cart).forEach(item => {
            totalItems += item.qty;
            totalPrice += item.qty * item.price;
        });

        const orderBar = document.querySelector(".product-order-main-container");
        if (!orderBar) return;

        if (totalItems === 0) {
            orderBar.style.display = "none";
        } else {
            orderBar.style.display = "flex";
            orderBar.querySelector(".product-order-count").textContent = `${totalItems}`;
            orderBar.querySelector(".product-order-total-price").textContent = `₱${totalPrice.toFixed(2)}`;
        }
    }


    // === CONFIG ===
    const ACTIVE_LINE_OFFSET_PX = 130; // how far from the top before switching active tab
    const CLICK_EXTRA_SCROLL_PX = 90; // extra padding when clicking tab (tweak this!)

    let _sectionEls = [];
    let _sectionIds = [];
    let _sectionTops = [];

    // Scroll-spy init
    function initCategorySpy() {
        const container = document.getElementById('menuScroll');
        if (!container) return;

        _sectionEls = Array.from(container.querySelectorAll('.product-category-title'));
        _sectionIds = _sectionEls.map(el => el.id.replace('category-', ''));

        computeSectionTops();

        window.addEventListener('resize', computeSectionTops);
        container.querySelectorAll('img').forEach(img => {
            if (!img.complete) img.addEventListener('load', computeSectionTops, {
                once: true
            });
        });

        container.addEventListener('scroll', onCategoryScroll, {
            passive: true
        });

        onCategoryScroll(); // set initial
    }

    function computeSectionTops() {
        const container = document.getElementById('menuScroll');
        if (!container) return;
        _sectionTops = _sectionEls.map(el => el.offsetTop);
    }

    function onCategoryScroll() {
        const container = document.getElementById('menuScroll');
        if (!container || _sectionEls.length === 0) return;

        const activeLine = container.scrollTop + ACTIVE_LINE_OFFSET_PX;

        let idx = 0;
        for (let i = 0; i < _sectionTops.length; i++) {
            if (_sectionTops[i] <= activeLine) idx = i;
            else break;
        }

        const activeId = _sectionIds[idx];
        document.querySelectorAll('.tab-button').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.category === activeId);
        });
    }


    // Scroll to category on tab click
    function switchCategory(catId, el) {
        document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
        el.classList.add('active');

        const container = document.getElementById('menuScroll');
        const target = document.getElementById('category-' + catId);
        if (!container || !target) return;

        computeSectionTops(); // recalc in case heights changed

        const y = Math.max(0, target.offsetTop - CLICK_EXTRA_SCROLL_PX);
        container.scrollTo({
            top: y,
            behavior: 'smooth'
        });
    }


    window.onload = loadOrderTypeScreen;
</script>