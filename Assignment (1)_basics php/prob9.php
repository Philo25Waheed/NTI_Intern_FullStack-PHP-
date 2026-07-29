<?php

// using FOR loop
echo "using FOR loop <br>";
$tests = array(1, "tariq", 1.5, true, 7, 's', false);
$count = count($tests);

for ($i = 0; $i < $count; $i++) {
    if (!is_bool($tests[$i])) {
        echo $tests[$i] . " ";
    }
}

echo "<br> ------------------ <br>";

// using WHILE loop
echo "using WHILE loop <br>";
$tests = array(1, "tariq", 1.5, true, 7, 's', false);
$count = count($tests);
$i = 0;

while ($i < $count) {
    if (!is_bool($tests[$i])) {
        echo $tests[$i] . " ";
    }
    $i++;
}
?>