<?php $this->load->view("template/head.php") ?>

  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->
        <?php $this->load->view("template/sidebar.php") ?>        
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->        
          <?php $this->load->view("template/navbar.php") ?>        

          <!-- / Navbar -->

          <!-- Content wrapper -->
          
          <div class="content-wrapper">
          <div class="container-xxl flex-grow-1 container-p-y">
          <div class="row">                
                <!-- <div class="col-lg-4 col-md-4 order-1">
                  <div class="row">
                    <div class="col-lg-6 col-md-12 col-6 mb-4">
                      <div class="card">
                        <div class="card-body">
                          <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                            <img src="<?php echo base_url('/assets/img/icons/unicons/arrow-to-bottom.svg')?>" alt="Credit Card" class="rounded" />
                            </div>                            
                          </div>
                          <span class="d-block mb-1">Pengadaan</span>
                          <h3 class="card-title text-nowrap mb-2"><?php echo $pengadaan_barang->total_pengadaan ?></h3>
                          <small class="text-info fw-semibold"><i class='bx bx-archive-in'></i> 2024</small>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-6 mb-4">
                      <div class="card">
                        <div class="card-body">
                          <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                            <img src="<?php echo base_url('/assets/img/icons/unicons/arrow-to-right.svg')?>" alt="Credit Card" class="rounded" />
                            </div>
                            
                          </div>
                          <span class="d-block mb-1">Pengeluaran</span>
                          <h3 class="card-title text-nowrap mb-2"><?php echo $pengeluaran_barang->total_pengeluaran?></h3>
                          <small <?php if ($pengeluaran_barang->total_pengeluaran > $pengadaan_barang->total_pengadaan) { ?>
                                  class="text-danger  fw-semibold"
                          <?php }else { ?>
                                  class="text-success  fw-semibold"
                          <?php } ?>><i class='bx bx-archive-out'></i> 2024</small>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-6 mb-4">
                      <div class="card">
                        <div class="card-body">
                          <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                            <img src="<?php echo base_url('/assets/img/icons/unicons/money-bill.svg')?>" alt="Credit Card" class="rounded" />
                            </div>
                            
                          </div>
                          <span class="fw-semibold d-block mb-1">Nilai Aset</span>
                          <h3 class="card-title mb-2">Rp. <?php echo number_format($total_aset->total_aset, 0, ',', '.'); ?></h3>
                          <small class="text-warning fw-semibold"><i class='bx bxs-dollar-circle'></i> 2024</small>
                        </div>
                      </div>
                    </div>
                  </div>
                </div> -->
                <!-- Total Revenue -->                
                <!--/ Total Revenue -->
                <div class="col-lg-8 col-md-5 order-1">

                                    
                    <div class="card h-100">
                      <div class="card-header d-flex align-items-center justify-content-between pb-0">
                        <div class="card-title mb-0">
                          <h5 class="m-0 me-2">Stok barang hampir habis</h5>
                          <small class="text-muted"></small>
                        </div>
                      </div>
                      <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">                                        
                        </div><?php                          
                            foreach($stok_barang as $data_barang) {
                          ?>
                        <ul class="p-0 m-0">
                          <li class="d-flex mb-4 pb-1">
                            <div class="avatar flex-shrink-0 me-3">
                              <span class="avatar-initial rounded bg-label-primary"><i class='bx bx-archive'></i></span>
                            </div>                        
                            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                              <div class="me-2">
                                <h6 class="mb-0"><?php echo $data_barang['nama_barang']; ?></h6>
                                <small class="text-muted"><?php echo $data_barang['kode_barang']; ?></small>
                              </div>
                              <div class="user-progress">
                                <small class="fw-semibold"><?php echo $data_barang['stok_global']; ?></small>
                              </div>
                            </div>
                          </li>                                                                      
                        </ul>
                        <?php }?>
                      </div>
                    </div>
                          </div>
                          </div>
                          </div>
                    <?php if ($this->session->flashdata('success')) : ?>
                    <div id="successToast" class="bs-toast toast toast-placement-ex m-2 fade bg-info top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="1000">
                        <div class="toast-header">
                            <i class="bx bxs-check-square"></i>
                            <div class="me-auto fw-semibold">Welcome</div>
                            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                        <div class="toast-body"><?= $this->session->flashdata('success'); ?></div>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('info')) : ?>
                    <div id="warningToast" class="bs-toast toast toast-placement-ex m-2 fade bg-warning top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="1000">
                        <div class="toast-header">
                            <i class="bx bxs-check-square"></i>
                            <div class="me-auto fw-semibold">Alert</div>
                            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                        <div class="toast-body"><?= $this->session->flashdata('info'); ?></div>
                    </div>
                <?php endif; ?>
                
            <!-- Footer -->
<script>
  document.addEventListener("DOMContentLoaded", function() {
        var errorToast = document.getElementById('errorToast');
        var successToast = document.getElementById('successToast');
        var warningToast = document.getElementById('warningToast');
        if (errorToast) {
            var toast = new bootstrap.Toast(errorToast);
            toast.show();
        }
        if (successToast) {
            var toast = new bootstrap.Toast(successToast);
            toast.show();
        }
        if (warningToast) {
            var toast = new bootstrap.Toast(warningToast);
            toast.show();
        }
    });
</script>
          <?php $this->load->view("template/footer.php") ?>        
            
