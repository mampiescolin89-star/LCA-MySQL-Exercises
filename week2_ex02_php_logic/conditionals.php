<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Logic - Conditionals</title>
</head>
<body>
    <h1>Conditionals and Operators</h1>

    <?php
    // Budget calculator: arithmetic and assignment operators.
    $totalBudget = 5000;
    $groceries = 1800;
    $transport = 900;
    $entertainment = 650;
    $balance = $totalBudget;
    $balance -= $groceries + $transport + $entertainment;

    echo "<h2>Monthly Budget Calculator</h2>";
    echo "<p>Total budget: R" . number_format($totalBudget, 2) . "</p>";
    echo "<p>Groceries: R" . number_format($groceries, 2) . "</p>";
    echo "<p>Transport: R" . number_format($transport, 2) . "</p>";
    echo "<p>Entertainment: R" . number_format($entertainment, 2) . "</p>";
    echo "<p><strong>Remaining balance: R" . number_format($balance, 2) . "</strong></p>";

    // Age category checker: if, elseif, and else.
    $age = 25;
    if ($age < 12) {
        $ageCategory = "Child";
    } elseif ($age >= 13 && $age <= 17) {
        $ageCategory = "Teen";
    } elseif ($age >= 18 && $age <= 64) {
        $ageCategory = "Adult";
    } else {
        $ageCategory = "Senior";
    }

    echo "<h2>Age Category</h2>";
    echo "<p>A person aged $age is an: <strong>$ageCategory</strong>.</p>";

    // Switch statement example.
    $dayNumber = 5;
    switch ($dayNumber) {
        case 1:
            $dayName = "Monday";
            break;
        case 2:
            $dayName = "Tuesday";
            break;
        case 3:
            $dayName = "Wednesday";
            break;
        case 4:
            $dayName = "Thursday";
            break;
        case 5:
            $dayName = "Friday";
            break;
        default:
            $dayName = "Weekend";
    }
    echo "<h2>Switch Statement</h2>";
    echo "<p>Day number $dayNumber is $dayName.</p>";

    // Simple-interest calculator.
    $principal = 10000;
    $rate = 5;
    $years = 3;
    $interest = $principal * ($rate / 100) * $years;
    $totalAmount = $principal + $interest;

    echo "<h2>Simple Interest Calculator</h2>";
    echo "<p>Principal: R" . number_format($principal, 2) . ", rate: $rate%, years: $years.</p>";
    echo "<p>Interest earned: R" . number_format($interest, 2) . "</p>";
    echo "<p><strong>Total amount: R" . number_format($totalAmount, 2) . "</strong></p>";

    // Logical operators: voting eligibility.
    $voterAge = 22;
    $isRegistered = true;
    $canVote = $voterAge >= 18 && $voterAge <= 35 && $isRegistered;

    echo "<h2>Voter Eligibility Check</h2>";
    if ($canVote) {
        echo "<p>The registered voter aged $voterAge is eligible.</p>";
    } else {
        echo "<p>The person is not eligible. They must be registered and aged from 18 to 35.</p>";
    }
    ?>
</body>
</html>
