<table class="table table-hover">
                      <thead>
                        <tr>
                            <th for="smallInput" class="form-label">No</th>
                            <th for="smallInput" class="form-label">No Kontrak</th>
                            <th for="smallInput" class="form-label">No Faktur</th>
                            <th for="smallInput" class="form-label">Tanggal Faktur</th>
                            <th for="smallInput" class="form-label">Jumlah Barang Diterima</th>
                            <th for="smallInput" class="form-label">Status</th>                                       
                        </tr>
                      </thead>
                      <tbody>                    
                        <?php
                          $no = 1 + $page;
                          foreach($penerimaan as $dk) {
                        ?>
                        <tr>
                          <td for="smallInput" class="form-label"><?php echo $no++; ?></td>
                          <?php 
                              $st_kontrak = $dk['st_kontrak'];
                              if ($st_kontrak > 1){?>                            
                              <td for="smallInput" class="form-label"><a class="bx-flashing-hover" href="<?php echo base_url('penerimaan/proses/'.$dk['no_faktur']); ?>"><strong><?php echo $dk['no_kontrak']; ?></strong></a></td>
                            <?php } else { ?>
                              <td for="smallInput" class="form-label"><strong><?php echo $dk['no_kontrak']; ?></strong></td>
                            <?php } ?>
                          <td for="smallInput" class="form-label"><?php echo $dk['no_faktur']; ?></td>
                          <td for="smallInput" class="form-label"><?php echo $dk['tgl_faktur']; ?></td>
                          <td for="smallInput" class="form-label"><?php echo $dk['total_jml_brg_terima'];?></td>                        
                          <?php 
                              if ($st_kontrak == 3 || $st_kontrak == 4){?>
                              <td><span class="btn rounded-pill btn-icon btn-success bx-flashing-hover" onclick="showWarningToast('Kontrak barang sudah lengkap !!');"><a data-bs-toggle="tooltip" data-bs-placement="top" onclick="showWarningToast('Kontrak barang sudah lengkap !!');" title="Kontrak barang sudah lengkap!!">
                              <i class='bx bxs-check-circle bx-flashing-hover'></i></a></span></td> 
                            <?php } if ($st_kontrak == 2 || $st_kontrak == 5 ) { ?>                            
                              <td><span class="btn rounded-pill btn-icon btn-warning bx-flashing-hover" onclick="showWarningToast('Kontrak barang belum lengkap !!');"><a data-bs-toggle="tooltip" data-bs-placement="top" onclick="showWarningToast('Kontrak barang belum lengkap !!');" title="Kontrak barang belum lengkap!!">
                              <i class='bx bxs-down-arrow-circle bx-fade-down'></i></a></span></td>                              
                            <?php } if ($st_kontrak == 1 ) { ?>                            
                              <td><span class="btn rounded-pill btn-icon btn-primary bx-flashing-hover" onclick="showWarningToast('Menunggu barang diterima !!');"><a data-bs-toggle="tooltip" data-bs-placement="top" onclick="showWarningToast('Menunggu barang diterima !!');" title="Menunggu barang diterima!!">
                              <i class='bx bx-time bx-tada-hover'></i></a></span></td>  
                            <?php } ?>        
                            <?php if ($st_kontrak == 6 ) { ?>                            
                              <td><span class="btn rounded-pill btn-icon btn-secondary bx-flashing-hover" onclick="showWarningToast('Barang sudah proses retur !!');"><a data-bs-toggle="tooltip" data-bs-placement="top" onclick="showWarningToast('Barang sudah proses retur !!');" title="Barang sudah proses retur !!">
                              <i class='bx bx-refresh'></i></a></span></td>  
                            <?php } ?>                                         
                        </tr>
                        <?php } ?>                                            
                      </tbody>
                    </table>
                    <div class="pagination-links">
                      <?php echo $links; ?>
                  </div> 