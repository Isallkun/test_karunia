<?php
// Ukuran acak: radius (jarak dari pusat ke sisi wajik)
// Silakan sesuaikan rentang agar nyaman tampil (semakin besar => wajik makin besar)
$radius = rand(6, 14);        // contoh acak 6..14
$N = 2 * $radius + 1;         // jumlah baris/kolom tabel (selalu ganjil)
$center = $radius;            // indeks pusat (0-based)
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8" />
<title>Soal 2 - Wajik</title>
<style>
  table { table-layout: fixed; border-collapse: collapse; margin: 16px 0; }
  td { width: 12px; height: 12px; padding: 0; }
  td.black { background-color: yellowgreen; } /* sesuai contoh */
</style>
</head>
<body>
<h3>Soal 2 (70 poin)</h3>
<p>Wajik hollow simetris dengan ukuran acak setiap reload. Radius = <b><?= $radius ?></b>, grid = <b><?= $N ?> x <?= $N ?></b>.</p>

<table>
  <?php for ($r = 0; $r < $N; $r++): ?>
    <tr>
      <?php for ($c = 0; $c < $N; $c++): ?>
        <?php
          // Kondisi tepi wajik (diamond) dengan jarak Manhattan = radius
          // |r - center| + |c - center| == radius
          $isEdge = (abs($r - $center) + abs($c - $center) == $radius);
        ?>
        <td class="<?= $isEdge ? 'black' : '' ?>"></td>
      <?php endfor; ?>
    </tr>
  <?php endfor; ?>
</table>

</body>
</html>
