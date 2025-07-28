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

$tanggal_awal = $tgl_awal_input; 
$bulan_awal = date("n", strtotime($tanggal_awal)); 
$tanggal_akhir = $tgl_akhir_input; 
$bulan_akhir = date("n", strtotime($tanggal_akhir)); 

$nama_bulan_awal = $nama_bulan_indonesia[$bulan_awal]; 
$nama_bulan_akhir = $nama_bulan_indonesia[$bulan_akhir];

$tanggal_sekarang = date('d');
$bulan_sekarang = $nama_bulan_indonesia[date('n')];
$tahun_sekarang = date('Y');

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Data Barang ".$nama_bulan_awal."-".$nama_bulan_akhir.".xls");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 100px; /* Space for signatures */
        }

        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }

        .judul, .judul1 {
            font-weight: bold;
            text-align: center;
            font-size: 20px;
            margin: 10px 0;
        }

        .judul1 {
            font-size: 17px;
        }

        .penandatangan {
            width: 100%;
            position: absolute;
            bottom: 20px;
            left: 0;
            display: flex;
            justify-content: space-between;
            padding: 0 20px;
            box-sizing: border-box;
        }

        .penandatangan .left, .penandatangan .right {
            width: 50%;
            vertical-align: top;
        }

        .penandatangan .left {
            text-align: left;
        }

        .penandatangan .right {
            text-align: right;
        }

        .penandatangan p {
            margin: 0;
        }

        .penandatangan .right p {
            border: none;
        }
    </style>
</head>
<body>
    <div class="judul">Laporan Persediaan Barang (<?php echo $unit_asal; ?>)<br/></div>
    <div class="judul1">Bulan <?php echo $nama_bulan_awal; ?></div>
    
    <table>
        <thead>
            <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Nama Barang</th>
                <th rowspan="2">STN</th>
                <th rowspan="2">Barang Masuk <?php echo $nama_bulan_awal;?></th>
                <th rowspan="2">Barang Keluar <?php echo $nama_bulan_awal;?></th>
                <th rowspan="2">Sisa Akhir <?php echo $nama_bulan_awal;?></th>
            </tr>
            <tr></tr>
        </thead>
        <tbody>
        <?php 
            $no = 1;
            foreach ($grouped_laporan as $lp) {?>   
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $lp['nama_barang']; ?></td>
            <td><?php echo $lp['satuan']; ?></td>  
            <td><?php echo number_format($lp['jml_masuk'], 0, ',', '.'); ?></td>
            <td><?php echo number_format($lp['jml_keluar'], 0, ',', '.'); ?></td>
            <td><?php echo number_format($lp['sisa_akhir'], 0, ',', '.'); ?></td>    
        </tr>
        <?php } ?>
        </tbody>
    </table>
            </br>

    <!-- Penanda Tangan Pejabat -->
    <div class="penandatangan">
        <div class="left">
            <p>&nbsp;</p>
            <p>&nbsp;</p>
            <p>Padang, <?php echo $tanggal_sekarang . ' ' . $bulan_sekarang . ' ' . $tahun_sekarang; ?></p>
            <p>Mengetahui,</p>
            <p>Penanggung Jawab Logistik,</p>
            <p>&nbsp;</p>
            <p>&nbsp;</p>
            <p>&nbsp;</p>
            <p><strong><?php echo $nama_pegawai; ?></strong></p>
        </div>
        <div class="right">
            <p>&nbsp;</p>
            <p>&nbsp;</p>
            <p>&nbsp;</p>
            <p>&nbsp;</p>
            <p>&nbsp;</p>
        </div>
    </div>
</body>
</html>
