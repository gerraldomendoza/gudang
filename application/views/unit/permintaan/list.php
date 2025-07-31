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
        <?php
        $hari_ini = date('j'); // Ambil tanggal (1–31)
        $terkunci = $hari_ini >= 21; // Jika tanggal 21 ke atas
        ?>

        <div class="container-xxl flex-grow-1 container-p-y">
          <div class="content-wrapper">
            <div class="row">
              <div class="col-xl">
                <div class="card mb-4">
                  <h5 class="card-header">Panel Permintaan Barang</h5>
                  <div class="card-body">
                    <!-- <div class="demo-inline-spacing">
                      <?php //if ($permintaan_belum_diproses > 0) { 
                      ?>
                        <a id="tambah-permintaan1" href="#" onclick="showWarningToast('Tidak dapat melakukan permintaan! Anda memiliki permintaan yang belum diproses!!');" class="btn btn-secondary">Tambah Permintaan</a>
                      <?php // } else { 
                      ?>
                        <a id="tambah-permintaan" href="<?php echo base_url('permintaan/create'); ?>" class="btn btn-primary">Tambah Permintaan</a>
                      <?php //} 
                      ?>
                    </div> -->

                    <div class="demo-inline-spacing">
                      <?php if ($permintaan_belum_diproses > 0 || $terkunci) { ?>
                        <a id="tambah-permintaan1" href="#" onclick="showWarningToast('<?php echo ($terkunci) ? 'Tidak dapat melakukan permintaan! Anda memiliki permintaan yang belum diproses!!' : 'Tidak dapat melakukan permintaan! Anda memiliki permintaan yang belum diproses!!'; ?>');" class="btn btn-secondary">Tambah Permintaan</a>
                      <?php } else { ?>
                        <a id="tambah-permintaan" href="<?php echo base_url('permintaan/create'); ?>" class="btn btn-primary">Tambah Permintaan</a>
                      <?php } ?>
                    </div>
                  </div>
                </div>
              </div>
              <div class="card">
                <h5 class="card-header"><strong>List Permintaan Barang</strong></h5>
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
                </div>
                </form>
                <div class="table-responsive text-nowrap" id="permintaanTable">

                </div>
              </div>
            </div>
          </div>
        </div>
        <div id="warningToast" class="bs-toast toast toast-placement-ex m-3 bg-info top-0 end-0 fade hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
          <div class="toast-header">
            <i class="bx bxs-warning"></i>
            <div class="me-auto fw-semibold">Alert</div>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
          </div>
          <div class="toast-body"></div>
        </div>

        <script>
          document.addEventListener('DOMContentLoaded', function() {
            const now = new Date();
            const day = now.getDate();
            const btn = document.getElementById('tambah-permintaan1');

            if (day >= 21) {
              // Disable tombol atau ubah tampilannya
              btn.classList.remove('btn-secondary');
              btn.classList.add('btn-dark');
              btn.setAttribute('onclick', "showWarningToast('Tidak dapat melakukan permintaan barang mulai tanggal 21 sampai akhir bulan.')");
              btn.style.pointerEvents = 'auto'; // tetap bisa diklik untuk tampilkan warning
            } else {
              // Diizinkan untuk tambah permintaan, arahkan ke link atau ubah onclick
              btn.href = "link-untuk-tambah-permintaan1"; // ganti dengan URL sesuai kebutuhan
              btn.setAttribute('onclick', "");
              btn.classList.remove('btn-dark');
              btn.classList.add('btn-success');
            }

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
            }
          });
          $(document).ready(function() {
            function loadTable(pageUrl = null) {
              var search = $('#search').val();
              var url = pageUrl ? pageUrl : '<?php echo base_url('permintaan/index_unit'); ?>';
              $.ajax({
                url: url,
                data: {
                  search: search
                },
                success: function(response) {
                  $('#permintaanTable').html(response);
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
          });



          function showWarningToast(message) {
            var warningToast = $('#warningToast');
            warningToast.find('.toast-body').text(message);
            var toast = new bootstrap.Toast(warningToast[0]);
            toast.show();
          }
        </script>

        <?php $this->load->view("template/footer.php") ?>