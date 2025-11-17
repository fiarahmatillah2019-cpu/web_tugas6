<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 6 Praktikum PWD 1</title>

    <style>

        th, td{
            border: 2px solid black;
            width: 30px;
            height: 30px;
            text-align: left;
            font-size: 25px;
        }
        
        .header { background: yellow; }
        .side   { background: lime; }
        .genap  { background: cyan; }
        .ganjil { background: yellow; }

    </style>
</head>

<body>

    <h2>Soal 1: Looping 1 - 10 (Genap)</h2>
    <?php
    for ($i = 1; $i <= 10; $i++) {
        if ($i % 2 == 0) {
            echo "$i ";
        }
    }
    ?>

    <h2>Soal 2: Tabel Perkalian Matriks 1 - 10</h2>

    <table border="1">
        <tr>
            <th>bilangan</th>
            <?php
            for ($j = 1; $j <= 10; $j++) {
                echo "<th style='background:lime;'>$j</th>";
            }
            ?>
        </tr>

        <?php
        for ($baris = 1; $baris <= 10; $baris++) {

            echo "<tr>";

            // Header kiri (angka 1–10)
            echo "<th class='side'>$baris</th>";

            // Isi kolom
            for ($kolom = 1; $kolom <= 10; $kolom++) {

                $hasil = $baris * $kolom;

                // Tentukan warna
                if ($hasil % 2 == 0) {
                    $warna = "genap";
                } else {
                    $warna = "ganjil";
                }

                echo "<td class='$warna'>$hasil</td>";
            }

            echo "</tr>";
        }
        ?>
    </table>

</body>
</html>
