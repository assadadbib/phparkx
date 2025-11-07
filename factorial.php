<?php
function factorial($num) {
    $result = 1;

    for ($i = 1; $i <= $num; $i++) {
        $result *= $i;
    }

    return $result;
}


$input = 5;
echo "Input: $input → Output: " . factorial($input);
?>
