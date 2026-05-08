<?php
$nama_bulan_indonesia = array(
            1 => "Januari",
            2 => "Februari",
            3 => "Maret",
            4 => "April",
            5 => "Mei",
            6 => "Juni",
            7 => "Juli",
            8 => "Agustus",
            9 => "September",
            10 => "Oktober",
            11 => "November",
            12 => "Desember"
        );
        
        // $tanggal_awal = $tgl_awal_input; 
        // $bulan_awal = date("n", strtotime($tanggal_awal)); 
        // $tanggal_akhir = $tgl_akhir_input; 
        // $bulan_akhir = date("n", strtotime($tanggal_akhir)); 
        // $tgl_awal_out = $tgl_awal_output;
        // $bulan_awal_out = date("n", strtotime($tgl_awal_out)); 
        // $tgl_akhir_out = $tgl_akhir_output;
        // $bulan_akhir_out = date("n", strtotime($tgl_akhir_out)); 



        $nama_bulan_awal = $nama_bulan_indonesia[$bulan_awal]; 
        $nama_bulan_akhir = $nama_bulan_indonesia[$bulan_akhir];
        $nama_bulan_awal_out = $nama_bulan_indonesia[$bulan_awal_out]; 
        $nama_bulan_akhir_out = $nama_bulan_indonesia[$bulan_akhir_out]; 

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Data Barang ".$nama_bulan_awal."-".$nama_bulan_akhir.".xls");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }

        .judul {
            font-weight: bold;
            text-align: center;
            font-size: 20px;
        }
        .judul1 {
            font-weight: bold;
            text-align: center;
            font-size: 17px;
        }
    </style>
</head>
<body>     
    <table>
        <div class="judul">DATA BARANG <br/></div>
        <div class="judul1">Bulan <?php echo $tgl_awal_input; ?> s/d <?php echo $tgl_akhir_input; ?></div>
        <thead>
            <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Kode Barang</th>
                <th rowspan="2">Nama Barang</th>
                <th rowspan="2">STN</th>
                <th colspan="3">Sisa Akhir <?php echo $tgl_awal_input; ?></th>
                <th colspan="3">Barang Masuk <?php echo $tgl_awal_input; ?> s/d <?php echo $tgl_akhir_input; ?></th>
                <th colspan="3">Barang Keluar <?php echo $tgl_awal_input; ?> s/d <?php echo $tgl_akhir_input; ?></th>
                <th colspan="3">Sisa Akhir <?php echo $tgl_akhir_input; ?></th>
            </tr>
            <tr>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Total Harga</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Total Harga</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Total Harga</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            foreach ($grouped_laporan as $dt) { 
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $dt['kode_barang']; ?></td>
                <td><?php echo $dt['nama_barang']; ?></td>
                <td><?php echo $dt['satuan']; ?></td>
                <td><?php echo number_format($dt['sisa_awal']); ?></td>
                <td><?php echo number_format($dt['harga_sisa_awal']); ?></td>
                <td><?php echo number_format($dt['total_harga_sisa_awal']); ?></td>
                <td><?php echo number_format($dt['jml_masuk']); ?></td>
                <td><?php echo number_format($dt['harga_masuk']); ?></td>
                <td><?php echo number_format($dt['total_harga_masuk']); ?></td>
                <td><?php echo number_format($dt['jml_keluar']); ?></td>
                <td><?php echo number_format($dt['harga_keluar']); ?></td>
                <td><?php echo number_format($dt['total_harga_keluar']); ?></td>
                <td><?php echo number_format($dt['sisa_akhir']); ?></td>
                <td><?php echo number_format($dt['harga_sisa_akhir']); ?></td>
                <td><?php echo number_format($dt['total_harga_sisa_akhir']); ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>

