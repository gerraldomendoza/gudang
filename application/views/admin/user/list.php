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

            <div class="card mb-4">
              <h5 class="card-header">Panel User</h5>
              <div class="card-body">
                <div class="demo-inline-spacing">
                  <a href="<?php echo base_url('user/create') ?>" class="btn btn-primary">Tambah User</a>
                </div>
              </div>
            </div>

            <div class="content-wrapper">
              <div class="col-xxl">
                <div class="card mb-4">
                  <h5 class="card-header">Data User</h5>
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
                  <div class="table-responsive text-nowrap" id="userTable">
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="modal fade" id="modalEditUser" tabindex="-1" aria-labelledby="modalEditUserLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
              <div class="modal-content">
                <form id="formEditUser" enctype="multipart/form-data" method="post">
                  <div class="modal-header">
                    <h5 class="modal-title" id="modalEditUserLabel">Update Data User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>

                  <div class="modal-body">
                    <div class="row g-3">
                      <div class="row g-3">
                        <div class="col-md-6">
                          <label for="id_user" class="form-label">ID User</label>
                          <input type="text" class="form-control" id="id_user" name="id_user" readonly />
                        </div>

                        <div class="col-md-6">
                          <label for="nip" class="form-label">NIP/NIK</label>
                          <input type="text" class="form-control" id="nip" name="nip" />
                        </div>

                        <div class="col-md-6">
                          <label for="nama_pegawai" class="form-label">Nama Pegawai</label>
                          <input type="text" class="form-control" id="nama_pegawai" name="nama_pegawai" />
                        </div>

                        <div class="col-md-6">
                          <label for="jabatan" class="form-label">Jabatan</label>
                          <select class="form-select" id="jabatan" name="jabatan" required>
                            <option value="">Pilih Jabatan</option>
                            <option value="Asisten Manajer">Asisten Manajer</option>
                            <option value="Staff">Staff</option>
                          </select>
                        </div>

                        <div class="col-md-6">
                          <label for="id_unit" class="form-label">Unit Asal</label>
                          <select class="form-select" id="id_unit" name="id_unit"></select>
                          <input type="text" class="form-control" id="unit_asal" name="unit_asal" hidden />
                        </div>

                        <div class="col-md-6">
                          <label for="level" class="form-label">Role Akun</label>
                          <select class="form-select" id="level" name="level" required>
                            <option value="Pilih Role" selected>Pilih Role</option>
                            <option value="Super Admin">Super Admin</option>
                            <option value="Admin">Admin Gudang</option>
                            <option value="PPK">PPK</option>
                            <option value="TPHP">Admin TPHP</option>
                            <option value="Unit">Admin Unit</option>
                          </select>
                        </div>

                        <!-- Bagian Login -->
                        <h6 class="mt-4">Data Login Akun</h6>
                        <hr class="mt-0" />

                        <div class="col-md-6">
                          <label for="username" class="form-label">Username</label>
                          <input type="text" class="form-control" id="username" name="username" />
                          <div class="form-text">Username digunakan saat login!</div>
                        </div>

                        <div class="col-md-6">
                          <label for="password" class="form-label">Password</label>
                          <input type="password" id="password" class="form-control password" placeholder="Password" name="password" />
                          <div class="form-text">Biarkan kosong jika tidak ada perubahan</div>
                        </div>
                      </div>

                      <div class="modal-footer">
                        <button type="submit" class="btn btn-success" id="btnEditUser">Update</button>
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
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
          function loadTable(pageUrl = null) {
            var search = $('#search').val();
            var url = pageUrl ? pageUrl : '<?php echo base_url('user/index'); ?>';
            $.ajax({
              url: url,
              data: {
                search: search
              },
              success: function(response) {
                $('#userTable').html(response);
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

          $('#formEditUser').on('submit', function(e) {
            e.preventDefault();

            $.ajax({
              url: '<?= base_url("user/updateUser") ?>',
              type: 'POST',
              data: $(this).serialize(),
              dataType: 'json',
              success: function(res) {
                if (res.status) {
                  $('#modalEditUser').modal('hide');
                  showSuccessToast('User berhasil diupdate');
                  loadTable();
                } else {
                  showWarningToast(res.message || 'Gagal update user');
                }
              },
              error: function() {
                showWarningToast('Terjadi kesalahan');
              }
            });
          });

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
        });

        function viewUser(id_user) {
          $.ajax({
            url: '<?= base_url("user/viewUser") ?>',
            type: 'POST',
            data: {
              id_user: id_user
            },
            dataType: 'json',
            success: function(response) {
              const data = response.data;
              $('#formEditUser')[0].reset();
              $('#modalEditUser').modal('show');

              $('#id_user').val(data.id_user);
              $('#nip').val(data.nip);
              $('#nama_pegawai').val(data.nama_pegawai);
              $('#jabatan').val(data.jabatan);
              $('#id_unit').append(`<option value="${data.id_unit}" selected>${data.unit_asal}</option>`);
              $('#username').val(data.username);
              $('#unit_asal').val(data.unit_asal);
              $('#level').val(data.level);
              $('#password').val('');

              $('#id_unit').select2({
                placeholder: 'Ketik nama unit',
                dropdownParent: $('#modalEditUser'),
                width: '100%',
                ajax: {
                  url: '<?php echo base_url('user/search_unit'); ?>',
                  dataType: 'json',
                  delay: 250,
                  data: function(params) {
                    return {
                      q: params.term
                    };
                  },
                  processResults: function(data) {
                    return {
                      results: data.results
                    };
                  },
                  cache: true
                },
                minimumInputLength: 2
              }).on('select2:select', function(e) {
                var data = e.params.data;
                $('#unit_asal').val(data.text);
              });
            }
          });
        }
      </script>
      <?php $this->load->view("template/footer.php") ?>