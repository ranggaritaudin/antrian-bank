<?php
// Contoh data nasabah, bisa diganti dengan data dari database
$nasabah = [
    ['id' => '001', 'nama' => 'Budi Santoso', 'tgl_lahir' => '01-01-1990', 'telp' => '081234567', 'email' => '', 'alamat' => 'Jakarta'],
    ['id' => '002', 'nama' => 'Siti Aminah', 'tgl_lahir' => '15-05-1995', 'telp' => '082345678', 'email' => '', 'alamat' => 'Bandung'],
    ['id' => '003', 'nama' => 'Andi Wijaya', 'tgl_lahir' => '10-12-1987', 'telp' => '081345987', 'email' => '', 'alamat' => 'Surabaya'],
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Pegawai</title>
<style>
.container {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
h2 {
    margin-bottom: 10px;
}
button {
    padding: 5px 10px;
    margin: 5px 2px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
button.add { background-color: #4CAF50; color: white; }
button.export-excel { background-color: #2196F3; color: white; }
button.export-pdf { background-color: #f39c12; color: white; }
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}
th, td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: center;
}
th {
    background-color: #f2f2f2;
}
button.edit { background-color: #3498db; color: white; }
button.delete { background-color: #e74c3c; color: white; }
.pagination {
    margin-top: 10px;
    text-align: center;
}
.pagination button {
    padding: 5px 10px;
    margin: 0 2px;
}
</style>
</head>
<body>

<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2>Data Pegawai</h2>
        <div><?php echo date('d-m-Y H:i'); ?></div>
    </div>
    <div>
        <button class="add">+ Tambah Pegawai</button>
        <button class="export-excel">Export Excel</button>
        <button class="export-pdf">Export PDF</button>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Lengkap</th>
                <th>Tgl Lahir</th>
                <th>Telp</th>
                <th>Email</th>
                <th>Alamat</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($nasabah as $n): ?>
            <tr>
                <td><?php echo $n['id']; ?></td>
                <td><?php echo $n['nama']; ?></td>
                <td><?php echo $n['tgl_lahir']; ?></td>
                <td><?php echo $n['telp']; ?></td>
                <td><?php echo $n['email']; ?></td>
                <td><?php echo $n['alamat']; ?></td>
                <td>
                    <button class="edit">Edit</button>
                    <button class="delete">Hapus</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="pagination">
        <button>&laquo;</button>
        <button>1</button>
        <button>2</button>
        <button>3</button>
        <button>Next &raquo;</button>
    </div>
</div>
</body>
</html>