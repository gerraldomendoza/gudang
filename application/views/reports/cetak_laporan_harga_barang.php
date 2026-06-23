<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Unit</th>
            <th>Nilai Distribusi</th>
        </tr>
    </thead>

    <tbody>

        <?php
        $no = 1;
        $grand_total = 0;

        foreach ($laporan as $row) :

            $grand_total += $row->total_nilai;
        ?>

            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row->nama_unit; ?></td>
                <td class="text-right">
                    <?= number_format($row->total_nilai, 2, ',', '.'); ?>
                </td>
            </tr>

        <?php endforeach; ?>

        <tr>
            <th colspan="2">TOTAL</th>
            <th class="text-right">
                <?= number_format($grand_total, 2, ',', '.'); ?>
            </th>
        </tr>

    </tbody>
</table>