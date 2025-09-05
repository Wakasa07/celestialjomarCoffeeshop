<?php
$coffee = $_POST['coffee_type'] ?? '';
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;
$unit_price = 0;
if ($coffee == "Espresso") {
    $unit_price = 80;
} elseif ($coffee == "Cappuccino") {
    $unit_price = 100;
} elseif ($coffee == "Latte") {
    $unit_price = 110;
} elseif ($coffee == "Americano") {
    $unit_price = 90;
} else {
    $error = "Invalid coffee selected.";
}
$total_price = $unit_price * $quantity;
$discount = 0;
if ($quantity >= 10) {
    $discount = $total_price * 0.15;
}
$final_price = $total_price - $discount;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Summary</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootswatch Cyborg Theme -->
    <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.2/dist/cyborg/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card text-bg-dark border-light shadow-lg">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">✅ Order Summary</h4>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger text-center"><?= $error ?></div>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item bg-dark text-light"><strong>Coffee:</strong> <?= htmlspecialchars($coffee) ?></li>
                        <li class="list-group-item bg-dark text-light"><strong>Quantity:</strong> <?= $quantity ?></li>
                        <li class="list-group-item bg-dark text-light"><strong>Price per Cup:</strong> PHP <?= number_format($unit_price, 2) ?></li>
                        <li class="list-group-item bg-dark text-light"><strong>Total:</strong> PHP <?= number_format($total_price, 2) ?></li>
                        <?php if ($discount > 0): ?>
                            <li class="list-group-item bg-dark text-success"><strong>Discount (15%):</strong> -PHP <?= number_format($discount, 2) ?></li>
                        <?php endif; ?>
                        <li class="list-group-item bg-dark text-warning fw-bold"><strong>Final Price:</strong> PHP <?= number_format($final_price, 2) ?></li>
                    </ul>
                <?php endif; ?>

                <a href="coffeeshop.php" class="btn btn-outline-light mt-4 w-100">← Back to Order Page</a>
            </div>
        </div>
    </div>
</body>
</html>
