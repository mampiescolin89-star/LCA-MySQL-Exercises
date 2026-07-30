<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Logic - Functions</title>
</head>
<body>
    <h1>PHP Functions</h1>

    <?php
    function printGreeting($name) {
        echo "<p>Hello, $name! Welcome to TechVibe.</p>";
    }

    function multiply($a, $b) {
        return $a * $b;
    }

    function arrayLooper($array) {
        foreach ($array as $item) {
            echo "<p>$item</p>";
        }
    }

    function calculateDiscount($amount) {
        if ($amount > 1000) {
            return 10;
        } elseif ($amount >= 500) {
            return 5;
        } elseif ($amount >= 250) {
            return 2;
        }

        return 0;
    }

    echo "<h2>Greeting Function</h2>";
    printGreeting("Andre");

    echo "<h2>Multiply Function</h2>";
    $product = multiply(12, 8);
    echo "<p>12 multiplied by 8 is: $product</p>";

    echo "<h2>Array Looper Function</h2>";
    $fruits = ["Apples", "Bananas", "Mangoes", "Oranges", "Grapes"];
    arrayLooper($fruits);

    echo "<h2>Tiered Discount Calculator</h2>";
    $purchaseAmount = 1250;
    $discountPercentage = calculateDiscount($purchaseAmount);
    $discountAmount = $purchaseAmount * ($discountPercentage / 100);
    $finalAmount = $purchaseAmount - $discountAmount;

    echo "<p>Purchase amount: R" . number_format($purchaseAmount, 2) . "</p>";
    echo "<p>Discount: $discountPercentage% (R" . number_format($discountAmount, 2) . ")</p>";
    echo "<p><strong>Final amount after discount: R" . number_format($finalAmount, 2) . "</strong></p>";
    ?>
</body>
</html>
