<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Food Management System</h1>
    <p class="text-center">Logged in as <strong><?php echo htmlspecialchars($_SESSION['role']); ?></strong></p>

    <div class="text-center">
        <a href="transactions/create.php" class="btn">➕ Add Food Item</a>
        <a href="transactions/read.php" class="btn">📋 View Food Items</a>
        <a href="transactions/update.php" class="btn">✏️ Update Food Item</a>
        <a href="transactions/delete.php" class="btn">🗑️ Delete Food Item</a>
    </div>

    <div class="text-center mt-4">
        <a href="auth/logout.php" class="btn">🚪 Logout</a>
    </div>
</div>
</body>
</html>
