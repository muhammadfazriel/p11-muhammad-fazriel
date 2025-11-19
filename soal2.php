<?php
echo "<h3>Mencari Himpunan Penyelesaian x + y + z = 25</h3>";
echo "Diketahui x, y, z adalah bilangan asli (>= 1)<br><hr>";

$jumlah_kemungkinan = 0;
$target = 25;

// Karena bilangan asli dimulai dari 1, maka maksimal nilai x adalah 23 
// (karena y dan z minimal 1, jadi 23+1+1 = 25)
for ($x = 1; $x <= $target - 2; $x++) {
    for ($y = 1; $y <= $target - 2; $y++) {
        for ($z = 1; $z <= $target - 2; $z++) {
            if (($x + $y + $z) == $target) {
                echo "x = $x, y = $y, z = $z <br>";
                $jumlah_kemungkinan++;
            }
        }
    }
}

echo "<hr>";
echo "<b>Total pasangan yang ditemukan: $jumlah_kemungkinan kombinasi.</b>";
?>