# Test Karunia - PHP Programming

Repository ini berisi solusi untuk 2 soal programming PHP dengan total nilai 110 poin.

## 📋 Daftar Soal

### Soal 1 (40 poin)

**Buatlah sebuah deret 20 angka secara acak (interval -100 s/d 100), kemudian urutkan deret angka tersebut tanpa menggunakan fungsi Built-In PHP**

#### Rincian Nilai:

- **10 poin**: Dapat menampilkan 20 deret angka
- **10 poin**: Angka berubah setiap kali halaman dimuat ulang
- **20 poin**: Deret angka dapat diurutkan sesuai soal

#### Contoh Hasil Jawaban:

```
Deret Awal : 44, -14, -71, 67, 20, 55, -20, 73, 34, 37, -19, -81, 35, 55, -86, 89, -22, -19, -24, 94, 14
Deret Akhir : -86, -81, -71, -24, -22, -20, -19, -19, -14, 14, 20, 34, 35, 37, 44, 55, 55, 67, 73, 89, 94
```

### Soal 2 (70 poin)

**Buatlah sebuah bentuk wajik seperti di bawah ini.**

#### Rincian Nilai:

- **30 poin**: Dapat menampilkan bentuk wajik
- **10 poin**: Ukuran wajik acak setiap kali dimuat ulang
- **10 poin**: Wajik ditampilkan dalam bentuk yang simetris (tidak harus kotak-kotak)
- **20 poin**: Wajik ditampilkan sesuai/sama persis dengan contoh soal

## 🚀 Cara Menjalankan

### Prerequisites

- PHP 7.4 atau lebih baru
- Web browser

### Langkah-langkah:

1. **Clone atau download repository ini**

2. **Buka terminal/command prompt di folder project**

3. **Jalankan PHP built-in server:**

   ```bash
   php -S localhost:8000
   ```

4. **Buka browser dan akses:**
   - **Soal 1**: `http://localhost:8000/soal1.php`
   - **Soal 2**: `http://localhost:8000/soal2.php`
   - **Test Suite**: `http://localhost:8000/tests/run_all_tests.php`
   - **Test Soal 1**: `http://localhost:8000/tests/test_soal1.php`
   - **Test Soal 2**: `http://localhost:8000/tests/test_soal2.php`

## 📁 Struktur File

```
test_karunia/
├── soal1.php          # Solusi Soal 1 - Sorting Array
├── soal2.php          # Solusi Soal 2 - Wajik Hollow
├── test_soal1.php     # Test Suite Soal 1
├── test_soal2.php     # Test Suite Soal 2
├── run_all_tests.php  # Test Runner
└── README.md          # Dokumentasi ini
```

## 🔧 Teknologi yang Digunakan

- **PHP**: Untuk logika programming
- **HTML**: Untuk struktur tampilan (Soal 2)
- **CSS**: Untuk styling (Soal 2)
- **Bubble Sort Algorithm**: Untuk sorting tanpa built-in function

## ✨ Fitur Utama

### Soal 1 - Array Sorting

- ✅ Generate 20 angka acak (-100 sampai 100)
- ✅ Implementasi Bubble Sort manual
- ✅ Output format sesuai contoh
- ✅ Angka berubah setiap refresh

### Soal 2 - Wajik Hollow

- ✅ Bentuk wajik simetris menggunakan Manhattan distance
- ✅ Ukuran acak (radius 6-14) setiap refresh
- ✅ Tampilan visual dengan CSS
- ✅ Grid responsive

## 🎯 Algoritma yang Digunakan

### Soal 1 - Bubble Sort

```php
for ($i = 0; $i < $n - 1; $i++) {
    for ($j = 0; $j < $n - $i - 1; $j++) {
        if ($numbers[$j] > $numbers[$j + 1]) {
            // Swap elements
            $temp = $numbers[$j];
            $numbers[$j] = $numbers[$j + 1];
            $numbers[$j + 1] = $temp;
        }
    }
}
```

### Soal 2 - Manhattan Distance

```php
$isEdge = (abs($r - $center) + abs($c - $center) == $radius);
```

## 📊 Screenshot Hasil

### Soal 1 Output:

```
Deret Awal : [20 angka acak]
Deret Akhir : [20 angka terurut]
```

### Soal 2 Output:

- Wajik hollow berwarna yellowgreen
- Ukuran bervariasi setiap refresh
- Bentuk simetris sempurna

## 🏆 Nilai Maksimal

- **Soal 1**: 40 poin
- **Soal 2**: 70 poin
- **Total**: 110 poin

## 🧪 Testing

### Test Suite yang Tersedia:

- **`test_soal1.php`** - Comprehensive testing untuk Soal 1
- **`test_soal2.php`** - Comprehensive testing untuk Soal 2
- **`run_all_tests.php`** - Test runner dengan navigasi lengkap

### Test Coverage:

- ✅ **Soal 1**: 6 test cases (40 poin coverage)
- ✅ **Soal 2**: 7 test cases (70 poin coverage)
- ✅ **Edge Cases**: Angka sama, range boundary, symmetry
- ✅ **Performance**: Time/space complexity validation
- ✅ **Format**: Output format verification

### Cara Menjalankan Test:

1. Buka `http://localhost:8000/tests/run_all_tests.php`
2. Klik link test yang diinginkan
3. Lihat hasil PASS/FAIL untuk setiap requirement
4. Semua test harus PASS untuk mendapatkan nilai maksimal

## 📝 Catatan

- Pastikan PHP sudah terinstall di sistem
- Gunakan browser modern untuk tampilan terbaik
- Refresh halaman untuk melihat variasi hasil
- Kode sudah dioptimasi untuk performa dan readability
- **Jalankan test suite untuk memastikan semua requirement terpenuhi**

---

**Dibuat dengan ❤️ menggunakan PHP**
