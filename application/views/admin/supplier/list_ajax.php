<table class="table table-hover">
    <thead>
        <tr>
            <th>No</th>
            <th>ID Supplier</th>
            <th>Nama Supplier</th>
            <th>Alamat</th>
            <th>Telepon</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $role_spi = $this->session->userdata('id_akses');
        $view = '';
        $delete = '';
        $no = 1 + $page;
        foreach ($supplier as $sp) {
            if ($role_spi != 9) {
                $view = '<a href="' . base_url('supplier/edit/' . $sp['id_supplier']) . '" ><strong>' . $sp['id_supplier'] . '</strong></a>';
                $delete = '<a class="btn" href="' . base_url('supplier/delete/' . $sp['id_supplier']) . '" onclick="return confirm(\'Are you sure you want to delete this item?\');"><span class="btn rounded-pill btn-icon btn-danger bx-flashing-hover"><i class="bx bx-trash"></i></span></a>';
            } else {
                $view = '<strong>' . $sp['id_supplier'] . '</strong>';
                $delete = '';
            }
        ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $view; ?></td>
                <td><?php echo $sp['nama_supplier']; ?></td>
                <td><?php echo $sp['alamat']; ?></td>
                <td><?php echo $sp['telp']; ?></td>
                <td><?php echo $delete; ?>

                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>
<?php echo $links; ?>