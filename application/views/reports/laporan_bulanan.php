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
$tgl_awal_out = $tgl_awal_input;
$bulan_awal_out = date("n", strtotime($tgl_awal_out));
$tgl_akhir_out = $tgl_akhir_input;
$bulan_akhir_out = date("n", strtotime($tgl_akhir_out));



$nama_bulan_awal = $nama_bulan_indonesia[$bulan_awal];
$nama_bulan_akhir = $nama_bulan_indonesia[$bulan_akhir];

$bulan_sisa_akhir = $bulan_awal - 1;
if ($bulan_sisa_akhir < 1) {
    $bulan_sisa_akhir = 12;
}
$nama_sisa_akhir = $nama_bulan_indonesia[$bulan_sisa_akhir];

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Data Barang " . $nama_bulan_awal . "-" . $nama_bulan_akhir . ".xls");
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

        th,
        td {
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
        <div class="judul">DATA BARANG <?php echo strtoupper($kat_barang); ?><br /></div>
        <div class="judul"><?php echo strtoupper($jenis_barang); ?><br /></div>
        <div class="judul1">Bulan <?php echo $nama_bulan_awal; ?> s/d <?php echo $nama_bulan_akhir; ?></div>
        <thead>
            <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Kode Barang</th>
                <th rowspan="2">Nama Barang</th>
                <th rowspan="2">STN</th>

                <th colspan="3">Stok Awal <?php echo $nama_bulan_awal; ?> s/d <?php echo $nama_bulan_akhir; ?></th>
                <th colspan="3">Barang Masuk <?php echo $nama_bulan_awal; ?> s/d <?php echo $nama_bulan_akhir; ?></th>
                <th colspan="3">Keluar Bersih <?php echo $nama_bulan_awal; ?> s/d <?php echo $nama_bulan_akhir; ?></th>
                <th colspan="3">Jumlah Retur <?php echo $nama_bulan_awal; ?> s/d <?php echo $nama_bulan_akhir; ?></th>
                <th colspan="3">Sisa Akhir <?php echo $nama_bulan_awal; ?> s/d <?php echo $nama_bulan_akhir; ?></th>
            </tr>
            <tr>
                <th>Qty</th>
                <th>Harga</th>
                <th>Total</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Total</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Total</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Total</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            foreach ($grouped_laporan as $lp) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td>'<?= $lp['kode_barang']; ?></td>
                    <td><?= $lp['nama_barang']; ?></td>
                    <td><?= $lp['satuan']; ?></td>

                    <td><?= number_format($lp['sisa_awal'], 0, ',', '.'); ?></td>
                    <td><?= number_format($lp['harga_sisa_awal'], 2, ',', '.'); ?></td>
                    <td><?= number_format($lp['total_sisa_awal'], 2, ',', '.'); ?></td>

                    <td><?= number_format($lp['barang_masuk'], 0, ',', '.'); ?></td>
                    <td><?= number_format($lp['harga_masuk'], 2, ',', '.'); ?></td>
                    <td><?= number_format($lp['total_masuk'], 2, ',', '.'); ?></td>

                    <td><?= number_format($lp['keluar_bersih'], 0, ',', '.'); ?></td>
                    <td><?= number_format($lp['harga_keluar'], 2, ',', '.'); ?></td>
                    <td><?= number_format($lp['total_keluar'], 2, ',', '.'); ?></td>

                    <td><?= number_format($lp['jumlah_retur'], 0, ',', '.'); ?></td>
                    <td><?= number_format($lp['harga_retur'], 2, ',', '.'); ?></td>
                    <td><?= number_format($lp['total_retur'], 2, ',', '.'); ?></td>

                    <td><?= number_format($lp['sisa_akhir'], 0, ',', '.'); ?></td>
                    <td><?= number_format($lp['harga_sisa'], 2, ',', '.'); ?></td>
                    <td><?= number_format($lp['total_sisa'], 2, ',', '.'); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>