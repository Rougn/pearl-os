<?php
require_once 'global-library/database.php';
require_once 'include/functions.php';

$data = ["username" => null, "message" => null]; // Default structure

if (isset($_POST['txtUserName'])) {
    $result = doLogin();

    // Assign the result directly to $data
    if (!empty($result) && is_array($result)) {
        $data = $result;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ordering System</title>

    <link rel="shortcut icon" href="<?php echo WEB_ROOT; ?>assets/images/pearl_pos_icon.png">
    <link rel="manifest" href="<?php echo WEB_ROOT; ?>manifest.json">
    <link href="<?php echo WEB_ROOT; ?>css/login.css" rel="stylesheet" type="text/css" />
    <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
</head>

<body>
    <div class="bg-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <div class="container">
        <div class="login-card">
            <div style="text-align:center;margin-bottom:30px;">
                <div style="font-size:30px;font-weight:bold;color:white;margin-bottom:10px;">
                    ORDERING SYSTEM
                </div>
                <div>
                    <div style="color:white;font-size:12px;">
                        Powered by
                        <img src="assets/images/pearl_pos_logo.png" alt="Pearl POS" title="Pearl POS" style="weight:auto;height:12px;">
                    </div>
                </div>
            </div>

            <!-- Flip Card Container -->
            <div class="flip-card" id="flipCard">
                <div class="flip-card-inner">
                    <!-- Front Side - Login Form -->
                    <div class="flip-card-front">
                        <div id="loginSection">
                            <form id="loginform" name="frmLogin" method="post">
                                <div class="form-group">
                                    <input type="email" class="form-input" name="txtUserName" id="txtUserName" value="<?php echo htmlspecialchars($data["username"]); ?>" autocomplete="off" placeholder="Email or phone number" required>
                                </div>

                                <div class="form-group">
                                    <input type="password" class="form-input" name="txtPassword" id="txtPassword" autocomplete="off" placeholder="Password" required>
                                    <button type="button" class="password-toggle" onclick="togglePassword()">
                                        <svg id="eye-icon" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z" />
                                        </svg>
                                    </button>
                                </div>
                                <?php if (!empty($data["message"])): ?>
                                    <div style="font-size:10px;color:red;"><?php echo htmlspecialchars($data["message"]); ?></div>
                                <?php endif; ?>
                                <button type="submit" class="login-btn">Sign In</button>
                                <div class="forgot-password">
                                    <a type="button" onclick="flipToQR(event)">
                                        Login via QR
                                        <i class="mdi mdi-qrcode"></i>
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Back Side - QR Section -->
                    <div class="flip-card-back">
                        <div id="qrSection" class="qr-container">
                            <img id="qrImage" src="qr-generate.php" style="width:250px;height:250px;border:10px solid white;border-radius:10px;">
                            <div style="color:white;margin-top:10px;font-size:12px;">
                                Scan this QR code with your <img src="assets/images/pearl_pos_logo.png" alt="Pearl POS" title="Pearl POS" style="weight:auto;height:10px;"> admin account to log in.
                            </div>
                            <div class="forgot-password" type="button">
                                <a onclick="flipToLogin()"><u>Back to Login</u></a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/pages/materialdesign.init.js"></script>
    <script>
        function flipToQR(event) {
            event.preventDefault();
            document.getElementById('flipCard').classList.add('flipped');
        }

        function flipToLogin() {
            document.getElementById('flipCard').classList.remove('flipped');
        }

        function togglePassword() {
            const passwordInput = document.getElementById('txtPassword');
            const eyeIcon = document.getElementById('eye-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';
            } else {
                passwordInput.type = 'password';
                eyeIcon.innerHTML = '<path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"></path>';
            }
        }
    </script>
    <script>
        // Password toggle functionality
        function togglePassword() {
            const passwordInput = document.getElementById('txtPassword');
            const eyeIcon = document.getElementById('eye-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.innerHTML = `
                    <path d="M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.83l2.92 2.92c1.51-1.26 2.7-2.89 3.43-4.75-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46C3.08 8.3 1.78 10.02 1 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zm4.31-.78l3.15 3.15.02-.16c0-1.66-1.34-3-3-3l-.17.01z"/>
                `;
            } else {
                passwordInput.type = 'password';
                eyeIcon.innerHTML = `
                    <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                `;
            }
        }

        // Add smooth interactions
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });

            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });

        // Add click animation for buttons
        document.querySelectorAll('button').forEach(button => {
            if (button.type !== 'submit') {
                button.addEventListener('click', function(e) {
                    e.preventDefault();

                    // Create ripple effect
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;

                    ripple.style.cssText = `
                        position: absolute;
                        width: ${size}px;
                        height: ${size}px;
                        left: ${x}px;
                        top: ${y}px;
                        background: rgba(255, 255, 255, 0.3);
                        border-radius: 50%;
                        transform: scale(0);
                        animation: ripple 0.6s linear;
                        pointer-events: none;
                    `;

                    this.appendChild(ripple);

                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            }
        });

        // Add CSS for ripple animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);

        // Fingerprint animation
        // document.querySelector('.fingerprint').addEventListener('click', function() {
        //     this.style.animation = 'pulse 0.3s ease-in-out';
        //     setTimeout(() => {
        //         this.style.animation = '';
        //     }, 300);
        // });

        // Add pulse animation
        const pulseStyle = document.createElement('style');
        pulseStyle.textContent = `
            @keyframes pulse {
                0% { transform: scale(1); }
                50% { transform: scale(1.2); }
                100% { transform: scale(1); }
            }
        `;
        document.head.appendChild(pulseStyle);
    </script>
</body>

</html>