<?php $this->load->view("template/head.php") ?>

  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->
        <?php $this->load->view("template/sidebar.php") ?>        
        <!-- / Menu -->
        <div class="layout-page">
          <!-- Navbar -->        
          <?php $this->load->view("template/navbar.php") ?> 

          <div class="container-xxl flex-grow-1 container-p-y">  
            <div class="content-wrapper">
              <div class="card mb-4">
                <h5 class="card-header">Panel Pengadaan Barang</h5>
                <div class="card-body">
                  <?php if ($this->session->flashdata('success')) : ?>
                    <div class="alert alert-success" role="alert"><?= $this->session->flashdata('success'); ?></div>
                  <?php endif; ?>
                  <div class="demo-inline-spacing">
                    <a href="<?php echo base_url('pengadaan/create')?>" class="btn btn-primary">Tambah Pengadaan</a>
                  </div>
                </div>
              </div>
          
              <div class="card">
                <h5 class="card-header">List Pengadaan Barang</h5>
                <div class="card-body">
                  <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>ID Pengadaan</th>
                          <th>No Batch  </th>
                          <th>Tanggal Pengadaan</th>
                          <th>Nama Barang</th>
                          <th>Jumlah</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                          $no = 1;
                          foreach($pengadaan as $dp) {
                        ?>
                        <tr>
                          <td><?php echo $no++; ?></td>
                          <td><strong><?php echo $dp['id_pengadaan']; ?></strong></td>
                          <td><?php echo $dp['no_batch']; ?></td>
                          <td><?php echo $dp['tgl_pengadaan']; ?></td>
                          <td><?php echo $dp['nama_barang'];?></td>   
                          <td><?php echo $dp['stok_batch'];?></td>                        
                          <td>
                            <div class="dropdown">
                              <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded"></i>
                              </button>
                              <div class="dropdown-menu">
                                <a class="dropdown-item" href="<?php echo base_url('pengadaan/edit/'.$dp['id_pengadaan']); ?>">
                                  <i class="bx bx-edit-alt me-1"></i> Edit
                                </a>
                                <a class="dropdown-item" href="<?php echo base_url('pengadaan/delete/'.$dp['id_pengadaan']); ?>" onclick="return confirm('Are you sure you want to delete this item?');">
                                  <i class="bx bx-trash me-1"></i> Delete
                                </a>
                              </div>
                            </div>
                          </td>
                        </tr>
                        <?php } ?>                      
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php $this->load->view("template/footer.php") ?> 
