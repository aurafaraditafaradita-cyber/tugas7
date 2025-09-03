<?php
// Data array berisi nama-nama
$nama = ["Aura", "Aura", "Aura"];

// Mulai HTML
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>No</th><th>Nama</th></tr>";

// Looping menggunakan for
for ($i = 0; $i < count($nama); $i++) {
    $no = $i + 1;
    echo "<tr>";
    echo "<td>$no</td>";
    echo "<td>{$nama[$i]}</td>";
    echo "</tr>";
}

echo "</table>";
?>
