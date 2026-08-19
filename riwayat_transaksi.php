<?php
//riwaya_transaksi.php

$sql ="SELECT t.id_transaksi,t.no_transaksi, t.tanggal, t.total_bayar,";
$sql ="FROM tbl_transaksi t";
$sql ="JOIN tbl_user u ON t.id_transaksi = u.id_user";
$sql ="ORDER BY t.tanggal DESC";
?>

     ...
        <tr><th>no. transaksi</th><th>tanggal</th><th>kasir</th></tr>
            <th>total bayar</th><th>aksi</th></tr>
        <?php while ($row = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?php echo $row['no_transaksi']; ?></td>
            <td><?php echo $row['tanggal']; ?></td>
            <td><?php echo $row['nama_kasir']; ?></td>
            <td><?php echo number_format($row['total_bayar'],0,','.'); ?></td>
            <td><a href="struk.php?id=<?php echo $row['id_transaksi'] ?>">cetak</a></td>
        </tr>
        <?php } ?>