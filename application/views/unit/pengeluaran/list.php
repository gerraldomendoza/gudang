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

        <?php if ($this->session->flashdata('success')) : ?>
          <div id="successToast" class="bs-toast toast toast-placement-ex m-2 fade bg-success top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
            <div class="toast-header">
              <i class="bx bxs-check-square"></i>
              <div class="me-auto fw-semibold">Alert</div>
              <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body"><?= $this->session->flashdata('success'); ?></div>
          </div>
        <?php endif; ?>
        <div class="container-xxl flex-grow-1 container-p-y">
          <div class="content-wrapper">
            <div class="card mb-4">
              <h5 class="card-header">Panel Pengeluaran Barang Unit</h5>
              <div class="card-body">
                <div class="demo-inline-spacing">
                  <a id="tambah-permintaan" href="<?php echo base_url('unit/pengeluaran/create'); ?>" class="btn btn-primary">Pengeluaran Barang</a>
                  <a href="<?php echo base_url('unit/pengeluaran/kartu_stok') ?>" class="btn btn-primary">Kartu Stock</a>
                </div>
              </div>
            </div>

            <div class="card">
              <h5 class="card-header">Stok Barang Unit</h5>
              <div class="card-body">
                <div class="table-responsive text-nowrap">
                  <table id="stok_unitTable" class="table table-hover">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Stok Unit</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>

        <script>
          $(document).ready(function() {
            let t = $('#stok_unitTable').DataTable({
              processing: true,
              serverSide: true,
              ajax: {
                url: '<?= base_url("stokunit/getDataPermintaanStokUnit") ?>',
                type: 'POST'
              },
              columns: [{
                  data: null,
                  orderable: false,
                  searchable: false
                },
                {
                  data: 'kode_barang'
                },
                {
                  data: 'nama_barang'
                },
                {
                  data: 'stok_unit'
                }
              ],
              createdRow: function(row, data, dataIndex) {
                let pageInfo = t.page.info();
                $('td:eq(0)', row).html(pageInfo.start + dataIndex + 1);
              }
            });
          });
          var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
          var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
          });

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