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
                                            $no = 1 + $page;
                                            foreach ($supplier as $sp) {
                                            ?>
                                            <tr>
                                                <td><?php echo $no++; ?></td>
                                                <td><a class="bx-flashing-hover" href="<?php echo base_url('supplier/edit/'.$sp['id_supplier']); ?>"><strong><?php echo $sp['id_supplier']; ?></strong></a></td>
                                                <td><?php echo $sp['nama_supplier']; ?></td>
                                                <td><?php echo $sp['alamat']; ?></td>
                                                <td><?php echo $sp['telp']; ?></td>
                                                <td><a class="btn" href="<?php echo base_url('supplier/delete/' . $sp['id_supplier']); ?>" onclick="return confirm('Are you sure you want to delete this item?');"><span class="btn rounded-pill btn-icon btn-danger bx-flashing-hover"><i class="bx bx-trash"></i></span></a></span></td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                        <?php echo $links; ?>