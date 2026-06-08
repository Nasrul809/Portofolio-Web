<?php
$r = 7;
$s = 10;
$phi = pi();

$luas_alas = $phi * $r * $r;
$luas_permukaan = ($phi * $r * $r) + ($phi * $r * $s);


echo "Luas Alas = $luas_alas <br>";
echo "Luas Permukaan = $luas_permukaan <br>";
?>