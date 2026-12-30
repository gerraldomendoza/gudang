<html>
<head>
    <meta charset="UTF-8">
</head>
<body>
    <table border="1">
        <thead>
            <tr>
                <th colspan="7" style="font-size: 16pt; text-align: center;">Master Barang</th>
            </tr>
            <tr>
                <th colspan="7" style="text-align: center;">Per tanggal <?php echo htmlspecialchars($tanggal_export, ENT_QUOTES, 'UTF-8'); ?></th>
            </tr>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Stok Global</th>
                <th>No Batch</th>
                <th>Stok Batch</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($barang as $index => $item) : ?>
                <?php
                $kode_barang = (string) $item['kode_barang'];
                $nama_barang = (string) $item['nama_barang'];
                $no_batch = (string) ($item['no_batch'] ?? '');
                if (preg_match('/^[=+\-@]/', $kode_barang)) {
                    $kode_barang = "\xE2\x80\x8B" . $kode_barang;
                }
                if (preg_match('/^[=+\-@]/', $nama_barang)) {
                    $nama_barang = "\xE2\x80\x8B" . $nama_barang;
                }
                if (preg_match('/^[=+\-@]/', $no_batch)) {
                    $no_batch = "\xE2\x80\x8B" . $no_batch;
                }
                ?>
                <tr>
                    <td><?php echo $index + 1; ?></td>
                    <td style="mso-number-format:'\@'"><?php echo htmlspecialchars($kode_barang, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td style="mso-number-format:'\@'"><?php echo htmlspecialchars($nama_barang, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string) $item['stok_global'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td style="mso-number-format:'\@'"><?php echo htmlspecialchars($no_batch, ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string) ($item['stok_batch'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars((string) ($item['harga'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
