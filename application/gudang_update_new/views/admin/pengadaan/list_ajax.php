<table class="table table-hover">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>No Kontrak</th>
                          <th>No Faktur</th>
                          <th>Tanggal Pengadaan</th>
                          <th>Jumlah Barang</th>
                          <th>Total Barang</th>                          
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                          $no = 1 + $page;
                          foreach($pengadaan as $dp) {
                        ?>
                        <tr>
                          <td><?php echo $no++; ?></td>
                          <td><a href="<?php echo base_url('pengadaan/edit/'.$dp['id_pengadaan'] . '/' .$dp['no_faktur']); ?>"><strong><?php echo $dp['no_kontrak']; ?></strong></a></td>
                          <td><?php echo $dp['no_faktur']; ?></td>
                          <td><?php echo $dp['tgl_pengadaan']; ?></td>
                          <td><?php echo $dp['jumlah_barang'];?></td>   
                          <td><?php echo $dp['total_barang'];?></td>                        
                        </tr>
                        <?php } ?>                      
                      </tbody>
                    </table>
                    <div class="pagination-links">
                      <?php echo $links; ?>
                  </div> 