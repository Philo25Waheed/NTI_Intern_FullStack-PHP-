<?php
function calculate($num1, $num2) {
    $multiplication = $num1 * $num2;
    $difference = $num1 - $num2;
    
    echo "Multiplication: " . $multiplication . "<br>";
    echo "Difference: " . $difference . "<br>";

    if ($num2 != 0) {
        $division = $num1 / $num2;
        echo "Division: " . $division . "<br>";
    } else {
        echo "Division by zero is not allowed.<br>";
    }
}

// Function usage
calculate(10, 2);
?>