<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Logic - Loops</title>
</head>
<body>
    <h1>PHP Loops</h1>

    <h2>For Loop</h2>
    <?php
    for ($i = 0; $i <= 10; $i++) {
        echo "<p>i is equal to $i</p>";
    }
    ?>

    <h2>Foreach Loop: South African Cities</h2>
    <?php
    $cities = ["Cape Town", "Johannesburg", "Durban", "Pretoria", "Gqeberha"];
    foreach ($cities as $city) {
        echo "<p>$city</p>";
    }
    ?>

    <h2>While Loop</h2>
    <?php
    $countdown = 10;
    while ($countdown >= 0) {
        echo "<p>X is equal to: $countdown</p>";
        $countdown--;
    }
    ?>

    <h2>Do-While Loop</h2>
    <?php
    $counter = 6;
    do {
        echo "<p>Counter is equal to: $counter</p>";
        $counter++;
    } while ($counter <= 5);
    // Observation: do-while executes its body once before checking its condition.
    ?>
    <p>The output appears once because a do-while loop checks its condition after its first run.</p>
</body>
</html>
