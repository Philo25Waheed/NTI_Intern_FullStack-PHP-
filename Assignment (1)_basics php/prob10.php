<?php
$tests = array(6, 4, 9, 3, 12, 8, 7);

sort($tests);

foreach ($tests as $value) {
    echo $value . " ";
}
// Output: 3 4 6 7 8 9 12
?>