<!DOCTYPE html>
<html>

<head>
    <title>Laporan Nilai Distribusi Barang Per Unit</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td {
            border: 1px solid #000;
            padding: 5px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .mt-20 {
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <h3 class="text-center">
        LAPORAN NILAI DISTRIBUSI BARANG PER UNIT
    </h3>

    <table style="border:none">
        <tr>
            <td style="border:none;width:150px">Periode</td>
            <td style="border:none">
                : <?= date('d-m-Y', strtotime($tgl_awal)); ?>
                s/d
                <?= date('d-m-Y', strtotime($tgl_akhir)); ?>
            </td>
        </tr>

        <tr>
            <td style="border:none">Unit</td>
            <td style="border:none">
                : <?= $nama_unit; ?>
            </td>
        </tr>
    </table>

    <br>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Kode Barang</th>
                <th>Nama Barang</th>
                <th width="10%">Qty</th>
                <th width="15%">Harga Rata-rata</th>
                <th width="15%">Nilai</th>
            </tr>
        </thead>

        <tbody>

            <?php
            $no = 1;
            $grand_total = 0;

            foreach ($laporan as $row) :

                $grand_total += $row->nilai;
            ?>

                <tr>
                    <td class="text-center">
                        <?= $no++; ?>
                    </td>

                    <td style="mso-number-format:'\@';">
                        <?= $row->kode_barang ?>
                    </td>

                    <td>
                        <?= $row->nama_barang; ?>
                    </td>

                    <td class="text-right">
                        <?= number_format($row->qty); ?>
                    </td>

                    <td class="text-right">
                        <?= number_format($row->harga_rata, 2, ',', '.'); ?>
                    </td>

                    <td class="text-right">
                        <?= number_format($row->nilai, 2, ',', '.'); ?>
                    </td>
                </tr>

            <?php endforeach; ?>

            <tr>
                <th colspan="5" class="text-right">
                    TOTAL
                </th>

                <th class="text-right">
                    <?= number_format($grand_total, 2, ',', '.'); ?>
                </th>
            </tr>

        </tbody>
    </table>

</body>

</html>