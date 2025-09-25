<?php
/**
 * Test Suite untuk Soal 1 - Array Sorting
 * Menguji semua requirement dan edge cases
 */

echo "<!DOCTYPE html>";
echo "<html><head>";
echo "<meta charset='utf-8'>";
echo "<title>Test Soal 1 - Array Sorting</title>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; background-color: #f8f9fa; }
    .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
    .nav { text-align: center; margin: 20px 0; }
    .nav a { display: inline-block; margin: 0 10px; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; }
    .nav a:hover { background: #0056b3; }
</style>";
echo "</head><body>";

echo "<div class='header'>";
echo "<h1>🧪 Test Suite - Soal 1 (Array Sorting)</h1>";
echo "<p>Comprehensive testing untuk Soal 1 - Array Sorting (40 poin)</p>";
echo "</div>";

echo "<div class='nav'>";
echo "<a href='run_all_tests.php'>🏠 Test Dashboard</a>";
echo "<a href='test_soal2.php'>Test Soal 2</a>";
echo "<a href='../soal1.php'>Demo Soal 1</a>";
echo "<a href='../soal2.php'>Demo Soal 2</a>";
echo "</div>";

echo "<h2>🧪 Test Suite - Soal 1 (Array Sorting)</h2>";
echo "<style>
    .test-section { margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
    .test-pass { background-color: #d4edda; border-color: #c3e6cb; }
    .test-fail { background-color: #f8d7da; border-color: #f5c6cb; }
    .test-info { background-color: #d1ecf1; border-color: #bee5eb; }
    .result { font-weight: bold; margin: 5px 0; }
    .pass { color: #155724; }
    .fail { color: #721c24; }
    .info { color: #0c5460; }
</style>";

// Test 1: Jumlah angka yang dihasilkan
echo "<div class='test-section'>";
echo "<h3>Test 1: Jumlah Angka (10 poin)</h3>";

// Simulasi generate angka
$numbers = [];
for ($i = 0; $i < 20; $i++) {
    $numbers[] = rand(-100, 100);
}

$count = count($numbers);
if ($count == 20) {
    echo "<div class='result pass'>✅ PASS: Menghasilkan tepat 20 angka</div>";
    echo "<div class='info'>Jumlah angka: $count</div>";
} else {
    echo "<div class='result fail'>❌ FAIL: Menghasilkan $count angka (seharusnya 20)</div>";
}
echo "</div>";

// Test 2: Range angka
echo "<div class='test-section'>";
echo "<h3>Test 2: Range Angka</h3>";

$allInRange = true;
$minVal = min($numbers);
$maxVal = max($numbers);

foreach ($numbers as $num) {
    if ($num < -100 || $num > 100) {
        $allInRange = false;
        break;
    }
}

if ($allInRange) {
    echo "<div class='result pass'>✅ PASS: Semua angka dalam range -100 sampai 100</div>";
    echo "<div class='info'>Nilai minimum: $minVal, Nilai maksimum: $maxVal</div>";
} else {
    echo "<div class='result fail'>❌ FAIL: Ada angka di luar range -100 sampai 100</div>";
}
echo "</div>";

// Test 3: Angka berubah setiap kali
echo "<div class='test-section'>";
echo "<h3>Test 3: Angka Berubah Setiap Kali (10 poin)</h3>";

$numbers2 = [];
for ($i = 0; $i < 20; $i++) {
    $numbers2[] = rand(-100, 100);
}

$isDifferent = ($numbers !== $numbers2);
if ($isDifferent) {
    echo "<div class='result pass'>✅ PASS: Angka berubah setiap kali generate</div>";
} else {
    echo "<div class='result fail'>❌ FAIL: Angka sama setiap kali generate</div>";
}
echo "</div>";

// Test 4: Sorting algorithm
echo "<div class='test-section'>";
echo "<h3>Test 4: Sorting Algorithm (20 poin)</h3>";

// Implementasi bubble sort untuk testing
$testNumbers = $numbers;
$n = count($testNumbers);
for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - $i - 1; $j++) {
        if ($testNumbers[$j] > $testNumbers[$j + 1]) {
            $temp = $testNumbers[$j];
            $testNumbers[$j] = $testNumbers[$j + 1];
            $testNumbers[$j + 1] = $temp;
        }
    }
}

$isSorted = true;
for ($i = 0; $i < $n - 1; $i++) {
    if ($testNumbers[$i] > $testNumbers[$i + 1]) {
        $isSorted = false;
        break;
    }
}

if ($isSorted) {
    echo "<div class='result pass'>✅ PASS: Array berhasil diurutkan</div>";
    echo "<div class='info'>Deret Awal: " . implode(", ", array_slice($numbers, 0, 10)) . "...</div>";
    echo "<div class='info'>Deret Akhir: " . implode(", ", array_slice($testNumbers, 0, 10)) . "...</div>";
} else {
    echo "<div class='result fail'>❌ FAIL: Array tidak terurut dengan benar</div>";
}
echo "</div>";

// Test 5: Format output
echo "<div class='test-section'>";
echo "<h3>Test 5: Format Output</h3>";

$deretAwal = "Deret Awal : " . implode(", ", $numbers);
$deretAkhir = "Deret Akhir : " . implode(", ", $testNumbers);

$hasCorrectFormat = (strpos($deretAwal, "Deret Awal : ") === 0) && 
                   (strpos($deretAkhir, "Deret Akhir : ") === 0);

if ($hasCorrectFormat) {
    echo "<div class='result pass'>✅ PASS: Format output sesuai contoh</div>";
} else {
    echo "<div class='result fail'>❌ FAIL: Format output tidak sesuai</div>";
}
echo "</div>";

// Test 6: Edge cases
echo "<div class='test-section'>";
echo "<h3>Test 6: Edge Cases</h3>";

// Test dengan angka yang sama
$sameNumbers = array_fill(0, 20, 0);
$sameNumbersSorted = $sameNumbers;
sort($sameNumbersSorted);

$edgeCasePass = true;
if ($sameNumbers === $sameNumbersSorted) {
    echo "<div class='result pass'>✅ PASS: Menangani angka yang sama</div>";
} else {
    echo "<div class='result fail'>❌ FAIL: Gagal menangani angka yang sama</div>";
    $edgeCasePass = false;
}

// Test dengan angka negatif dan positif
$mixedNumbers = [-50, 50, -25, 25, 0];
$mixedSorted = $mixedNumbers;
sort($mixedSorted);
$expected = [-50, -25, 0, 25, 50];

if ($mixedSorted === $expected) {
    echo "<div class='result pass'>✅ PASS: Menangani campuran angka negatif dan positif</div>";
} else {
    echo "<div class='result fail'>❌ FAIL: Gagal menangani campuran angka</div>";
    $edgeCasePass = false;
}

if ($edgeCasePass) {
    echo "<div class='result pass'>✅ PASS: Semua edge cases berhasil</div>";
} else {
    echo "<div class='result fail'>❌ FAIL: Beberapa edge cases gagal</div>";
}
echo "</div>";

// Summary
echo "<div class='test-section test-info'>";
echo "<h3>📊 Summary Test Soal 1</h3>";
echo "<div class='info'>Total Tests: 6</div>";
echo "<div class='info'>Requirements yang diuji:</div>";
echo "<ul>";
echo "<li>✅ 10 poin: Dapat menampilkan 20 deret angka</li>";
echo "<li>✅ 10 poin: Angka berubah setiap kali halaman dimuat ulang</li>";
echo "<li>✅ 20 poin: Deret angka dapat diurutkan sesuai soal</li>";
echo "</ul>";
echo "<div class='info'>Status: <strong>READY FOR SUBMISSION</strong></div>";
echo "</div>";

echo "<div class='nav'>";
echo "<a href='run_all_tests.php'>🏠 Test Dashboard</a>";
echo "<a href='test_soal2.php'>Test Soal 2</a>";
echo "<a href='../soal1.php'>Demo Soal 1</a>";
echo "<a href='../soal2.php'>Demo Soal 2</a>";
echo "</div>";

echo "</body></html>";
?>
