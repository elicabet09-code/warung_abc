<?php
include "config/koneksi.php";

$query = "SELECT * FROM tbl_barang";
$berhasil = mysqli_query($koneksi, $query);

if (!$berhasil) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<h2>Data Barang</h2>

<a href="dashboard.php">Kembali ke Dashboard</a> |
<a href="tambah_barang.php">Tambah Barang</a>

<table border="1">
    <tr>
        <th>Kode</th>
        <th>Nama Barang</th>
        <th>Harga Satuan</th>
        <th>Stok</th>
        <th>Kadaluarsa</th>
        <th>Aksi</th>
    </tr>

    <?php while ($data = mysqli_fetch_assoc($berhasil)) { ?>
        <tr>
            <td><?= $data['kode_barang']; ?></td>
            <td><?= $data['nama_barang']; ?></td>
            <td><?= $data['harga_satuan']; ?></td>
            <td><?= $data['stok']; ?></td>
            <td><?= $data['tanggal_kadaluarsa']; ?></td>
            <td>
                <a href="edit_barang.php?id=<?= $data['id_barang']; ?>">Edit</a>
                |
                <a href="hapus_barang.php?id=<?= $data['id_barang']; ?>">Hapus</a>
            </td>
        </tr>
    <?php } ?>
</table>