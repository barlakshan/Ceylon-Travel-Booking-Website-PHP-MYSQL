<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Already logged in: go straight to the dashboard.
if (!empty($_SESSION['admin'])) {
    header('Location: admin/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin login | Ceylon Travel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <main class="login">
        <div class="login-card">
            <div class="lock"><i class="fa fa-lock" aria-hidden="true"></i></div>
            <h1>Admin login</h1>
            <p class="subtitle">Ceylon Travel dashboard</p>

            <form action="login_form.php" method="post">
                <label class="form-input">
                    <i class="fas fa-user" aria-hidden="true"></i>
                    <input type="text" name="username" placeholder="Username" aria-label="Username" autocomplete="username" required autofocus>
                </label>
                <label class="form-input">
                    <i class="fas fa-key" aria-hidden="true"></i>
                    <input type="password" name="password" placeholder="Password" aria-label="Password" autocomplete="current-password" required>
                </label>
                <button type="submit" name="submit" class="btn-login">Login</button>
            </form>

            <a href="index.php" class="back-link"><i class="fa-solid fa-arrow-left-long"></i> Back to home</a>
        </div>
    </main>
</body>
</html>
