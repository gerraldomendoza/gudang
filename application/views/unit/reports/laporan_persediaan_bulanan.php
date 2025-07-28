<?php $this->load->view("template/head.php") ?>
<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            <?php $this->load->view("unit/template/sidebar.php") ?>
            <!-- / Menu -->
            <div class="layout-page">
                <!-- Navbar -->
                <?php $this->load->view("unit/template/navbar.php") ?>
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">                        
                        <!-- Basic Layout & Basic with Icons -->
                        <div class="row">
                            <!-- Basic Layout -->
                            <div class="col-xxl">
                                <div class="card mb-4">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="mb-0">Cetak Laporan Persediaan Barang Unit</h5>
                                    </div>
                                    <div class="card-body">                                        
                                        <form id="form_laporan" action="<?php echo base_url('unit/laporan/cetak_laporan_persediaan'); ?>" method="post" >
                                            <div class="row mb-3">
                                                <label class="col-sm-2 col-form-label" for="tgl">Tanggal</label>
                                                <div class="col-sm-3">                                                    
                                                <input type="date" class="form-control" id="tgl_awal" name="tgl_awal" />                                                
                                                </div>
                                                <div class="col-sm-3">                                                    
                                                <input type="date" class="form-control" id="tgl_akhir" name="tgl_akhir" />                                                
                                                </div>
                                            </div>                                                                                        
                                            <div class="row justify-content-end">
                                                <div class="col-sm-10">                                                    
                                                    <button type="submit" class="btn btn-primary" value="Submit">Cetak Laporan</button>
                                                </div>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        
          </div>

          <?php if ($this->session->flashdata('error')) : ?>
<div id="errorToast" class="bs-toast toast toast-placement-ex m-2 fade bg-danger top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
    <div class="toast-header">
        <i class='bx bxs-error-alt' > </i>
        <div class="me-auto fw-semibold"> Alert</div>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body"><?= $this->session->flashdata('error'); ?></div>
</div>
<?php endif; ?>
<?php if ($this->session->flashdata('success')) : ?>
<div id="successToast" class="bs-toast toast toast-placement-ex m-2 fade bg-success top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
    <div class="toast-header">
        <i class="bx bx-bell me-2"></i>
        <div class="me-auto fw-semibold">Alert</div>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body"><?= $this->session->flashdata('success'); ?></div>
</div>
<?php endif; ?>  
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var errorToast = document.getElementById('errorToast');
        var successToast = document.getElementById('successToast');
        if (errorToast) {
            var toast = new bootstrap.Toast(errorToast);
            toast.show();
        }
        if (successToast) {
            var toast = new bootstrap.Toast(successToast);
            toast.show();
        }
    });
</script>
  </body>              
                <?php $this->load->view("template/footer.php") ?>
