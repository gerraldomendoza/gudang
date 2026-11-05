<?php
$is_excel = isset($is_excel) && $is_excel;
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Laporan Pengeluaran Gudang ke Unit - <?= htmlspecialchars($nama_unit); ?></title>
  <style>
    body {
      font-family: Arial, Helvetica, sans-serif;
      font-size: 11px;
      color: #333;
      margin: 15px;
    }

    .header-kop {
      text-align: center;
      margin-bottom: 15px;
      border-bottom: 2px solid #000;
      padding-bottom: 10px;
    }

    .header-kop h2 {
      margin: 0;
      font-size: 16px;
      text-transform: uppercase;
    }

    .header-kop h3 {
      margin: 4px 0;
      font-size: 14px;
      font-weight: normal;
    }

    .header-kop p {
      margin: 2px 0 0;
      font-size: 11px;
      color: #555;
    }

    .info-table {
      width: 100%;
      margin-bottom: 15px;
      border-collapse: collapse;
    }

    .info-table td {
      padding: 3px 6px;
      vertical-align: top;
      font-size: 11px;
      border: none;
    }

    .data-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }

    .data-table th,
    .data-table td {
      border: 1px solid #444;
      padding: 5px 6px;
      font-size: 10.5px;
    }

    .data-table th {
      background-color: #f0f0f0;
      text-align: center;
      font-weight: bold;
    }

    .text-center {
      text-align: center;
    }

    .text-end {
      text-align: right;
    }

    .text-start {
      text-align: left;
    }

    .fw-bold {
      font-weight: bold;
    }

    .text-string {
      mso-number-format: '\@';
    }

    .signature-section {
      width: 100%;
      margin-top: 30px;
      page-break-inside: avoid;
    }

    .signature-section td {
      border: none;
      font-size: 11px;
      text-align: center;
      vertical-align: top;
      width: 50%;
    }

    .signature-space {
      height: 60px;
    }

    .action-bar {
      margin-bottom: 15px;
      display: flex;
      gap: 10px;
    }

    .btn-action {
      background-color: #0d6efd;
      color: #fff;
      border: none;
      padding: 7px 15px;
      border-radius: 4px;
      cursor: pointer;
      font-size: 12px;
      text-decoration: none;
    }

    .btn-action.btn-secondary {
      background-color: #6c757d;
    }

    .btn-action:hover {
      opacity: 0.9;
    }

    @media print {
      body {
        margin: 5mm;
      }

      .no-print {
        display: none !important;
      }

      .data-table th {
        background-color: #eee !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }
    }
  </style>
</head>

<body>

  <?php if (!$is_excel) : ?>
    <div class="action-bar no-print">
      <button onclick="window.print()" class="btn-action">
        &#128438; Cetak Halaman
      </button>
      <button onclick="window.close()" class="btn-action btn-secondary">
        &#10006; Tutup
      </button>
    </div>
  <?php endif; ?>

  <div class="header-kop">
    <h2>RSUP DR. M. DJAMIL PADANG</h2>
    <h3>LAPORAN PENGELUARAN GUDANG UTAMA KE UNIT</h3>
    <p>Jl. Perintis Kemerdekaan, Sawahan Timur, Padang Timur, Kota Padang, Sumatera Barat</p>
  </div>

  <table class="info-table">
    <tr>
      <td width="15%"><strong>Periode Laporan</strong></td>
      <td width="35%">: <?= date('d/m/Y', strtotime($tgl_awal)); ?> s/d <?= date('d/m/Y', strtotime($tgl_akhir)); ?></td>
      <td width="15%"><strong>Unit Tujuan</strong></td>
      <td width="35%">: <?= htmlspecialchars($nama_unit); ?></td>
    </tr>
    <tr>
      <td><strong>Tanggal Cetak</strong></td>
      <td>: <?= date('d/m/Y H:i'); ?> WIB</td>
      <td><strong>Total Item Transaksi</strong></td>
      <td>: <?= !empty($laporan) ? count($laporan) : 0; ?> Data</td>
    </tr>
  </table>

  <table class="data-table">
    <thead>
      <tr>
        <th width="4%">No</th>
        <th width="9%">Tanggal</th>
        <th width="12%">No. Pengeluaran</th>
        <th width="12%">No. Permintaan</th>
        <th width="14%">Unit Tujuan</th>
        <th width="10%">Kode Barang</th>
        <th>Nama Barang</th>
        <th width="9%">No. Batch</th>
        <th width="6%">Qty</th>
        <th width="10%">Harga (Rp)</th>
        <th width="11%">Total Nilai (Rp)</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      $grand_qty = 0;
      $grand_nilai = 0;

      if (!empty($laporan)) :
        foreach ($laporan as $row) :
          $qty = (int)$row->jumlah_pengeluaran;
          $harga = (float)$row->harga;
          $subtotal = isset($row->subtotal) ? (float)$row->subtotal : ($qty * $harga);

          $grand_qty += $qty;
          $grand_nilai += $subtotal;
      ?>
          <tr>
            <td class="text-center"><?= $no++; ?></td>
            <td class="text-center"><?= date('d/m/Y', strtotime($row->tgl_pengeluaran)); ?></td>
            <td class="text-string text-center"><?= htmlspecialchars($row->id_pengeluaran); ?></td>
            <td class="text-string text-center"><?= htmlspecialchars($row->id_permintaan); ?></td>
            <td><?= htmlspecialchars($row->nama_unit); ?></td>
            <td class="text-string"><?= htmlspecialchars($row->kode_barang); ?></td>
            <td><?= htmlspecialchars($row->nama_barang); ?></td>
            <td class="text-string"><?= htmlspecialchars($row->no_batch ?: '-'); ?></td>
            <td class="text-end fw-bold"><?= number_format($qty, 0, ',', '.'); ?></td>
            <td class="text-end"><?= number_format($harga, 0, ',', '.'); ?></td>
            <td class="text-end fw-bold"><?= number_format($subtotal, 0, ',', '.'); ?></td>
          </tr>
        <?php endforeach;
      else : ?>
        <tr>
          <td colspan="11" class="text-center" style="padding: 15px;">
            Tidak ada transaksi pengeluaran barang pada periode dan unit yang dipilih.
          </td>
        </tr>
      <?php endif; ?>
    </tbody>
    <tfoot>
      <tr style="background-color: #f0f0f0; font-weight: bold;">
        <td colspan="8" class="text-end">TOTAL KESELURUHAN</td>
        <td class="text-end"><?= number_format($grand_qty, 0, ',', '.'); ?></td>
        <td class="text-center">-</td>
        <td class="text-end">Rp <?= number_format($grand_nilai, 0, ',', '.'); ?></td>
      </tr>
    </tfoot>
  </table>

  <table class="signature-section">
    <tr>
      <td>
        <p>Mengetahui,</p>
        <p><strong>Kepala Gudang / Penanggung Jawab</strong></p>
        <div class="signature-space"></div>
        <p>( .................................................... )</p>
        <p>NIP. ............................................</p>
      </td>
      <td>
        <p>Padang, <?= date('d F Y'); ?></p>
        <p><strong>Petugas Pengeluaran Barang</strong></p>
        <div class="signature-space"></div>
        <p>( .................................................... )</p>
        <p>NIP. ............................................</p>
      </td>
    </tr>
  </table>

</body>

</html>
