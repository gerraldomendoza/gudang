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
                    <div class="content-wrapper">
                        <div class="container-xxl flex-grow-1 container-p-y">                            

                            <!-- Basic Layout & Basic with Icons -->
                            <div class="row">
                                <!-- Basic Layout -->
                                <div class="col-xxl">
                                    <div class="card mb-4">
                                        <div class="card-header d-flex align-items-center justify-content-between">
                                            <h5 class="mb-0">Cetak Laporan Opname Barang</h5>                                            
                                        </div>
                                        <div class="card-body">
                                            <form id="form_opname_proses" action="<?php echo base_url('opname/cetak_opname');?>" method="post">
                                                <div class="row mb-3">                                                                                        
                                                    <label class="col-sm-2 col-form-label" for="bulan_opname">Bulan</label>
                                                    <div class="col-sm-3">
                                                        <select class="form-control" id="bulan_opname" name="bulan_opname">
                                                        <option value="">Pilih Bulan</option>
                                                        <option value="01">Januari</option>
                                                        <option value="02">Februari</option>
                                                        <option value="03">Maret</option>
                                                        <option value="04">April</option>
                                                        <option value="05">Mei</option>
                                                        <option value="06">Juni</option>
                                                        <option value="07">Juli</option>
                                                        <option value="08">Agustus</option>
                                                        <option value="09">September</option>
                                                        <option value="10">Oktober</option>
                                                        <option value="11">November</option>
                                                        <option value="12">Desember</option>
                                                        </select>                                                
                                                    </div><div class="col-sm-1">
                                                    <label class="form-label" for="tahun_opname">Tahun</label>
                                                    </div><div class="col-sm-3">
                                                        <select class="form-control" id="tahun_opname" name="tahun_opname">
                                                        <option value="">Pilih Tahun</option>
                                                        <?php
                                                            for ($year = 2019; $year <= $currentYear; $year++) {
                                                                echo "<option value='$year'>$year</option>";
                                                            }
                                                        ?>                                                        
                                                        </select>
                                                    </div>
                                                </div>                                                              
                                                <div class="col-sm-100">
                                                        <button type="submit" class="btn btn-success" value="Submit">Cetak Opname</button>                                                         
                                                    </div>                                                                                                                                                                               
                                                        </div>                                           
                                                    </div>                                                
                                                </div>                                                                                    
                                            </form>
                                        </div>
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
        <i class='bx bxs-check-square' ></i>        
        <div class="me-auto fw-semibold">Alert</div>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
    <div class="toast-body"><?= $this->session->flashdata('success'); ?></div>
</div>
<?php endif; ?>
    </body>  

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
                    <?php $this->load->view("template/footer.php") ?>
