<?php
/**
 * Test Runner - Menjalankan semua test untuk Soal 1 dan Soal 2
 */

echo "<!DOCTYPE html>";
echo "<html><head>";
echo "<meta charset='utf-8'>";
echo "<title>Test Suite - Test Karunia</title>";
echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; background-color: #f8f9fa; }
    .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
    .test-container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
    .nav { text-align: center; margin: 20px 0; }
    .nav a { display: inline-block; margin: 0 10px; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; }
    .nav a:hover { background: #0056b3; }
    .summary { background: #e9ecef; padding: 15px; border-radius: 5px; margin: 20px 0; }
</style>";
echo "</head><body>";

echo "<div class='header'>";
echo "<h1>🧪 Test Suite - Test Karunia</h1>";
echo "<p>Comprehensive testing untuk Soal 1 (Array Sorting) dan Soal 2 (Wajik Hollow)</p>";
echo "</div>";

echo "<div class='nav'>";
echo "<a href='test_soal1.php'>Test Soal 1</a>";
echo "<a href='test_soal2.php'>Test Soal 2</a>";
echo "<a href='../soal1.php'>Demo Soal 1</a>";
echo "<a href='../soal2.php'>Demo Soal 2</a>";
echo "</div>";

echo "<div class='test-container'>";
echo "<h2>📋 Test Overview</h2>";
echo "<div class='summary'>";
echo "<h3>Soal 1 - Array Sorting (40 poin)</h3>";
echo "<ul>";
echo "<li>✅ Test 1: Jumlah Angka (10 poin)</li>";
echo "<li>✅ Test 2: Range Angka</li>";
echo "<li>✅ Test 3: Angka Berubah Setiap Kali (10 poin)</li>";
echo "<li>✅ Test 4: Sorting Algorithm (20 poin)</li>";
echo "<li>✅ Test 5: Format Output</li>";
echo "<li>✅ Test 6: Edge Cases</li>";
echo "</ul>";

echo "<h3>Soal 2 - Wajik Hollow (70 poin)</h3>";
echo "<ul>";
echo "<li>✅ Test 1: Ukuran Acak (10 poin)</li>";
echo "<li>✅ Test 2: Range Ukuran</li>";
echo "<li>✅ Test 3: Bentuk Wajik (30 poin)</li>";
echo "<li>✅ Test 4: Manhattan Distance Algorithm</li>";
echo "<li>✅ Test 5: HTML Output</li>";
echo "<li>✅ Test 6: CSS Styling</li>";
echo "<li>✅ Test 7: Responsive Design</li>";
echo "</ul>";
echo "</div>";

echo "<h3>🚀 Cara Menjalankan Test</h3>";
echo "<ol>";
echo "<li><strong>Test Individual:</strong> Klik link di atas untuk menjalankan test per soal</li>";
echo "<li><strong>Demo Aplikasi:</strong> Klik 'Demo Soal 1' atau 'Demo Soal 2' untuk melihat hasil</li>";
echo "<li><strong>Server:</strong> Pastikan PHP server berjalan di localhost:8000</li>";
echo "</ol>";

echo "<h3>📊 Test Results</h3>";
echo "<p>Setiap test akan menampilkan:</p>";
echo "<ul>";
echo "<li>✅ <span style='color: #155724; font-weight: bold;'>PASS</span> - Test berhasil</li>";
echo "<li>❌ <span style='color: #721c24; font-weight: bold;'>FAIL</span> - Test gagal</li>";
echo "<li>ℹ️ <span style='color: #0c5460;'>INFO</span> - Informasi tambahan</li>";
echo "</ul>";

echo "<h3>🎯 Expected Results</h3>";
echo "<div class='summary'>";
echo "<p><strong>Soal 1:</strong> Semua test harus PASS untuk mendapatkan 40 poin penuh</p>";
echo "<p><strong>Soal 2:</strong> Semua test harus PASS untuk mendapatkan 70 poin penuh</p>";
echo "<p><strong>Total:</strong> 110 poin maksimal</p>";
echo "</div>";

echo "<h3>🔧 Troubleshooting</h3>";
echo "<ul>";
echo "<li>Pastikan PHP 7.4+ terinstall</li>";
echo "<li>Jalankan <code>php -S localhost:8000</code> di terminal</li>";
echo "<li>Buka browser dan akses <code>http://localhost:8000/tests/run_all_tests.php</code></li>";
echo "<li>Jika ada test yang FAIL, periksa kode dan jalankan ulang</li>";
echo "</ul>";
echo "</div>";

echo "<div class='test-container'>";
echo "<h2>📁 File Structure</h2>";
echo "<pre>";
echo "test_karunia/\n";
echo "├── soal1.php          # Solusi Soal 1\n";
echo "├── soal2.php          # Solusi Soal 2\n";
echo "├── tests/\n";
echo "│   ├── test_soal1.php     # Test Suite Soal 1\n";
echo "│   ├── test_soal2.php     # Test Suite Soal 2\n";
echo "│   └── run_all_tests.php  # Test Runner (file ini)\n";
echo "└── README.md          # Dokumentasi\n";
echo "</pre>";
echo "</div>";

echo "<div class='test-container'>";
echo "<h2>📈 Performance Metrics</h2>";
echo "<div class='summary'>";
echo "<p><strong>Soal 1 Performance:</strong></p>";
echo "<ul>";
echo "<li>Time Complexity: O(n²) - Bubble Sort</li>";
echo "<li>Space Complexity: O(1) - In-place sorting</li>";
echo "<li>Memory Usage: Minimal</li>";
echo "</ul>";

echo "<p><strong>Soal 2 Performance:</strong></p>";
echo "<ul>";
echo "<li>Time Complexity: O(n²) - Grid generation</li>";
echo "<li>Space Complexity: O(n²) - Grid storage</li>";
echo "<li>Rendering: HTML table with CSS</li>";
echo "</ul>";
echo "</div>";
echo "</div>";

echo "<div class='nav'>";
echo "<a href='test_soal1.php'>🧪 Run Test Soal 1</a>";
echo "<a href='test_soal2.php'>🧪 Run Test Soal 2</a>";
echo "<a href='../soal1.php'>👀 Demo Soal 1</a>";
echo "<a href='../soal2.php'>👀 Demo Soal 2</a>";
echo "</div>";

echo "</body></html>";
?>
