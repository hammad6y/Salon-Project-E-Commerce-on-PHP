<?php
require __DIR__."/../includes/config.php";
$next = (($_GET['next'] ?? '') === 'checkout') ? 'checkout' : '';
$errorMessages = [
    'missing' => 'No account was found with that username or email. Please create an account first.',
    'password' => 'The password is incorrect. Please try again.',
    'inactive' => 'This account is currently inactive. Please contact the salon administrator.',
    'role' => 'This account cannot sign in through the customer login page.',
    'request' => 'Your login session expired or the request was invalid. Please try again.',
    'credentials' => 'We could not verify those login details. Please check them and try again.'
];
$errorCode = (string)($_GET['err'] ?? '');
$errorMessage = $errorMessages[$errorCode] ?? '';
$registered = isset($_GET['registered']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ELEGANCE BEAUTY SALON | Welcome</title>

    <link rel="stylesheet" href="login.css">
<style>
        .auth-message{margin:14px 0 0;padding:12px 14px;border-radius:10px;font-size:14px;line-height:1.5;text-align:center}
        .auth-error{color:#8f2635;background:#fff0f1;border:1px solid #efc4ca}
        .auth-success{color:#24633b;background:#eef9f0;border:1px solid #c6e8ce}
        .create-account-prompt{display:flex;flex-wrap:wrap;justify-content:center;align-items:center;gap:8px;margin:18px 0}
        .create-account-prompt span{font-size:14px;color:#65545a}
        .create-account-link{font-weight:600;color:#a64f73;text-decoration:underline;text-underline-offset:3px}
        .create-account-link:hover{color:#71304c}
    </style>
</head>

<body>

    <div class="main-wrapper">

        <!-- LEFT SIDE: WELCOME SECTION -->

        <section class="welcome-panel">

            <!-- Salon Logo -->
            <div class="brand">
                <div class="salon-logo">E</div>

                <div class="brand-name">
                    <h1>ELEGANCE BEAUTY SALON</h1>
                    <p>MEN'S & WOMEN'S BEAUTY STUDIO</p>
                </div>
            </div>

            <!-- Welcome Message -->
            <div class="welcome-text">

                <h2>
                    Discover Your
                    <span>Beauty & Elegance.</span>
                </h2>

                <p>
                    Experience the perfect blend of beauty,
                    luxury and confidence. Your beauty journey
                    starts here.
                </p>

            </div>

            <!-- Beauty Image / Decorative Cards -->

            <div class="beauty-showcase">

                <div class="beauty-card card-one">
                    <div class="card-icon">✂️</div>
                    <h3>Hair Styling</h3>
                    <p>Style Your Beauty</p>
                </div>

                <div class="beauty-card card-two">

                    <div class="main-beauty-icon">🌸</div>

                    <h3>BEAUTY</h3>

                    <p>Elegance In Every Detail</p>

                    <div class="beauty-line"></div>

                    <span>SELF CARE • CONFIDENCE</span>

                </div>

                <div class="beauty-card card-three">
                    <div class="card-icon">💅</div>
                    <h3>Luxury Care</h3>
                    <p>Feel Beautiful</p>
                </div>

                <!-- Floating Decorations -->
                <div class="floating-heart">♡</div>
                <div class="floating-star">✦</div>
                <div class="floating-flower">✿</div>

            </div>

            <div class="welcome-footer">
                BEAUTY • ELEGANCE • CONFIDENCE
            </div>

        </section>


        <!-- RIGHT SIDE: LOGIN FORM -->

        <section class="login-panel">

            <div class="login-content">

                <div class="small-logo">L</div>

                <h2>Login to ELEGANCE BEAUTY SALON</h2>

                <p class="login-description">
                    Sign in to continue shopping and manage your salon account.
                </p>

                <form id="loginForm" action="login_process.php" method="POST"><input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="next" value="<?= e($next) ?>">

                    <!-- Username -->
                    <div class="input-group">

                        <label for="username">Username or Email</label>

                        <input type="text" id="username" name="username" placeholder="Enter your username or email" autocomplete="username" required>

                    </div>

                    <!-- Password -->
                    <div class="input-group">

                        <label for="password">Password</label>

                        <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>

                    </div>

                    <!-- Show Password -->
                    <div class="options">

                        <label class="show-password">

                            <input type="checkbox" id="showPassword">

                            <span>Show Password</span>

                        </label>

                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="login-btn">
                        Login
                    </button>

                    <!-- Forgot Password Link -->
                    <div class="forgot-password">

                        <a href="#" id="forgotPassword">
                            Forgot Password?
                        </a>

                    </div>
                  


                    <!-- Message -->
                    <?php if ($registered): ?>
                        <p class="auth-message auth-success" role="status">Your account has been created successfully. Please log in to continue.</p>
                    <?php elseif ($errorMessage !== ''): ?>
                        <p class="auth-message auth-error" role="alert"><?= e($errorMessage) ?></p>
                    <?php endif; ?>

                </form>

                   <!-- Login Button -->
                    <div class="create-account-prompt">
                        <span>New to ELEGANCE BEAUTY SALON?</span>
                        <a class="create-account-link" href="register.php<?= $next ? '?next=checkout' : '' ?>">Create an Account</a>
                    </div>

                <!-- Bottom Section -->
                <div class="login-bottom">

                    <div class="bottom-divider">
                        <span></span>
                        <p>WELCOME TO OUR BEAUTY WORLD</p>
                        <span></span>
                    </div>

                    <div class="bottom-brand">
                        <span>✿</span> ELEGANCE BEAUTY SALON
                    </div>

                    <p class="copyright">
                        © 2026 ELEGANCE BEAUTY SALON. All Rights Reserved.
                    </p>

                    <br>

                    <button class="home-btn" onclick="window.location.href='../index.php'">
                        <span class="arrow">←</span>
                        Back to Home
                    </button>
                    
                </div>

            </div>

        </section>

    </div>


    <!-- JAVASCRIPT -->

    <script>

        // SHOW / HIDE PASSWORD

        const password = document.getElementById("password");

        const showPassword = document.getElementById("showPassword");

        showPassword.addEventListener("change", function () {

            password.type = this.checked ? "text" : "password";

        });


        // FORGOT PASSWORD

        document.getElementById("forgotPassword")
            .addEventListener("click", function (event) {

                event.preventDefault();

                alert(
                    "Please contact your salon administrator to reset your password."
                );

            });

    </script>

</body>

</html>