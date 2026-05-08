<?php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Data Pengadaan Barang.xls");
?>
 
<!DOCTYPE html>
<html>
<head>
    <title>Data Pengeluaran Barang </title>
</head>
<body>     
    <table>
    <caption>Data Pengeluaran Barang</caption>
        <tr>
            <th>No</th>
            <th>Tanggal Pengeluaran</th>
            <th>No Batch</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Jumlah Pengeluaran</th>
            <th>Harga Satuan</th>
            <th>Total Harga</th>
        </tr>     
        <?php 
            $no = 1;
            foreach ($barang_keluar as $item) {?>   
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $item->tanggal; ?></td>
            <td><?php echo $item->no_batch; ?></td>
            <td><?php echo $item->kode_barang; ?></td>                                                                                                                                   
            <td><?php echo $item->nama_barang; ?></td>                                                                                                                                   
            <td><?php echo $item->jumlah_pengeluaran; ?></td>                                                                                                                                   
            <td><?php echo "Rp " . number_format($item->harga, 0, ',', '.'); ?></td>                                                                    
            <td><?php echo "Rp " . number_format($item->harga * $item->jumlah_pengeluaran, 0, ',', '.'); ?></td>
        </tr>
        <?php } ?> 
    </table>
</body>
</html>