<?php
$jumlah = 0;
for ($i = 3; $i <= 127; $i++) {
    if ($i % 6 == 0) {
        $jumlah++;
        echo "$i<br>";
    }
}
echo "Banyak bilangan kelipatan 6 = " . $jumlah;
?>