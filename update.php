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

// Fetch existing record
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION["user_id"]]);
$transaction = $stmt->fetch();

if (!$transaction) {
    die("Transaction not found.");
}

// Handle update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $food_name = trim($_POST["food_name"]);
    $quantity = $_POST["quantity"];
    $price = $_POST["price"];

    if (!empty($food_name) && $quantity >= 0 && $price >= 0) {
        $stmt = $pdo->prepare("UPDATE transactions SET food_name = ?, quantity = ?, price = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$food_name, $quantity, $price, $id, $_SESSION["user_id"]]);
        $success = "Transaction updated successfully!";
        $transaction["food_name"] = $food_name;
        $transaction["quantity"] = $quantity;
        $transaction["price"] = $price;
    } else {
        $error = "Please fill all fields correctly.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Transaction</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css"> <!-- ✅ link to your custom palette -->
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card card-custom shadow-lg p-4">
        <h3 class="mb-4 text-center" style="color: var(--color-brown);">Update Transaction</h3>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Food Name</label>
                <input type="text" name="food_name" class="form-control" value="<?= htmlspecialchars($transaction['food_name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity" class="form-control" min="0" value="<?= htmlspecialchars($transaction['quantity']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Price</label>
                <input type="number" name="price" step="0.01" class="form-control" min="0" value="<?= htmlspecialchars($transaction['price']) ?>" required>
            </div>
            <button type="submit" class="btn btn-red w-100">Update</button>
        </form>

        <div class="d-flex justify-content-between mt-3">
            <a href="dashboard.php" class="btn btn-brown">← Back to Dashboard</a>
            <a href="read.php" class="btn btn-yellow">View Transactions →</a>
        </div>
    </div>
</div>

</body>
</html>
