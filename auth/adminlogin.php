<?php require __DIR__."/../includes/config.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LUXE SALON | Admin Login</title>

    <link rel="stylesheet" href="adminlogin.css">
</head>

<body>

    <div class="admin-wrapper">

        <!-- LEFT WELCOME PANEL -->

        <section class="welcome-panel">

            <div class="brand">

                <div class="salon-logo">E</div>

                <div>
                    <h1>ELEGANCE BEAUTY SALON</h1>
                    <p>MEN'S & WOMEN'S BEAUTY STUDIO</p>
                </div>

            </div>

            <div class="welcome-text">

                <span class="admin-tag">ADMINISTRATOR PORTAL</span>

                <h2>
                    Manage Your
                    <span>Beauty Empire.</span>
                </h2>

                <p>
                    Welcome to your salon administration
                    dashboard. Manage appointments, customers,
                    services and your entire salon business
                    from one place.
                </p>

            </div>

            <!-- ADMIN DECORATIVE CARDS -->

            <div class="admin-showcase">

                <div class="admin-card card-left">
                    <span>✂</span>
                    <h3>Services</h3>
                    <p>Manage Salon Services</p>
                </div>

                <div class="admin-card card-center">

                    <div class="admin-icon">♛</div>

                    <h3>ADMIN</h3>

                    <p>Control Your Salon</p>

                    <div class="admin-line"></div>

                    <span class="secure-text">
                        PRIVATE • SECURE • PROFESSIONAL
                    </span>

                </div>

                <div class="admin-card card-right">
                    <span>♡</span>
                    <h3>Customers</h3>
                    <p>Manage Customer Records</p>
                </div>

                <div class="floating-star">✦</div>
                <div class="floating-flower">✿</div>

            </div>

            <div class="welcome-footer">
                BEAUTY • ELEGANCE • CONFIDENCE
            </div>

        </section>


        <!-- RIGHT ADMIN LOGIN PANEL -->

        <section class="login-panel">

            <div class="login-content">

                <div class="admin-profile">
                    <div class="profile-icon">♛</div>
                </div>

                <span class="portal-label">
                    SECURE ADMIN ACCESS
                </span>

                <h2>Administrator Login</h2>

                <p class="login-description">
                    Sign in to manage your ELEGANCE BEAUTY SALON
                </p>


                <form id="adminLoginForm" action="login_process.php" method="POST"><input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="staff" value="1">

                    <!-- ADMIN ID -->

                    <div class="input-group">

                        <label for="adminId">
                            Admin ID / Email Address
                        </label>

                        <input type="text" id="adminId" name="username" placeholder="Enter your admin ID or email"
                            autocomplete="username" required>

                    </div>


                    <!-- PASSWORD -->

                    <div class="input-group">

                        <label for="adminPassword">
                            Password
                        </label>

                        <input type="password" id="adminPassword" name="password" placeholder="Enter your password"
                            autocomplete="current-password" required>

                    </div>


                    <!-- SHOW PASSWORD AND REMEMBER -->

                    <div class="form-options">

                        <label class="check-label">

                            <input type="checkbox" id="showPassword">

                            Show Password

                        </label>

                        <label class="check-label">

                            <input type="checkbox" id="rememberMe">

                            Remember Me

                        </label>

                    </div>


                    <!-- FORGOT PASSWORD -->

                    <div class="forgot-password">

                        <a href="#" id="forgotPassword">
                            Forgot Admin Password?
                        </a>

                    </div>


                    <!-- LOGIN BUTTON -->

                    <button type="submit" class="login-btn">

                        <span>ADMIN LOGIN</span>

                        <span class="arrow">→</span>

                    </button>


                    <!-- CLEAR BUTTON -->

                    <button type="button" class="clear-btn" id="clearBtn">
                        CLEAR FIELDS
                    </button>


                    <!-- LOGIN MESSAGE -->

                    <p id="message"><?= isset($_GET["err"])?"Invalid Admin ID or Password!":"" ?></p>

                </form>


                <!-- SECURITY NOTICE -->

                <div class="security-notice">

                    <span class="security-icon">♧</span>

                    <div>

                        <h4>SECURE ADMINISTRATOR AREA</h4>

                        <p>
                            Authorized administrators only.
                            Your salon information is protected.
                        </p>

                    </div>

                </div>





                <!-- FOOTER -->

                <div class="login-footer">

                    <p>ELEGANCE BEAUTY SALON MANAGEMENT SYSTEM</p>

                    <span>
                        © 2026 ELEGANCE BEAUTY SALON. All Rights Reserved.
                    </span>
                    <br>
                    <button class="home-btn" onclick="window.location.href='index.html'">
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

        const adminPassword =
            document.getElementById("adminPassword");

        document.getElementById("showPassword")
            .addEventListener("change", function () {

                adminPassword.type =
                    this.checked ? "text" : "password";

            });


        // CLEAR BUTTON

        document.getElementById("clearBtn")
            .addEventListener("click", function () {

                document.getElementById("adminLoginForm").reset();

                adminPassword.type = "password";

                document.getElementById("message").textContent = "";

            });


        // FORGOT PASSWORD

        document.getElementById("forgotPassword")
            .addEventListener("click", function (event) {

                event.preventDefault();

                alert(
                    "Please contact the system administrator to reset your admin password."
                );

            });

    </script>

</body>

</html>