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
              <h5 class="card-header">Panel Barang</h5>
              <div class="card-body">
                <div class="demo-inline-spacing">
                  <a href="<?php echo base_url('barang/create') ?>" class="btn btn-primary">Tambah Barang</a>
                </div>
              </div>
            </div>

            <div class="card">
              <h5 class="card-header">Data Barang</h5>
              <div class="card-body">
                <form id="searchForm" class="form-inline">
                  <div class="row mb-3">
                    <div class="col-sm-8">
                    </div>
                    <div class="col-sm-4">
                      <div class="input-group input-group-merge">
                        <span class="input-group-text" id="basic-addon-search31"><i class="bx bx-search"></i></span>
                        <input type="text" id="search" name="search" class="form-control" placeholder="Search" value="">
                      </div>
                    </div>
                  </div>
                </form>
                <div class="table-responsive text-nowrap" id="barangTable">
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="modal fade" id="modalTraceBarang" tabindex="-1" aria-labelledby="modalTraceBarangLabel" aria-hidden="true">
          <div class="modal-dialog modal-xl">
            <div class="modal-content">
              <form id="form_edit_retur" enctype="multipart/form-data" method="post">
                <div class="modal-header">
                  <h5 class="modal-title" id="modalTraceBarangLabel">Detail Stok <td for="smallInput" class="form-label">
                  </h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="row mb-3">
                    <div class="table-responsive text-warp">
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th>No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>No Batch</th>
                            <th>Tanggal Masuk</th>
                            <th>No Kontrak</th>
                            <th>Harga Total</th>
                            <th>Stok</th>
                          </tr>
                        </thead>
                        <tbody id="tabelTraceBarang">
                          <!-- Data will be populated here via AJAX -->
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <?php if ($this->session->flashdata('error')) : ?>
        <div id="errorToast" class="bs-toast toast toast-placement-ex m-2 fade bg-danger top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
          <div class="toast-header">
            <i class='bx bxs-error-alt'> </i>
            <div class="me-auto fw-semibold"> Alert</div>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
          </div>
          <div class="toast-body"><?= $this->session->flashdata('error'); ?></div>
        </div>
      <?php endif; ?>
      <?php if ($this->session->flashdata('success')) : ?>
        <div id="successToast" class="bs-toast toast toast-placement-ex m-2 fade bg-success top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
          <div class="toast-header">
            <i class='bx bxs-check-square'></i>
            <div class="me-auto fw-semibold">Alert</div>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
          </div>
          <div class="toast-body"><?= $this->session->flashdata('success'); ?></div>
        </div>
      <?php endif; ?>

      <script src="<?php echo base_url('/assets/vendor/js/bootstrap.bundle.min.js') ?>"></script>
      <script>
        function viewTraceBarang(kode_barang) {
          var url = '<?php echo base_url('barang/viewTraceBarang/'); ?>' + kode_barang;
          $.ajax({
            url: url,
            type: 'GET',
            dataType: "JSON",
            success: function(data) {

              var tableBody = $('#tabelTraceBarang');
              tableBody.empty();

              $.each(data, function(index, item) {
                var subtotal = item.stok_batch * item.harga;
                var formattedSubtotal = subtotal ? subtotal.toLocaleString('id-ID', {
                  style: 'currency',
                  currency: 'IDR'
                }) : '-';

                var row = `<tr>
                        <td>${index + 1}</td>
                        <td> 
                            <strong>${item.kode_barang}</strong>
                        </td>
                        <td>${item.nama_barang}</td>
                        <td>${item.no_batch}</td>
                        <td>                           
                            ${item.tgl_pengadaan}
                        </td>
                        <td>${item.no_kontrak}</td>
                        <td>${formattedSubtotal}</td>
                        <td>${item.stok_batch}</td>
                    </tr>`;
                tableBody.append(row);
              });

              const modalElement = document.getElementById('modalTraceBarang');
              const modal = new bootstrap.Modal(modalElement, {
                backdrop: 'static',
                keyboard: false
              });
              modal.show();
            },
            error: function(xhr) {},
            complete: function() {}
          });
        }
      </script>
      <script>
        $(document).ready(function() {
          function loadTable(pageUrl = null) {
            var search = $('#search').val();
            var url = pageUrl ? pageUrl : '<?php echo base_url('barang/index'); ?>';
            $.ajax({
              url: url,
              data: {
                search: search
              },
              success: function(response) {
                $('#barangTable').html(response);
              },
              error: function(xhr, status, error) {
                console.error(xhr.responseText);
              }
            });
          }

          $(document).on('click', '.pagination a.page-link', function(e) {
            e.preventDefault();
            var pageUrl = $(this).attr('href');
            loadTable(pageUrl);
          });

          $('#search').on('input', function() {
            loadTable();
          });

          $('#search').keypress(function(event) {
            if (event.which == 13) {
              loadTable();
            }
          });

          loadTable();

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