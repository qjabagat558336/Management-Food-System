<?php
session_start();
require 'db.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    die("Invalid transaction ID.");
}

// Handle delete confirmation
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["confirm"])) {
        $stmt = $pdo->prepare("DELETE FROM transactions WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $_SESSION["user_id"]]);
        $success = "Transaction deleted successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Transaction</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css"> <!-- ✅ link to your custom palette -->
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card card-custom shadow-lg p-4">
        <h3 class="text-center mb-4" style="color: var(--color-brown);">Delete Transaction</h3>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success text-center"><?= $success ?></div>
            <div class="text-center mt-3">
                <a href="read.php" class="btn btn-yellow">Back to Transactions</a>
            </div>
        <?php else: ?>
            <p class="text-center text-muted">Are you sure you want to delete this record?</p>

            <form method="POST" class="text-center mt-3">
                <button type="submit" name="confirm" class="btn btn-red">Yes, Delete</button>
                <a href="read.php" class="btn btn-brown ms-2">Cancel</a>
            </form>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
