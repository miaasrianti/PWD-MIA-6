<!DOCTYPE html>
<html>
<head>
    <title>Soal 1 - Angka Genap</title>
</head>
<body>

<h3>Soal 1: Tampilkan Angka Genap dari 1 sampai 10</h3>

<?php
for ($i = 1; $i <= 10; $i++) {
    if ($i % 2 == 0) {
        echo $i . " ";
    }
}
?>

</body>
</html>
