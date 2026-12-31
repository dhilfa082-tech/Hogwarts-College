<!DOCTYPE html>
<html>
<head>
    <title>Student Login | Hogwarts College</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

<?php include __DIR__ . '/../header.php'; ?>

<section class="login-page">

    <div class="login-card">

        <div class="login-welcome">
            <div class="magic-symbol">⚡</div>
            <h1>HOGWARTS</h1>
            <h2>STUDENT PORTAL</h2>

            <div class="gold-line"></div>

            <h3>Welcome Back, Wizard!</h3>

            <p>
                Your magical journey continues here.
                Sign in to enter your student world
                and discover the magic of learning.
            </p>

            <div class="welcome-quote">
                "Learning never ends at Hogwarts."
            </div>
        </div>

        <div class="login-form">

            <h2>LOGIN</h2>
            <p class="login-subtitle">Access your student account</p>

            <form action="#" method="post">

                <label>Email Address</label>
                <input type="email" name="email"
                placeholder="Enter your email" required>

                <label>Password</label>
                <input type="password" name="password"
                placeholder="Enter your password" required>

                <div class="login-options">
                    <label>
                        <input type="checkbox" name="remember">
                        Remember me
                    </label>

                    <a href="#">Forgot Password?</a>
                </div>

                <button type="submit">SIGN IN</button>

                <p class="new-account">
                    New to Hogwarts?
                    <a href="/Hogwarts_college/register/">Create Account</a>
                </p>

            </form>

        </div>

    </div>

</section>

<?php include __DIR__ . '/../footer.php'; ?>

</body>
</html>