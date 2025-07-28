<?php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Data_Penerimaan_Barang_" . $tgl_faktur . ".xls");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Penerimaan Barang</title>
    <style>
        th, td {
            padding: 5px;
            text-align: left;
        }
        th {
            font-weight: bold;
        }
        .right-align {
            text-align: right;
        }
        .center-align {
            text-align: center;
        }
    </style>
</head>
<body>
<?php 
$grouped_data = [];
foreach ($laporan as $lp) {
    $key = $lp['no_kontrak'] . '|' . $lp['no_faktur'];
    if (!isset($grouped_data[$key])) {
        $grouped_data[$key] = [
            'no_kontrak' => $lp['no_kontrak'],
            'no_faktur' => $lp['no_faktur'],
            'tgl_faktur' => $lp['tgl_faktur'],
            'tgl_terima' => $lp['tgl_terima'],
            'nama_supplier' => $lp['nama_supplier'],
            'tgl_kontrak_awal' => $lp['tgl_kontrak_awal'],
            'tgl_kontrak_akhir' => $lp['tgl_kontrak_akhir'],
            'kode_anggaran' => $lp['kode_anggaran'],
            'items' => []
        ];
    }
    $grouped_data[$key]['items'][] = $lp;
}

foreach ($grouped_data as $key => $data) {
    $total_harga_sum = 0;
?> 
<table border="1">
    <tr>
        <th colspan="9" style="border:none;"></th>
    </tr>
    <tr>
        <td colspan="2" style="border:none;">Tanggal Faktur: <?php echo $data['tgl_faktur']; ?></td>
        <td colspan="7" style="border:none;"></td>
    </tr>
    <tr>
        <td colspan="2" style="border:none;">Tanggal Terima: <?php echo $data['tgl_terima']; ?></td>
        <td colspan="7" style="border:none;"></td>
    </tr>
    <tr>
        <td colspan="2" style="border:none;">Nama Supplier: <?php echo $data['nama_supplier']; ?></td>
        <td colspan="7" style="border:none;"></td>
    </tr>
    <tr>
        <td colspan="9" style="border:none;"></td>
    </tr>
    <tr>
        <th class="center-align">No</th>
        <th class="center-align">Nama Barang</th>
        <th class="center-align">STN</th>
        <th class="center-align">Jml Brg</th>
        <th class="center-align">Harga Satuan</th>
        <th class="center-align">Total Harga</th>
        <th class="center-align">Jml Brg Terima</th>
        <th class="center-align">Sisa</th>
        <th class="center-align">KET</th>
    </tr>
    <tbody>
    <?php 
    $no = 1;
    foreach ($data['items'] as $item) {
        $sisa = $item['jml_brg_kontrak'] - $item['jml_brg_terima'];
        $total_harga = $item['jml_brg_kontrak'] * $item['harga'];
        $total_harga_sum += $total_harga;
    ?> 
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $item['nama_barang']; ?></td>
        <td class="center-align"><?php echo $item['satuan']; ?></td>
        <td class="center-align"><?php echo number_format($item['jml_brg_kontrak'], 0, ',', '.'); ?></td>
        <td class="right-align"><?php echo number_format($item['harga'], 2, ',', '.'); ?></td>
        <td class="right-align"><?php echo number_format($total_harga, 2, ',', '.'); ?></td>
        <td class="center-align"><?php echo number_format($item['jml_brg_terima'], 0, ',', '.'); ?></td>
        <td class="center-align"><?php echo number_format($sisa, 0, ',', '.'); ?></td>
        <td><?php echo $item['ket']; ?></td>
    </tr>
    <?php } ?>
    <tr>
        <td colspan="5" class="right-align" style="font-weight:bold;">Jumlah</td>
        <td class="right-align" style="font-weight:bold;"><?php echo number_format($total_harga_sum, 2, ',', '.'); ?></td>
        <td colspan="3" style="font-weight:bold;"></td>
    </tr>
    <tr>
        <td colspan="9" style="border:none;">
            <?php echo $data['no_kontrak']; ?> 
            <?php echo $data['tgl_kontrak_awal']; ?> 
            <?php echo $data['tgl_kontrak_akhir']; ?> 
            Kode Anggaran: <?php echo $data['kode_anggaran']; ?>
        </td>
    </tr>
</tbody>
</table>
<?php } ?>
</body>
</html>
