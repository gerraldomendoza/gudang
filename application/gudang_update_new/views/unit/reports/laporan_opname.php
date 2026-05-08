<?php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan Opname ".$nama_bulan_opname.".xls");
?>
<!DOCTYPE html>
<html>     
<head>
    <title>Data Barang</title>
    <style type="text/css">
        .tg  {border-collapse:collapse;border-spacing:0;}
        .tg td{border-color:black;border-style:solid;border-width:1px;font-family:Arial, sans-serif;font-size:14px;
          overflow:hidden;padding:10px 5px;word-break:normal;}
        .tg th{border-color:black;border-style:solid;border-width:1px;font-family:Arial, sans-serif;font-size:14px;
          font-weight:normal;text-align: center;overflow:hidden;padding:10px 5px;word-break:normal;}
        .tg .tg-7btt{border-color:inherit;font-weight:bold;text-align:center;vertical-align:center}
        .tg .tg-fymr{border-color:inherit;font-weight:bold;text-align:center;vertical-align:center}
        .tg .tg-0pky{border-color:inherit;text-align:center;vertical-align:top}
        .tg .tg-1pky{border-color:inherit;text-align:right;vertical-align:top}
        .tg .tg-2pky{border-color:inherit;text-align:left;vertical-align:top}
        .tg .tg-0lax{font-weight:bold;text-align:center;vertical-align:top}
        .tg .tg-1lax{font-weight:bold;text-align:right;vertical-align:top}
        .tg .tg-amwm{font-weight:bold;text-align:center;vertical-align:top}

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
<table class="tg">  
<div class="judul">LAPORAN OPNAME BARANG TAHUN <?php echo $tahun_opname; ?><br/></div>
<div class="judul"> UNIT <?php echo $unit_asal; ?> <br/></div>
<div class="judul1">SISA AKHIR <?php echo $nama_bulan_opname; ?></div>
<thead>
  <tr></tr>
  <tr>
    <th class="tg-fymr" rowspan="2">No</th>
    <th class="tg-fymr" rowspan="2">Kode Barang</th>
    <th class="tg-fymr" rowspan="2">Nama Barang</th>
    <th class="tg-fymr" rowspan="2">STN</th>
    <th class="tg-fymr" rowspan="2">Jumlah Barang</th>
    <th class="tg-fymr" rowspan="2">KET</th>
  </tr>
  <tr>
  </tr></thead>
<tbody>
<?php 
                          $no = 1;
                          $total_jumlah_barang = 0;

                          foreach ($data_opname  as $lp) {
                            $total_jumlah_barang += $lp['stok_unit'];?>   
  <tr>
    <td class="tg-0pky"><?php echo $no++; ?></td>
    <td class="tg-2pky">'<?php echo $lp['kode_barang']; ?></td>
    <td class="tg-2pky"><?php echo $lp['nama_barang']; ?></td>
    <td class="tg-0pky"><?php echo $lp['satuan']; ?></td>
    <td class="tg-0pky"><?php echo $lp['stok_unit']; ?></td>
    <td class="tg-0pky"></td>
  </tr>
  <?php } ?>
</tbody>
<tr>
    <td class="tg-amwm" colspan="4">Total</td>
    <td class="tg-0lax"><?php echo $total_jumlah_barang; ?></td>
    <td class="tg-0lax"></td>
</tr>
</table>
</body>
</html>