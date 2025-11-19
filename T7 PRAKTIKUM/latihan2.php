<?php
// latihan.php
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Latihan Pengulangan & Tabel Perkalian</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    h2 { margin-top: 30px; }
    .even-list { background:#f8f8f8; padding:10px; border-radius:6px; display:inline-block; }
    table { border-collapse: collapse; margin-top:10px; }
    table, th, td { border: 2px solid #444; }
    th, td { width:40px; height:36px; text-align:center; padding:4px; }
    th.header { background: #2ecc40; color: #000; font-weight:700; } /* hijau header */
    td.leftcol { background: #2ecc40; font-weight:700; } /* hijau kolom kiri */
    td.mul3 { background: #ffd800; } /* kuning untuk kelipatan 3 */
    td.normal { background: #7fdbff; } /* biru muda untuk lainnya */
    caption { caption-side: top; font-weight:bold; margin-bottom:6px; }
  </style>
</head>
<body>

  <h1>Latihan Pengulangan & Tabel Perkalian (1–10)</h1>

  <h2>1) Menampilkan bilangan genap dari 1 sampai 10</h2>
  <div class="even-list">
    <?php
      $evens = [];
      for ($i = 1; $i <= 10; $i++) {
        if ($i % 2 == 0) {
          $evens[] = $i;
        }
      }
      // tampilkan dengan pemisah koma
      echo "Bilangan genap: " . implode(", ", $evens);
    ?>
  </div>

  <h2>2) Tabel perkalian 1 sampai 10</h2>
  <table>
    <caption>Tabel Perkalian 1 - 10</caption>
    <thead>
      <tr>
        <th class="header">bilangan</th>
        <?php for ($j = 1; $j <= 10; $j++): ?>
          <th class="header"><?php echo $j; ?></th>
        <?php endfor; ?>
      </tr>
    </thead>
    <tbody>
      <?php
        for ($i = 1; $i <= 10; $i++):
      ?>
        <tr>
          <td class="leftcol"><?php echo $i; ?></td>
          <?php
            for ($j = 1; $j <= 10; $j++):
              $prod = $i * $j;
              // kelas: kelipatan 3 -> kuning, selain -> biru muda
              $cls = ($prod % 3 == 0) ? 'mul3' : 'normal';
          ?>
            <td class="<?php echo $cls; ?>"><?php echo $prod; ?></td>
          <?php endfor; ?>
        </tr>
      <?php endfor; ?>
    </tbody>
  </table>

</body>
</html>
