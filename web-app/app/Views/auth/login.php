<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Plastic Mo, Points Mo</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/login.css'); ?>">
</head>
<body>

<div class="kiosk">

    <div class="topbar">
        <span class="status-pill"><span class="status-dot"></span>ESP32 ONLINE</span>
        <span class="status-pill"><span class="status-dot"></span>CAM CONNECTED</span>
        <span class="status-pill"><span class="status-dot"></span>MACHINE READY</span>
    </div>

    <div class="screen">

        <form action="/login" method="post">

            <div class="brand-logo">
                <img
                    src="<?= base_url('assets/images/csso.png'); ?>"
                    alt="Logo"
                    class="logo-image">
            </div>

            <h1 class="brand-title">Plastic Mo, Points Mo</h1>
            <p class="brand-subtitle">Reverse Vending Machine Points System</p>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="error-line is-visible">
                    &#9888; <?= session()->getFlashdata('error'); ?>
                </div>
            <?php endif; ?>

            <div class="field">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Enter your username"
                    autocomplete="username"
                    required>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required>
            </div>

            <button type="submit" class="btn">Log In <span class="arrow">&#8594;</span></button>

            <div class="footer-status">
                <span class="status-dot"></span>System ready &mdash; awaiting login
            </div>

        </form>

    </div>

</div>

</body>
</html>