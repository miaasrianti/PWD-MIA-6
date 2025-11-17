<!DOCTYPE html>
<html>
<head>
    <title>Soal 2 - Tabel Perkalian</title>
</head>
<body>

<h3>Soal 2: Tabel Perkalian 1–10</h3>

<table border="1" cellspacing="0" cellpadding="5">

    <tr>
        <td style="background:white; font-weight:bold;">bilangan</td>

        <?php
        // Header kolom 1–10
        for ($i = 1; $i <= 10; $i++) {
            echo "<td style='background:lightgreen; font-weight:bold; text-align:center;'>$i</td>";
        }
        ?>
    </tr>

    <?php
    for ($baris = 1; $baris <= 10; $baris++) {

        echo "<tr>";
        echo "<td style='background:lightgreen; font-weight:bold; text-align:center;'>$baris</td>";

        for ($kolom = 1; $kolom <= 10; $kolom++) {

            $hasil = $baris * $kolom;

            if ($hasil % 2 == 0) {
                $warna = "#66e0ff"; // biru untuk genap
            } else {
                $warna = "yellow";  // kuning untuk ganjil
            }

            echo "<td style='background:$warna; text-align:center;'>$hasil</td>";
        }

        echo "</tr>";
    }
    ?>

</table>

</body>
</html>
