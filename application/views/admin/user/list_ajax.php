<table class="table table-hover">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Pegawai</th>
            <th>Unit Asal</th>
            <th>Username</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1 + $page;
        foreach ($users as $dp) : ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td>
                    <a class="bx-flashing-hover" href="javascript:void(0);" onclick="viewUser('<?php echo $dp['id_user']; ?>')">
                        <strong><?php echo $dp['nama_pegawai']; ?></strong>
                    </a>
                </td>

                <td><?= $dp['nama_unit'] ?></td>
                <td><?= $dp['username'] ?></td>
                <td>
                    <span class="btn rounded-pill btn-icon btn-danger bx-flashing-hover"><a class="btn" href="<?php echo base_url('user/delete/' . $dp['id_user']); ?>" onclick="return confirm('Are you sure you want to delete this user?');"><span class="btn rounded-pill btn-icon btn-danger bx-flashing-hover"><i class="bx bx-trash"></i></span></a></span>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?= $links ?>