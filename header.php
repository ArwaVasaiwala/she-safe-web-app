<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header>
    <h1>SheSafe</h1>

    <nav>
        <a href="index.php">Home</a> |
        <a href="safety.php">Safety Tips</a> |
        <a href="helpline.php">Helplines</a> |
        <a href="contact.php">Contact</a>

        <span style="float:right;">
            <?php if (isset($_SESSION['user'])): ?>
                 Welcome, <strong><?php echo htmlspecialchars($_SESSION['user']); ?></strong> |
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a> |
                <a href="register.php">Register</a>
            <?php endif; ?>
        </span>
    </nav>
    <hr>
</header>
