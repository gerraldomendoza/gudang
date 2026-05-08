<?php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Data Pengadaan Barang.xls");
?>
 
<!DOCTYPE html>
<html>
<head>
    <title>Data Pengadaan Barang </title>
</head>
<body>          
    <table>
    <caption>Data Pengadaan Barang</caption>
        <tr>
            <th>No</th>
            <th>Tanggal Pengadaan</th>
            <th>No Batch</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Jumlah Pengadaan</th>
            <th>Harga Satuan</th>
            <th>Total Harga</th>
        </tr>     
        <?php 
            $no = 1;
            foreach ($barang_masuk as $item) {?>   
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $item->tanggal; ?></td>
            <td><?php echo $item->no_batch; ?></td>
            <td><?php echo $item->kode_barang; ?></td>                                                                                                                                   
            <td><?php echo $item->nama_barang; ?></td>                                                                                                                                   
            <td><?php echo $item->jml_pengadaan; ?></td>                                                                                                                                   
            <td><?php echo "Rp " . number_format($item->harga, 0, ',', '.'); ?></td>                                                                    
            <td><?php echo "Rp " . number_format($item->harga * $item->jml_pengadaan, 0, ',', '.'); ?></td>
        </tr>
        <?php } ?> 
    </table>
</body>
</html>