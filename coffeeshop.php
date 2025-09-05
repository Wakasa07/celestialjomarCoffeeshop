<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Coffee Shop Order</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootswatch Cyborg Theme -->
    <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.2/dist/cyborg/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
     <div class="card text-bg-dark border-light shadow-lg">
     <div class="card-header bg-warning text-dark">
    <h3 class="mb-0">☕ Coffee Shop Order Form</h3>
    </div>
    <div class="card-body">
    <form action="coffeeshopback.php" method="POST">
    <div class="mb-3">
    <label for="coffee_type" class="form-label">Select Coffee</label>
    <select class="form-select" name="coffee_type" id="coffee_type" required>
    <option value="">-- Choose Coffee --</option>
    <option value="Espresso">Espresso - PHP 80</option>
    <option value="Cappuccino">Cappuccino - PHP 100</option>
    <option value="Latte">Latte - PHP 110</option>
    <option value="Americano">Americano - PHP 90</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" name="quantity" id="quantity" min="1" required>
                        <div class="form-text text-warning">Buy 10 or more and get 15% off!</div>
                    </div>

                    <button type="submit" class="btn btn-warning w-100 fw-bold">Place Order</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
