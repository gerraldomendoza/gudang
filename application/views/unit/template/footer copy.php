<footer class="content-footer footer bg-footer-theme">
              <!-- <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                <div class="mb-2 mb-md-0">
                  ©
                  <script>
                    document.write(new Date().getFullYear());
                  </script>
                  , develop by
                  SIMRS Dr. M. Djamil
                </div>                
              </div> -->
              <div class="container-fluid d-flex flex-md-row flex-column justify-content-between align-items-md-center gap-1 container-p-x py-3">
                    <div>   
                    ©
                    <script>
                    document.write(new Date().getFullYear());
                  </script>
                  , develop by
                  SIMRS Dr. M. Djamil                                   
                    </div>
                    <div>
                      <div class="form-check form-control-sm footer-link me-3">
                        <input class="form-check-input" type="checkbox" value="" id="customCheck2" checked="">
                        <label class="form-check-label" for="customCheck2"> Show </label>
                      </div>                      
                      <a href="<?php echo base_url('auth/logout'); ?>" class="btn btn-sm btn-outline-danger"><i class="bx bx-log-out-circle"></i> Logout</a>
                    </div>
                  </div>
</footer>
            <!-- / Footer -->

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->    

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <!-- jQuery HARUS sebelum bootstrap.js -->
<script src="<?php echo base_url('/assets/vendor/libs/jquery/jquery-3.6.0.min.js')?>"></script> 

<!-- Popper (jika pakai Bootstrap 4) -->
<script src="<?php echo base_url('/assets/vendor/libs/popper/popper.js')?>"></script>

<!-- Bootstrap (pastikan ini bootstrap.bundle.min.js agar include Popper) -->
<script src="<?php echo base_url('/assets/vendor/js/bootstrap.bundle.min.js')?>"></script>

<!-- Lain-lain -->
<script src="<?php echo base_url('/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')?>"></script>
<script src="<?php echo base_url('/assets/vendor/js/menu.js')?>"></script>
<script src="<?php echo base_url('/assets/vendor/libs/apex-charts/apexcharts.js')?>"></script>
<script src="<?php echo base_url('/assets/vendor/js/jquery.dataTables.min.js')?>"></script>
<script src="<?php echo base_url('/assets/vendor/js/dataTables.bootstrap5.min.js')?>"></script>
<link rel="stylesheet" type="text/css" href="<?php echo base_url('/assets/vendor/css/jquery.dataTables.min.css')?>">

<!-- Select2 dan Main -->
<script src="<?php echo base_url('/assets/js/select2.min.js')?>"></script>
<script src="<?php echo base_url('/assets/js/main.js')?>"></script>
<script src="<?php echo base_url('/assets/js/dashboards-analytics.js')?>"></script>


    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    
    <?php if ($this->session->userdata('level') == 'Admin' || $this->session->userdata('level') == 'Super Admin') :?>

<script>
    $(document).ready(function() {
        updateBadgeCount(); 
        updateBadgeCount_pengeluaran();
    });

function updateBadgeCount() {
    $.ajax({
        url: "<?php echo base_url('penerimaan/getBadgeCountPenerimaan'); ?>",
        method: "GET",
        dataType: "json",
        success: function(data) {
            $('#badge-count').text(data.count);
        }
    });
}

function updateBadgeCount_pengeluaran() {
    $.ajax({
        url: "<?php echo base_url('pengeluaran/getBadgeCountPengeluaran'); ?>",
        method: "GET",
        dataType: "json",
        success: function(data) {
            $('#badge-count_pengeluaran').text(data.count);
        }
    });
}

setInterval(updateBadgeCount, 300000);
setInterval(updateBadgeCount_pengeluaran, 300000);


    </script>
    <?php endif; ?>
  </body>
</html>