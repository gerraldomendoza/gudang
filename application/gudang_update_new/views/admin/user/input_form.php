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
            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="<?php echo base_url('user') ?>">List User</a> ></span> Input Data</h4>

            <!-- Basic Layout & Basic with Icons -->
            <div class="row">
              <!-- Basic Layout -->
              <div class="col-xxl">
                <div class="card mb-4">
                  <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Tambah Akun Pegawai</h5>
                  </div>
                  <div class="card-body">
                    <form action="<?php echo base_url('user/store'); ?>" method="post">
                      <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="nip">NIP</label>
                        <div class="col-sm-10">
                          <input hidden type="text" class="form-control" id="id_user" name="id_user" value="<?php echo isset($id_user) ? $id_user : ''; ?>" />
                          <div class="input-group input-group-merge">
                            <input type="text" class="form-control" id="nip" name="nip" placeholder="NIP" />
                          </div>
                          <div class="form-text">Biarkan kosong jika Non ASN</div>
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="nama_pegawai">Nama Pegawai</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="nama_pegawai" name="nama_pegawai" placeholder="Nama Pegawai" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="jabatan">Jabatan</label>
                        <div class="col-sm-10">
                          <select class="form-select" id="jabatan" name="jabatan" required>
                          </select>
                          <input type="text" id="jabatan_text" class="form-control" name="jabatan_text" hidden />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="unit_asal">Unit</label>
                        <div class="col-sm-10">
                          <select class="form-select" id="unit_asal" name="unit_asal" required>
                          </select>
                          <input type="text" id="unit_asal_text" class="form-control" name="unit_asal_text" hidden />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="username">Username</label>
                        <div class="col-sm-10">
                          <div class="input-group input-group-merge">
                            <input type="text" id="username" class="form-control" placeholder="Username" name="username" />
                          </div>
                          <div class="form-text">Anda bisa gunakan huruf dan angka</div>
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="Password">Password</label>
                        <div class="col-sm-10">
                          <input type="password" id="password" class="form-control password" placeholder="Password" name="password" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="level">Role Akun</label>
                        <div class="col-sm-10">
                          <select class="form-select" id="level" name="level" required>
                            <option value="Pilih Role">Pilih Role</option>
                            <option value="Super Admin">Super Admin</option>
                            <option value="Admin">Admin Gudang</option>
                            <option value="PPK">PPK</option>
                            <option value="TPHP">Admin TPHP</option>
                            <option value="Unit">Admin Unit</option>
                          </select>
                        </div>
                      </div>
                      <div class="row justify-content-end">
                        <div class="col-sm-10">
                          <button type="submit" class="btn rounded-pill btn-success" value="Submit">Simpan</button>
                          <a href="<?php echo base_url('user'); ?>" class="btn rounded-pill btn-secondary">Kembali</a>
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
        <script>
          $(document).ready(function() {
            $('#unit_asal').on('change', function() {
              var selectedText = $('#unit_asal option:selected').text();
              $('#unit_asal_text').val(selectedText);
            });

            $('#jabatan').on('change', function() {
              var selectedText = $('#jabatan option:selected').text();
              $('#jabatan_text').val(selectedText);
            });

            $('#unit_asal').select2({
              placeholder: 'Ketik nama unit',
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
            });

            $('#unit_asal').on('select2:open', function() {
              setTimeout(function() {
                document.querySelector('.select2-container--open .select2-search__field').focus();
              }, 0);
            });

            $('#unit_asal').on('click', function() {
              $(this).select2('open');
            });

            $('#jabatan').select2({
              placeholder: 'Ketik nama jabatan',
              ajax: {
                url: '<?php echo base_url('user/search_jabatan'); ?>',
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
            });

            $('#jabatan').on('select2:open', function() {
              setTimeout(function() {
                document.querySelector('.select2-container--open .select2-search__field').focus();
              }, 0);
            });

            $('#jabatan').on('click', function() {
              $(this).select2('open');
            });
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