<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice Discount Calculator</title>
</head>
<body>

    <h2>Invoice & Discount Calculator</h2>

    <form method="POST" action="">
        <label>Unit Price:</label><br>
        <input type="text" name="price" required><br><br>

        <label>Quantity:</label><br>
        <input type="text" name="quantity" required><br><br>

        <button type="submit">Calculate Total</button>
    </form>

    <hr>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $price = $_POST['price'];
        $quantity = $_POST['quantity'];

        // 1. Check if inputs are numeric (reject letters/symbols)
        if (!is_numeric($price) || !is_numeric($quantity)) {
            echo "<p style='color:red;'>Error: Inputs must be valid numbers only.</p>";
        } 
        // 2. Check if inputs are non-negative
        elseif ($price < 0 || $quantity < 0) {
            echo "<p style='color:red;'>Error: Negative values are not allowed.</p>";
        } 
        // 3. Process calculation if data is valid
        else {
            $totalBeforeDiscount = $price * $quantity;
            $discountRate = ($totalBeforeDiscount >= 1000) ? 0.15 : 0.10; // 15% if >= 1000, else 10%

            $discountValue = $totalBeforeDiscount * $discountRate;
            $totalAfterDiscount = $totalBeforeDiscount - $discountValue;

            echo "<h3>Invoice Summary:</h3>";
            echo "Total Before Discount: $" . number_format($totalBeforeDiscount, 2) . "<br>";
            echo "Discount Rate: " . ($discountRate * 100) . "%<br>";
            echo "Discount Amount: $" . number_format($discountValue, 2) . "<br>";
            echo "<strong>Total After Discount: $" . number_format($totalAfterDiscount, 2) . "</strong>";
        }
    }
    ?>

</body>
</html>