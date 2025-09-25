<?php
// Membuat deret angka acak
$numbers = [];
for ($i = 0; $i < 20; $i++) {
    $numbers[] = rand(-100, 100);
}

// Tampilkan deret awal
echo "Deret Awal : " . implode(", ", $numbers) . "<br>";

// Bubble Sort (tanpa built-in function sort)
$n = count($numbers);
for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - $i - 1; $j++) {
        if ($numbers[$j] > $numbers[$j + 1]) {
            // Tukar posisi
            $temp = $numbers[$j];
            $numbers[$j] = $numbers[$j + 1];
            $numbers[$j + 1] = $temp;
        }
    }
}

// Tampilkan deret akhir
echo "Deret Akhir : " . implode(", ", $numbers) . "<br>";
?>
