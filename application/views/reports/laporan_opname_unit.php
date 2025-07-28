<!DOCTYPE html>
<html>

<head>
    <title>Data Barang</title>
</head>

<body>
    <table border="1">
        <thead>
            <tr>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Satuan</th>
                <th>Tgl Masuk</th>
                <th>Stok Sistem</th>
                <th>Stok Fisik</th>
                <th>Selisih</th>
                <th>Petugas</th>
                <th>Tgl Opname</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($laporan as $row) : ?>
                <tr>
                    <td style="mso-number-format:'\@'"><?= $row->kode_barang ?></td>
                    <td><?= $row->nama_barang ?></td>
                    <td><?= $row->satuan ?></td>
                    <td><?= $row->tgl_masuk_unit ?></td>
                    <td><?= $row->stok_sistem ?></td>
                    <td><?= $row->stok_fisik ?></td>
                    <td><?= $row->selisih ?></td>
                    <td><?= $row->nama_pegawai ?></td>
                    <td><?= date('d-m-Y', strtotime($row->tgl_opname)) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>

</html>