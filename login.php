<?php
session_start();

$pesanError = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h3>Silakan Login</h3>

    <?php if ($pesanError): ?>
        <p style="color: red;"><strong><?= $pesanError; ?></strong></p>
    <?php endif; ?>

    <form action="proses_login.php" method="post">
        <input type="text" name="username" placeholder="Username" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>