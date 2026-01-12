<?php
// Data Inventaris Obat UKS (Simulasi Data)
$obat_uks = [
    ["nama" => "Paracetamol", "kategori" => "Pereda Nyeri", "stok" => 15, "satuan" => "Tablet"],
    ["nama" => "Antasida Doen", "kategori" => "Obat Lambung", "stok" => 5, "satuan" => "Tablet"],
    ["nama" => "Betadine", "kategori" => "Antiseptik", "stok" => 3, "satuan" => "Botol"],
    ["nama" => "Kain Kasa", "kategori" => "Peralatan", "stok" => 20, "satuan" => "Pcs"],
    ["nama" => "Promag", "kategori" => "Obat Lambung", "stok" => 0, "satuan" => "Tablet"],
];

// Fungsi untuk menentukan status stok
function cekStatus($stok) {
    if ($stok <= 0) return "<span style='color:red;'>Habis</span>";
    if ($stok <= 5) return "<span style='color:orange;'>Hampir Habis</span>";
    return "<span style='color:green;'>Tersedia</span>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Informasi UKS</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f7f6; }
        h2 { color: #2c3e50; border-bottom: 2px solid #27ae60; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #27ae60; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        .container { max-width: 800px; margin: auto; }
    </style>
</head>
<body>

<div class="container">
    <h2>🏥 Inventaris Obat UKS Sekolah</h2>
    <p>Tanggal Laporan: <?php echo date("d-m-Y"); ?></p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Obat</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($obat_uks as $index => $obat): ?>
            <tr>
                <td><?= $index + 1; ?></td>
                <td><?= $obat['nama']; ?></td>
                <td><?= $obat['kategori']; ?></td>
                <td><?= $obat['stok'] . " " . $obat['satuan']; ?></td>
                <td><?= cekStatus($obat['stok']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>