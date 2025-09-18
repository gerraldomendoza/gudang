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
<script src="<?php echo base_url('/assets/vendor/libs/popper/popper.js') ?>"></script>
<script src="<?php echo base_url('/assets/vendor/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?php echo base_url('/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') ?>"></script>
<script src="<?php echo base_url('/assets/vendor/js/menu.js') ?>"></script>
<script src="<?php echo base_url('/assets/vendor/libs/apex-charts/apexcharts.js') ?>"></script>

<script src="<?php echo base_url('/assets/js/select2.min.js') ?>"></script>
<script src="<?php echo base_url('/assets/js/main.js') ?>"></script>

<!-- Place this tag in your head or just before your close body tag. -->
<script async defer src="https://buttons.github.io/buttons.js"></script>

<?php if ($this->session->userdata('level') == 'Admin' || $this->session->userdata('level') == 'Super Admin') : ?>

  <script>
    $(document).ready(function() {
      updateBadgeCount();
      updateBadgeCount_pengeluaran();
      updateBadgeCountRetur();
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

    function updateBadgeCountRetur() {
      $.ajax({
        url: "<?php echo base_url('retur/getBadgeCountRetur'); ?>",
        method: "GET",
        dataType: "json",
        success: function(data) {
          $('#retur_count').text(data.retur_count);
        }
      });
    }

    setInterval(updateBadgeCount, 300000);
    setInterval(updateBadgeCount_pengeluaran, 300000);
    setInterval(updateBadgeCountRetur, 300000);
  </script>
<?php endif; ?>
</body>

<div id="appSpinner" class="position-fixed start-0 top-0 w-100 h-100 d-none align-items-center justify-content-center">
  <div class="text-center">
    <i class="fa-regular fa-hourglass-half fa-beat fa-2x text-primary" aria-hidden="true"></i>
    <div class="mt-2 fw-semibold small text-body">Memuat...</div>
  </div>
</div>

</html>