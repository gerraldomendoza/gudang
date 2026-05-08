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
                    <h5 class="mb-0">Edit Akun Pegawai</h5>
                    <small class="text-muted float-end">
                      <?php if ($this->session->flashdata('error')) : ?>
                        <div class="alert alert-danger" role="alert"><?= $this->session->flashdata('error'); ?></div>
                      <?php endif; ?>
                    </small>
                  </div>
                  <div class="card-body">
                    <form action="<?php echo base_url('user/update/' . $user['id_user']); ?>" method="post">
                      <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="nip">NIP</label>
                        <div class="col-sm-10">
                          <div class="input-group input-group-merge">
                            <input type="text" class="form-control" id="nip" name="nip" value="<?php echo $user['nip']; ?>" placeholder="NIP" />
                          </div>
                          <div class="form-text">Biarkan kosong jika Non ASN</div>
                        </div>

                      </div>
                      <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="nama_pegawai">Nama Pegawai</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="nama_pegawai" name="nama_pegawai" placeholder="Nama Pegawai" value="<?php echo $user['nama_pegawai']; ?>" />
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="jabatan">Jabatan</label>
                        <div class="col-sm-10">
                          <select class="form-select" id="jabatan" name="jabatan" required>
                            <option value="">Pilih Jabatan</option>
                            <option value="Asisten Manajer" <?php echo ($user['jabatan'] == 'Asisten Manajer') ? 'selected' : ''; ?>>Asisten Manajer</option>
                            <option value="Staff" <?php echo ($user['jabatan'] == 'Staff') ? 'selected' : ''; ?>>Staff</option>
                          </select>
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="unit_asal">Unit Asal</label>
                        <div class="col-sm-10">
                          <select class="form-select" id="id_unit" name="id_unit"></select>
                        </div>
                      </div>
                      <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="username">Username</label>
                        <div class="col-sm-10">
                          <div class="input-group input-group-merge">
                            <input type="text" id="username" class="form-control" placeholder="Username" name="username" value="<?php echo $user['username']; ?>" />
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
                            <option value="Pilih Role" selected>Pilih Role</option>
                            <option value="Super Admin" <?php echo ($user['level'] == 'Super Admin') ? 'selected' : ''; ?>>Super Administrator</option>
                            <option value="Admin" <?php echo ($user['level'] == 'Admin') ? 'selected' : ''; ?>>Administrator Gudang</option>
                            <option value="TMHP" <?php echo ($user['level'] == 'TPHP') ? 'selected' : ''; ?>>Administrator TPHP</option>
                            <option value="Unit" <?php echo ($user['level'] == 'Unit') ? 'selected' : ''; ?>>Administrator Unit</option>
                          </select>
                        </div>
                      </div>
                      <div class="row justify-content-end">
                        <div class="col-sm-10">
                          <button type="submit" class="btn rounded-pill btn-primary" value="Submit">Save</button>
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
        <script>
          $(document).ready(function() {
            $('.js-example-responsive').select2({
              focusOnOpen: true
            });

            $('#id_unit').select2({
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

            $('#id_unit').on('select2:open', function() {
              setTimeout(function() {
                document.querySelector('.select2-container--open .select2-search__field').focus();
              }, 0);
            });

            $('#id_unit').on('click', function() {
              $(this).select2('open');
            });
          });
        </script>
        <?php $this->load->view("template/footer.php") ?>