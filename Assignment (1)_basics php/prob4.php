<?php
$films = array("Fast", "Predestination", "Persuit", "Prestige");
$keyword = "avatar";
$found = "no";

foreach ($films as $film) {
    if (strtolower($film) === strtolower($keyword)) {
        $found = "yes";
        break; // Exit loop immediately once found
    }
}

echo $found;
?>