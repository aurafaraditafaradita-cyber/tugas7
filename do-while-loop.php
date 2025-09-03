<?php
// Data array berisi nama-nama
$nama = ["Aura", "Aura", "Aura"];

// Hitung jumlah data
$jumlah = count($nama);

// Inisialisasi index
$i = 0;

// Mulai HTML
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>No</th><th>Nama</th></tr>";

// Looping menggunakan do-while
do {
    $no = $i + 1;
    echo "<tr>";
    echo "<td>$no</td>";
    echo "<td>{$nama[$i]}</td>";
    echo "</tr>";
    $i++;
} while ($i < $jumlah);

echo "</table>";
?>
