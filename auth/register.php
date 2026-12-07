<?php
require __DIR__."/../includes/config.php";
$next = (($_GET['next'] ?? '') === 'checkout') ? 'checkout' : '';
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ELEGANCE BEAUTY SALON | Register</title>

    <link rel="stylesheet" href="register.css">
</head>

<body>

<div class="main-wrapper">

    <!-- LEFT SIDE: WELCOME SECTION -->

    <section class="welcome-panel">

        <div class="brand">

            <div class="salon-logo">E</div>

            <div class="brand-name">
                <h1>ELEGANCE BEAUTY SALON</h1>
                <p>MEN'S & WOMEN'S BEAUTY STUDIO</p>
            </div>

        </div>

        <div class="welcome-text">

            <h2>
                Begin Your
                <span>Beauty Journey.</span>
            </h2>

            <p>
                Join our beauty world and experience
                luxury, elegance and confidence.
                Your beautiful journey starts here.
            </p>

        </div>

        <!-- BEAUTY SHOWCASE -->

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

            <div class="floating-heart">♡</div>
            <div class="floating-star">✦</div>
            <div class="floating-flower">✿</div>

        </div>

        <div class="welcome-footer">
            BEAUTY • ELEGANCE • CONFIDENCE
        </div>

    </section>


    <!-- RIGHT SIDE: REGISTER FORM -->

    <section class="login-panel">

        <div class="login-content">

            <div class="small-logo">E</div>

            <h2>Create Your Salon Account</h2>

            <p class="login-description">
                Register your details to join ELEGANCE BEAUTY SALON
            </p>

            <?php if(!empty($_GET["err"])): ?><p style="color:#bd5555;text-align:center"><?= e($_GET["err"]) ?></p><?php endif; ?>
<form id="registerForm" action="register_process.php" method="POST"><input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="next" value="<?= e($next) ?>">

               

                <!-- Username -->

                <div class="input-group">

                    <label for="username">Username</label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Choose a username"
                        required
                    >

                </div>

                <!-- Email -->

                <div class="input-group">

                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email address"
                        required
                    >

                </div>

                <!-- Password -->

                <div class="input-group">

                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Create your password"
                        minlength="8"
                        required
                    >

                </div>

                

                <!-- Show Password -->

                <div class="options">

                    <label class="show-password">

                        <input type="checkbox" id="showPassword">

                        <span>Show Password</span>

                    </label>

                </div>

                <!-- Register Button -->

                <button type="submit" class="login-btn">
                    Create Account
                </button>

                <p id="message"></p>

            </form>

            <!-- LOGIN LINK -->

            <div class="already-account">

                Already have an account?

                <a href="login.php<?= $next ? '?next=checkout' : '' ?>">Login Here</a>

            </div>


            <!-- BOTTOM SECTION -->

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

                <button class="home-btn"
                    onclick="window.location.href='../index.php'">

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

    const confirmPassword =
        document.getElementById("confirmPassword");

    const showPassword =
        document.getElementById("showPassword");

    showPassword.addEventListener("change", function () {

        const type = this.checked ? "text" : "password";

        password.type = type;

        confirmPassword.type = type;

    });


    // PASSWORD VALIDATION

    const registerForm =
        document.getElementById("registerForm");

    registerForm.addEventListener("submit", function (event) {

        const passwordValue = password.value;

        const confirmValue = confirmPassword.value;

        const message = document.getElementById("message");

        if (passwordValue !== confirmValue) {

            event.preventDefault();

            message.style.color = "#bd5555";

            message.textContent =
                "Passwords do not match. Please try again.";

            return;

        }

    });

</script>

</body>
</html>
