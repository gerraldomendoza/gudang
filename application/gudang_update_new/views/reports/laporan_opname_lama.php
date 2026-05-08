<?php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan Opname " . $nama_bulan_opname . ".xls");
?>
<!DOCTYPE html>
<html>

<head>
    <title>Data Barang</title>
    <style type="text/css">
        .tg {
            border-collapse: collapse;
            border-spacing: 0;
        }

        .tg td {
            border-color: black;
            border-style: solid;
            border-width: 1px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            overflow: hidden;
            padding: 10px 5px;
            word-break: normal;
        }

        .tg th {
            border-color: black;
            border-style: solid;
            border-width: 1px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            font-weight: normal;
            text-align: center;
            overflow: hidden;
            padding: 10px 5px;
            word-break: normal;
        }

        .tg .tg-7btt {
            border-color: inherit;
            font-weight: bold;
            text-align: center;
            vertical-align: center
        }

        .tg .tg-fymr {
            border-color: inherit;
            font-weight: bold;
            text-align: center;
            vertical-align: center
        }

        .tg .tg-0pky {
            border-color: inherit;
            text-align: center;
            vertical-align: top
        }

        .tg .tg-1pky {
            border-color: inherit;
            text-align: right;
            vertical-align: top
        }

        .tg .tg-2pky {
            border-color: inherit;
            text-align: left;
            vertical-align: top
        }

        .tg .tg-0lax {
            font-weight: bold;
            text-align: center;
            vertical-align: top
        }

        .tg .tg-1lax {
            font-weight: bold;
            text-align: right;
            vertical-align: top
        }

        .tg .tg-amwm {
            font-weight: bold;
            text-align: center;
            vertical-align: top
        }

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
    <table class="tg">
        <div class="judul">Laporan Opname Barang Tahun <?php echo $tahun_opname; ?><br /></div>
        <div class="judul1">Bulan <?php echo $nama_bulan_opname; ?></div>
        <thead>
            <tr></tr>
            <tr>
                <th class="tg-fymr" rowspan="2">No</th>
                <th class="tg-fymr" rowspan="2">Kode Barang</th>
                <th class="tg-fymr" rowspan="2">Nama Barang</th>
                <th class="tg-fymr" rowspan="2">STN</th>
                <th class="tg-7btt" colspan="3">Sisa Akhir <?php echo $nama_bulan_opname; ?></th>
                <th class="tg-fymr" rowspan="2">KET</th>
            </tr>
            <tr>
                <th class="tg-fymr">Jumlah Barang</th>
                <th class="tg-fymr">Harga Satuan</th>
                <th class="tg-fymr">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $total_harga = 0;
            $total_jumlah_barang = 0;
            $total_harga_semua = 0;

            foreach ($data_opname  as $lp) {
                $total_harga = $lp['stok_batch'] * $lp['harga'];
                $total_jumlah_barang += $lp['stok_batch'];
                $total_harga_semua += $total_harga; ?>
                <tr>
                    <td class="tg-0pky"><?php echo $no++; ?></td>
                    <td class="tg-2pky">'<?php echo $lp['kode_barang']; ?></td>
                    <td class="tg-2pky"><?php echo $lp['nama_barang']; ?></td>
                    <td class="tg-0pky"><?php echo $lp['satuan']; ?></td>
                    <td class="tg-0pky"><?php echo $lp['stok_batch']; ?></td>
                    <td class="tg-1pky"><?php echo number_format($lp['harga'], 2, ',', '.'); ?></td>
                    <td class="tg-1pky"><?php echo number_format($total_harga, 2, ',', '.'); ?></td>
                    <td class="tg-0pky"></td>
                </tr>
            <?php } ?>
        </tbody>
        <tr>
            <td class="tg-amwm" colspan="4">Total</td>
            <td class="tg-0lax"><?php echo $total_jumlah_barang; ?></td>
            <td class="tg-0lax"></td>
            <td class="tg-1lax"><?php echo number_format($total_harga_semua, 2, ',', '.'); ?></td>
            <td class="tg-0lax"></td>
        </tr>
    </table>
</body>

</html>