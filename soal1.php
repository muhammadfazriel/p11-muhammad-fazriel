<!DOCTYPE html>
<html>
<head><title>Hitung Saldo Bank</title></head>
<body>
    <h3>Simulasi Tabungan</h3>
    <form method="POST" action="">
        Saldo Awal: <input type="number" name="saldo_awal" value="1000000"><br>
        Jangka Waktu (Bulan): <input type="number" name="bulan" value="5"><br>
        <input type="submit" name="hitung" value="Hitung">
    </form>
    <hr>

    <?php
    if (isset($_POST['hitung'])) {
        $saldo = $_POST['saldo_awal'];
        $jangka_waktu = $_POST['bulan'];
        $admin = 9000;

        echo "Saldo Awal: Rp. " . number_format($saldo, 0, ',', '.') . "<br>";
        echo "Lama Menabung: $jangka_waktu bulan <br><br>";
        echo "<table border='1' cellpadding='5' cellspacing='0'>";
        echo "<tr><th>Bulan Ke</th><th>Bunga (%)</th><th>Bunga (Rp)</th><th>Admin</th><th>Saldo Akhir</th></tr>";

        for ($i = 1; $i <= $jangka_waktu; $i++) {
            // Cek bunga berdasarkan saldo bulan berjalan
            // Karena bunga p.a (per annum/tahun), maka dibagi 12 untuk bunga bulanan
            if ($saldo < 1100000) {
                $persen_bunga = 3; // 3% setahun
            } else {
                $persen_bunga = 4; // 4% setahun
            }

            // Hitung nominal bunga bulanan
            $bunga_rp = $saldo * ($persen_bunga / 100) / 12;
            
            // Hitung saldo baru
            $saldo_sebelumnya = $saldo;
            $saldo = ($saldo + $bunga_rp) - $admin;

            echo "<tr>";
            echo "<td>$i</td>";
            echo "<td>$persen_bunga% p.a</td>";
            echo "<td>Rp. " . number_format($bunga_rp, 2, ',', '.') . "</td>";
            echo "<td>Rp. " . number_format($admin, 0, ',', '.') . "</td>";
            echo "<td>Rp. " . number_format($saldo, 2, ',', '.') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "<h4>Total Saldo Akhir: Rp. " . number_format($saldo, 2, ',', '.') . "</h4>";
    }
    ?>
</body>
</html>