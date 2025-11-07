<?php
$str = "hello";
$reversed = "";
$length = strlen($str);

for ($i = $length - 1; $i >= 0; $i--) {
    $reversed .= $str[$i];
}

echo $reversed;
?>
