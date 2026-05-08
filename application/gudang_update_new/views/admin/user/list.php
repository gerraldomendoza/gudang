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
                  <button href="#" onclick="modalAddUser()" class="btn btn-primary">Tambah User</button>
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
                          <h6 class="mt-2">Data User</h6>
                          <hr class="mt-0" />
                          <input type="text" class="form-control" id="id_user" name="id_user" hidden />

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
                            </select>
                            <input type="text" class="form-control" id="jabatan_text" name="jabatan_text" hidden />
                          </div>

                          <div class="col-md-6">
                            <label for="id_unit" class="form-label">Unit Asal</label>
                            <select class="form-select" id="id_unit" name="id_unit"></select>
                            <input type="text" class="form-control" id="unit_asal" name="unit_asal" hidden />
                          </div>

                          <div class="col-md-12">
                            <label for="instalasiView" class="form-label">Instalasi</label>
                            <select class="form-select" id="instalasiView" name="instalasiView">
                            </select>
                          </div>


                          <h6 class="mt-5">Data Login Akun</h6>
                          <hr class="mt-0" />
                          <div class="col-md-3">
                          </div>
                          <div class="col-md-6">
                            <label for="id_akses" class="form-label">Role Akun</label>
                            <select class="form-select" id="id_akses" name="id_akses" required>
                            </select>
                            <input type="text" class="form-control" id="level" name="level" hidden />
                          </div>
                          <div class="col-md-3">
                          </div>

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
                          <button type="submit" class="btn btn-success" id="btnEditUser">Simpan</button>
                          <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                        </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="modal fade" id="modalAddUser" tabindex="-1" aria-labelledby="modalAddUserLabel" aria-hidden="true">
          <div class="modal-dialog modal-xl">
            <div class="modal-content">
              <form id="formAddUser" enctype="multipart/form-data" method="post">
                <div class="modal-header">
                  <h5 class="modal-title" id="modalAddUserLabel">Buat Akun</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                  <div class="row g-3">
                    <div class="row g-3">
                      <h6 class="mt-2">Data User</h6>
                      <hr class="mt-0" />
                      <div class="col-md-6">
                        <label for="nipAdd" class="form-label">NIP/NIK</label>
                        <input type="text" class="form-control" id="nipAdd" name="nipAdd" />
                      </div>

                      <div class="col-md-6">
                        <label for="nama_pegawaiAdd" class="form-label">Nama Pegawai</label>
                        <input type="text" class="form-control" id="nama_pegawaiAdd" name="nama_pegawaiAdd" required />
                      </div>

                      <div class="col-md-6">
                        <label for="jabatanAdd" class="form-label">Jabatan</label>
                        <select class="form-select" id="jabatanAdd" name="jabatanAdd" required>
                        </select>
                        <input type="text" class="form-control" id="jabatan_textAdd" name="jabatan_textAdd" hidden />
                      </div>

                      <div class="col-md-6">
                        <label for="id_unitAdd" class="form-label">Unit Asal</label>
                        <select class="form-select" id="id_unitAdd" name="id_unitAdd"></select>
                        <input type="text" class="form-control" id="unit_asalAdd" name="unit_asalAdd" hidden />
                      </div>

                      <h6 class="mt-5">Data Login Akun</h6>
                      <hr class="mt-0" />
                      <div class="col-md-3">
                      </div>
                      <div class="col-md-6">
                        <label for="id_aksesAdd" class="form-label">Role Akun</label>
                        <select class="form-select" id="id_aksesAdd" name="id_aksesAdd" required>
                        </select>
                        <input type="text" class="form-control" id="levelAdd" name="levelAdd" hidden />
                      </div>
                      <div class="col-md-3">
                      </div>
                      <div class="col-md-6">
                        <label for="usernameAdd" class="form-label">Username</label>
                        <input type="text" class="form-control" id="usernameAdd" name="usernameAdd" required />
                        <div class="form-text">Username digunakan saat login!</div>
                      </div>

                      <div class="col-md-6">
                        <label for="passwordAdd" class="form-label">Password</label>
                        <input type="password" id="passwordAdd" class="form-control passwordAdd" placeholder="Password" name="passwordAdd" required />
                        <div class="form-text">Anda bisa gunakan kombinasi huruf, angka, dan simbol!</div>
                      </div>


                    </div>

                    <div class="modal-footer">
                      <button type="submit" class="btn btn-success" id="btnAddUser">Buat Akun</button>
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

        $('#formAddUser').on('submit', function(e) {
          e.preventDefault();

          $.ajax({
            url: '<?= base_url("user/simpanUser") ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(res) {
              if (res.status) {
                $('#modalAddUser').modal('hide');
                $('#formAddUser')[0].reset();
                showSuccessToast('Akun berhasil dibuat!');
                loadTable();
              } else {
                showErrorToast(res.message || 'Gagal membuat akun!');
              }
            },
            error: function() {
              showWarningToast('Terjadi kesalahan');
            }
          });
        });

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
                showErrorToast(res.message || 'Gagal update user');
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

      function modalAddUser() {
        $('#formAddUser')[0].reset();
        $('#modalAddUser').modal('show');
        $('#id_unitAdd').select2({
          placeholder: 'Ketik nama unit',
          dropdownParent: $('#modalAddUser'),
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
          $('#unit_asalAdd').val(data.text);
        });

        $('#jabatanAdd').select2({
          placeholder: 'Ketik nama jabatan',
          dropdownParent: $('#modalAddUser'),
          width: '100%',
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
        }).on('select2:select', function(e) {
          var data = e.params.data;
          $('#jabatan_textAdd').val(data.text);
        });

        $('#id_aksesAdd').select2({
          placeholder: 'Ketik nama akses',
          dropdownParent: $('#modalAddUser'),
          width: '100%',
          ajax: {
            url: '<?php echo base_url('user/search_akses'); ?>',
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
          $('#levelAdd').val(data.text);
        });
      }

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
            $('#jabatan').append(`<option value="${data.id_jabatan}" selected>${data.jabatan}</option>`);
            $('#jabatan_text').val(data.jabatan);
            if (data.id_instalasi == null) {
              $('#instalasiView').val(null).trigger('change');
            } else {
              $('#instalasiView').append(`<option value="${data.id_instalasi}" selected>${data.nama_instalasi}</option>`);
            }
            $('#id_unit').append(`<option value="${data.id_unit}" selected>${data.unit_asal}</option>`);
            $('#unit_asal').val(data.unit_asal);

            // $('#id_akses').append(`<option value="${data.id_akses}" selected>${data.level}</option>`);
            // $('#level').val(data.level);
            $('#username').val(data.username);
            $('#unit_asal').val(data.unit_asal);
            $('#password').val('');
            $('#instalasiView').select2({
              width: '100%',
              dropdownParent: $('#modalEditUser'),
              placeholder: 'Ketik nama instalasi',
              ajax: {
                url: '<?php echo base_url('unitmaster/search_instalasi'); ?>',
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
            });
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

            $('#jabatan').select2({
              placeholder: 'Ketik nama jabatan',
              dropdownParent: $('#modalEditUser'),
              width: '100%',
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
            }).on('select2:select', function(e) {
              var data = e.params.data;
              $('#jabatan_text').val(data.text);
            });

            $('#id_akses').select2({
              placeholder: 'Ketik nama akses',
              dropdownParent: $('#modalEditUser'),
              width: '100%',
              ajax: {
                url: '<?php echo base_url('user/search_akses'); ?>',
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
              $('#level').val(data.text);
            });
          }
        });
      }
    </script>
    <?php $this->load->view("template/footer.php") ?>