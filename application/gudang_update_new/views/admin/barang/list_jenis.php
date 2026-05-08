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
                  <?php if ($this->session->userdata('id_akses') != 9) : ?>
                    <a href="javascript:void(0)" onclick="addJenisBarang()" class="btn btn-primary">Tambah Jenis Barang</a>
                  <?php endif; ?>
                </div>
              </div>
            </div>
            <div class="card">
              <h5 class="card-header">Data Jenis Barang</h5>
              <div class="card-body">
                <div class="table-responsive text-nowrap">
                  <table class="table table-hover" id="jenisBarangTable">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>Nama Jenis Barang</th>
                        <th>Created At</th>
                        <th>Created By</th>
                        <th>Aktif?/Non Aktif?</th>
                      </tr>
                    </thead>
                    <tbody></tbody>
                  </table>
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

      <div class="modal fade" id="modalEditBarang" tabindex="-1" aria-labelledby="modalEditBarangLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
          <div class="modal-content">
            <form id="formEditBarang" enctype="multipart/form-data" method="post">
              <div class="modal-header">
                <h5 class="modal-title" id="modalEditBarangLabel">Update Data Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>

              <div class="modal-body">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="kode_barang" class="form-label">Kode Barang Saat Ini</label>
                    <input type="text" class="form-control" id="kode_barang" name="kode_barang" placeholder="Kode Barang" readonly />
                  </div>

                  <div class="col-md-6">
                    <label for="kode_barang_baru" class="form-label">Kode Barang Baru</label>
                    <input type="text" class="form-control" id="kode_barang_baru" name="kode_barang_baru" placeholder="Kode Barang Baru" />
                  </div>

                  <div class="col-md-6">
                    <label for="nama_barang" class="form-label">Nama Barang</label>
                    <input type="text" class="form-control" id="nama_barang" name="nama_barang" placeholder="Nama Barang" />
                  </div>

                  <div class="col-md-6">
                    <label for="satuan" class="form-label">Satuan</label>
                    <input type="text" class="form-control" id="satuan" name="satuan" placeholder="Satuan" />
                  </div>

                  <div class="col-md-6">
                    <label for="active" class="form-label">Active</label>
                    <select class="form-select" id="active" name="active">
                      <option value="Y">Ya</option>
                      <option value="N">No</option>
                    </select>
                  </div>

                  <div class="col-md-6">
                    <label for="kategori_barang" class="form-label">Kategori Barang</label>
                    <select class="form-select" id="kategori_barang" name="kategori_barang">
                      <option value="Persediaan">Persediaan</option>
                      <option value="Inventaris">Inventaris</option>
                    </select>
                  </div>

                  <div class="col-md-6">
                    <label for="jenis_barang" class="form-label">Jenis Barang</label>
                    <select class="form-select" id="jenis_barang" name="jenis_barang">
                      <!-- Opsi akan diisi melalui JavaScript -->
                    </select>
                  </div>
                </div>
              </div>

              <div class="modal-footer">
                <button type="submit" class="btn btn-success" id="btnEditBarang">Simpan</button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <div class="modal fade" id="modalAddJenis" tabindex="-1" aria-labelledby="modalAddJenisLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
          <div class="modal-content">
            <form id="formAddJenis" enctype="multipart/form-data" method="post">
              <div class="modal-header">
                <h5 class="modal-title" id="modalAddJenisLabel">Tambah Jenis Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>

              <div class="modal-body">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="nama_jenis" class="form-label">Nama Jenis</label>
                    <input type="text" class="form-control" id="nama_jenis" name="nama_jenis" placeholder="Nama Jenis" />
                  </div>

                  <div class="col-md-6">
                    <label for="active" class="form-label">Status Aktif?</label>
                    <select class="form-select" id="is_active" name="is_active">
                      <option value="yes">Ya</option>
                      <option value="no">Tidak</option>
                    </select>
                  </div>
                </div>
              </div>

              <div class="modal-footer">
                <button type="submit" class="btn btn-success" id="btnJenisBarang">Simpan</button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
              </div>
            </form>
          </div>
        </div>
      </div>


      <div class="modal fade" id="modalEditJenis" tabindex="-1" aria-labelledby="modalEditJenisLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
          <div class="modal-content">
            <form id="formEditJenis" enctype="multipart/form-data" method="post">
              <div class="modal-header">
                <h5 class="modal-title" id="modalEditJenisLabel">Edit Jenis Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>

              <div class="modal-body">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="nama_jenisEdit" class="form-label">Nama Jenis</label>
                    <input type="hidden" class="form-control" id="idEdit" name="idEdit" />
                    <input type="text" class="form-control" id="nama_jenisEdit" name="nama_jenisEdit" />
                  </div>

                  <div class="col-md-6">
                    <label for="is_activeEdit" class="form-label">Status Aktif?</label>
                    <select class="form-select" id="is_activeEdit" name="is_activeEdit">
                      <option value="yes">Ya</option>
                      <option value="no">Tidak</option>
                    </select>
                  </div>
                </div>
              </div>

              <div class="modal-footer">
                <button type="submit" class="btn btn-success" id="btnEditJenisBarang">Perbaharui Data</button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
              </div>
            </form>
          </div>
        </div>
      </div>


      <div class="modal fade" id="confirmNonAktif" tabindex="-1" aria-labelledby="confirmNonAktifLabel" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
          <div class="modal-content">
            <form id="formDelJenis" enctype="multipart/form-data" method="post">
              <div class="modal-header ">
                <h4 class="modal-title" id="confirmNonAktifLabel"><i class="fa-solid fa-triangle-exclamation"></i> Peringatan</h6>
              </div>
              <div class="modal-body">
                <input type="hidden" id="idNon" name="idNon">
                <input type="hidden" id="num" name="num">
                <h5>Apakah anda yakin ingin<span id="jenis_text"> </span><strong><span style="color:red" id="nama_jenisDel"></span></strong> ini?.
                  </br>
                </h5>
              </div>
              <div class="modal-footer ">
                <button type="button" class="btn btn-secondary " data-bs-dismiss="modal">Tidak</button>
                <button type="submit" class="btn btn-danger " id="btnConfirmHapus">Ya</button>
              </div>
            </form>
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

      <div id="warningToast" class="bs-toast toast toast-placement-ex m-3 bg-warning top-0 end-0 fade hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
        <div class="toast-header">
          <i class="bx bxs-warning"></i>
          <div class="me-auto fw-semibold"><i class="fa-solid fa-triangle-exclamation"></i></div>
          <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body"></div>
      </div>
      <div id="successAlertToast" class="bs-toast toast toast-placement-ex m-3 bg-success top-0 end-0 fade hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
        <div class="toast-header">
          <i class="bx bxs-success"></i>
          <div class="me-auto fw-semibold"><i class="fa-solid fa-thumbs-up"></i></div>
          <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body"></div>
      </div>
      <div id="errorAlertToast" class="bs-toast toast toast-placement-ex m-3 bg-danger top-0 end-0 fade hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
        <div class="toast-header">
          <i class="bx bxs-danger"></i>
          <div class="me-auto fw-semibold"><i class="fa-solid fa-circle-exclamation"></i></div>
          <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body"></div>
      </div>

      <script>
        $(document).ready(function() {
          $(document).ready(function() {
            let t = $('#jenisBarangTable').DataTable({
              processing: true,
              serverSide: true,
              ajax: {
                url: '<?= base_url("barang/getDatatableJenisBarang") ?>',
                type: 'POST'
              },
              columns: [{
                  data: null,
                  orderable: false,
                  searchable: false
                },
                {
                  data: 'view',
                  orderable: false,
                  searchable: false
                },
                {
                  data: 'created_at'
                },
                {
                  data: 'created_by'
                },
                {
                  data: 'status',
                  orderable: false,
                  searchable: false
                }
              ],
              createdRow: function(row, data, dataIndex) {
                let pageInfo = t.page.info();
                $('td:eq(0)', row).html(pageInfo.start + dataIndex + 1);
              }
            });
          });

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

          $('#formAddJenis').on('submit', function(e) {
            e.preventDefault();

            $.ajax({
              url: '<?= base_url("barang/addJenisBarang") ?>',
              type: 'POST',
              data: $(this).serialize(),
              dataType: 'json',
              success: function(response) {
                if (response.status === true) {
                  $('#modalAddJenis').modal('hide');
                  $('#formAddJenis')[0].reset();
                  showSuccessToast('Data berhasil ditambahkan!');
                  $('#jenisBarangTable').DataTable().ajax.reload(null, false);
                } else {
                  showErrorToast('Gagal menambahkan jenis barang: ' + response.message);
                }
              },
              error: function() {
                showErrorToast('Terjadi kesalahan saat memproses data.');
              }
            });
          });


          $('#formEditJenis').on('submit', function(e) {
            e.preventDefault();

            $.ajax({
              url: '<?= base_url("barang/updateJenis") ?>',
              type: 'POST',
              data: $(this).serialize(),
              dataType: 'json',
              success: function(response) {
                if (response.status === true) {
                  $('#modalEditJenis').modal('hide');
                  $('#formEditJenis')[0].reset();
                  showSuccessToast('Data berhasil diperbaharui!');
                  $('#jenisBarangTable').DataTable().ajax.reload(null, false);
                } else {
                  showErrorToast('Gagal memperbaharui jenis barang: ' + response.message);
                }
              },
              error: function() {
                showErrorToast('Terjadi kesalahan saat memproses data.');
              }
            });
          });


          $('#formDelJenis').on('submit', function(e) {
            e.preventDefault();

            $.ajax({
              url: '<?= base_url("barang/nonAktifJenis") ?>',
              type: 'POST',
              data: $(this).serialize(),
              dataType: 'json',
              success: function(response) {
                if (response.status === true) {
                  $('#confirmNonAktif').modal('hide');
                  $('#formDelJenis')[0].reset();
                  showSuccessToast('Data berhasil di non aktifkan!');
                  $('#jenisBarangTable').DataTable().ajax.reload(null, false);
                } else {
                  showErrorToast('Gagal menonaktifkan jenis barang: ' + response.message);
                }
              },
              error: function() {
                showErrorToast('Terjadi kesalahan saat memproses data.');
              }
            });
          });
        });
      </script>
      <script>
        function showWarningToast(message) {
          if (!message) return;
          var warningToast = $('#warningToast');
          warningToast.find('.toast-body').text(message);
          var toast = new bootstrap.Toast(warningToast[0]);
          toast.show();
        }

        function showSuccessToast(message) {
          if (!message) return;
          var warningToast = $('#successAlertToast');
          warningToast.find('.toast-body').text(message);
          var toast = new bootstrap.Toast(warningToast[0]);
          toast.show();
        }

        function showErrorToast(message) {
          if (!message) return;
          var warningToast = $('#errorAlertToast');
          warningToast.find('.toast-body').text(message);
          var toast = new bootstrap.Toast(warningToast[0]);
          toast.show();
        }

        function addJenisBarang() {
          $('#modalAddJenis').modal('show');
          $('#formAddJenis')[0].reset();
        }
        var role_spi = '<?= $this->session->userdata('id_akses'); ?>';

        function viewJenisBarang(id) {
          $.ajax({
            url: '<?= base_url("barang/viewJenisBarang") ?>',
            type: 'POST',
            data: {
              id: id
            },
            dataType: 'json',
            success: function(response) {
              if (role_spi == 9) {
                $('#nama_jenisEdit').prop('readonly', true);
                $('#is_activeEdit').prop('disabled', true);
                $('#btnEditJenisBarang').hide();
                $('#btnEditJenisBarang').prop('disabled', true);
              }

              $('#formEditJenis')[0].reset();
              $('#modalEditJenis').modal('show');

              $('#nama_jenisEdit').val(response.data_jenis.nama_jenis);
              $('#idEdit').val(response.data_jenis.id);
              $('#is_activeEdit').val(response.data_jenis.status);
            }
          });
        }

        function delJenisBarang(id, num) {
          $.ajax({
            url: '<?= base_url("barang/viewJenisBarang") ?>',
            type: 'POST',
            data: {
              id: id,
              num: num
            },
            dataType: 'json',
            success: function(response) {
              $('#formDelJenis')[0].reset();
              $('#confirmNonAktif').modal('show');
              if (num == 1) {
                $('#jenis_text').text(' mengaktifkan ');
              } else {
                $('#jenis_text').text(' menonaktifkan ');
              }
              $('#num').val(num);
              $('#nama_jenisDel').text(response.data_jenis.nama_jenis);
              $('#idNon').val(response.data_jenis.id);
            }
          });
        }
      </script>

      <?php $this->load->view("template/footer.php") ?>