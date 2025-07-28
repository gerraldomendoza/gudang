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
<!-- jQuery -->
<script src="<?php echo base_url('/assets/vendor/libs/jquery/jquery-3.6.0.min.js') ?>"></script>

<!-- Popper (jika pakai Bootstrap 4) -->
<script src="<?php echo base_url('/assets/vendor/libs/popper/popper.js') ?>"></script>

<!-- Bootstrap Bundle -->
<script src="<?php echo base_url('/assets/vendor/js/bootstrap.bundle.min.js') ?>"></script>

<!-- Plugins -->
<script src="<?php echo base_url('/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') ?>"></script>
<script src="<?php echo base_url('/assets/vendor/js/menu.js') ?>"></script>
<script src="<?php echo base_url('/assets/vendor/libs/apex-charts/apexcharts.js') ?>"></script>

<!-- DataTables Core -->
<script src="<?php echo base_url('/assets/vendor/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?php echo base_url('/assets/vendor/js/dataTables.bootstrap5.min.js') ?>"></script>
<script src="<?php echo base_url('/assets/vendor/js/dataTables.responsive.min.js') ?>"></script> <!-- ✅ Tambahan penting -->

<!-- DataTables CSS (jika belum di head) -->
<link rel="stylesheet" type="text/css" href="<?php echo base_url('/assets/vendor/css/jquery.dataTables.min.css') ?>">
<link rel="stylesheet" href="<?php echo base_url('/assets/vendor/css/responsive.dataTables.min.css') ?>"> <!-- ✅ Tambahan CSS Responsive -->

<!-- Select2 dan lainnya -->
<script src="<?php echo base_url('/assets/js/select2.min.js') ?>"></script>
<script src="<?php echo base_url('/assets/js/main.js') ?>"></script>
<script src="<?php echo base_url('/assets/js/dashboards-analytics.js') ?>"></script>


</body>

</html>