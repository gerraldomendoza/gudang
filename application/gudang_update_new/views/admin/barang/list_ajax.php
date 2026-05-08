<table class="table table-hover">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Stok</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $role_spi = $this->session->userdata('id_akses');
        $no = $page + 1;
        foreach ($barang as $dp) {
        ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><a class="bx-flashing-hover" href="#" onclick="viewBarang('<?php echo $dp['id'] ?>')"><strong><?php echo $dp['kode_barang']; ?></strong></a></td>
                <td><?php echo $dp['nama_barang']; ?></td>
                <td>
                    <?php if ($dp['stok_global'] <= 0) { ?>
                        <a href="#" onclick="viewTraceBarang('<?php echo $dp['kode_barang']; ?>')"><span class="badge bg-danger"><?php echo $dp['stok_global']; ?></span>
                        <?php } elseif ($dp['stok_global'] >= $dp['buffer_stok']) { ?>
                            <a href="#" onclick="viewTraceBarang('<?php echo $dp['kode_barang']; ?>')"><span class="badge bg-success"><?php echo $dp['stok_global']; ?></span>
                            <?php } elseif ($dp['stok_global'] <= $dp['buffer_stok']) { ?>
                                <a href="#" onclick="viewTraceBarang('<?php echo $dp['kode_barang']; ?>')"><span class="badge bg-warning"><?php echo $dp['stok_global']; ?></span>
                                <?php } elseif ($dp['stok_global'] <= (0.3 * $dp['buffer_stok'])) { ?>
                                    <span class="badge bg-danger"><?php echo $dp['stok_global']; ?></span>
                                <?php } elseif ($dp['stok_global'] <= 0) { ?>
                                    <span class="badge bg-danger"><?php echo $dp['stok_global']; ?></span></a>
                            <?php } ?>
                </td>
                <td>
                    <?php if ($role_spi != 9) : ?>
                        <span class="btn rounded-pill btn-icon btn-danger bx-flashing-hover"> <a class="btn" href="<?php echo base_url('barang/delete/' . $dp['kode_barang']); ?>" onclick="return confirm('Are you sure you want to delete this item?');"><span class="btn rounded-pill btn-icon btn-danger bx-flashing-hover"><i class="bx bx-trash"></i></span></a></span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php
        } ?>
    </tbody>
</table>
<?php echo $links; ?>