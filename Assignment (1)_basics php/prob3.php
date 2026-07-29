<?php
function sumArray($numbers) {
    $sum = 0;
    foreach ($numbers as $number) {
        $sum += $number;
    }
    return $sum;
}

// Function usage
echo sumArray([5, 10, 15, 20]); // Output: 50
?>