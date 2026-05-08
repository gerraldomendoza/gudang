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
              <h5 class="card-header">Panel Satuan</h5>
              <div class="card-body">
                <div class="demo-inline-spacing">
                  <button class="btn btn-primary" onclick="tambahSatuan();">Tambah Satuan</button>
                </div>
              </div>
            </div>

            <div class="card">
              <h5 class="card-header">Data Satuan</h5>
              <div class="card-body">
                <div class="table-responsive text">
                  <table id="tableSatuan" class="table table-hover custom-bordered">
                    <thead>
                      <tr>
                      <tr>
                        <th>No</th>
                        <th>Nama Satuan</th>
                        <th>Created at</th>
                        <th>Aksi</th>
                      </tr>
                    </thead>
                    <tbody></tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="modal fade" id="modalTambahSatuan" tabindex="-1" aria-labelledby="modalTambahSatuanLabel" aria-hidden="true">
          <div class="modal-dialog modal-sm">
            <div class="modal-content">
              <form id="formTambahSatuan" enctype="multipart/form-data" method="post">
                <div class="modal-header">
                  <h5 class="modal-title" id="modalTambahSatuanLabel">Tambah Satuan Barang <td for="smallInput" class="form-label">
                  </h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="row g-2">
                    <label class="form-label" for="no_kontrak">Nama Satuan</label>
                    <input type="text" class="form-control" id="nama_satuan" name="nama_satuan">
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success" id="btnSimpanSatuan">Simpan</button>
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <div class="modal fade" id="modalEditSatuan" tabindex="-1" aria-labelledby="modalEditSatuanLabel" aria-hidden="true">
          <div class="modal-dialog modal-sm">
            <div class="modal-content">
              <form id="formEditSatuan" enctype="multipart/form-data" method="post">
                <div class="modal-header">
                  <h5 class="modal-title" id="modalEditSatuanLabel">Update Satuan Barang <td for="smallInput" class="form-label">
                  </h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="row g-2">
                    <label class="form-label" for="no_kontrak">Nama Satuan</label>
                    <input type="text" class="form-control" id="nama_satuan_edit" name="nama_satuan_edit">
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success" id="btnEditSatuan">Simpan</button>
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <div class="modal fade" id="modalKonfirmDelete" tabindex="-1" aria-labelledby="modalKonfirmDeleteLabel" aria-hidden="true">
          <div class="modal-dialog modal-sm">
            <div class="modal-content">
              <form id="formKonfirmDelete" enctype="multipart/form-data" method="post">
                <div class="modal-header">
                  <h5 class="modal-title" id="modalKonfirmDeleteLabel"><i class="fa-solid fa-triangle-exclamation"></i> Perhatian ! <td for="smallInput" class="form-label">
                  </h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="row g-2">
                    Apakah Anda yakin ingin menghapus satuan ini? <br>
                    <input type="text" class="form-control" id="id" name="id" hidden>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success" id="btnDeleteSatuan">Ya</button>
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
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
      let t = $('#tableSatuan').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
          url: '<?= base_url("satuan/getDataSatuan") ?>',
          type: 'POST'
        },
        columns: [{
            data: null,
            orderable: false,
            searchable: false
          },
          {
            data: 'nama_satuan'
          },
          {
            data: 'created_at',
          },
          {
            data: 'aksi',
            orderable: false,
            searchable: false
          }
        ],
        createdRow: function(row, data, dataIndex) {
          let pageInfo = t.page.info();
          $('td:eq(0)', row).html(pageInfo.start + dataIndex + 1);
        }
      });

      $('#kode_barang').on('click', function() {
        $(this).select2('open');
      });

      $('#btnSimpanSatuan').off('click').on('click', function(e) {
        e.preventDefault();

        let namaSatuan = $('#nama_satuan').val();
        if (namaSatuan.trim() === '') {
          showErrorToast('Harap isi nama satuan!');
          return;
        }

        $.ajax({
          url: '<?= base_url("satuan/simpanSatuan") ?>',
          type: 'POST',
          dataType: 'json',
          data: {
            nama_satuan: namaSatuan
          },
          success: function(response) {
            if (response.status === true) {
              showSuccessToast('Data satuan berhasil disimpan!');
              $('#modalTambahSatuan').modal('hide');
              $('#formTambahSatuan')[0].reset();
              $('#tableSatuan').DataTable().ajax.reload();
            } else {
              showErrorToast(response.message || 'Gagal menyimpan satuan!');
            }
          },
          error: function() {
            showErrorToast('Terjadi kesalahan saat menyimpan!');
          }
        });
      });


    });

    function tambahSatuan() {
      $('#modalTambahSatuan').modal('show');
      $('#formTambahSatuan')[0].reset();
      $('#nama_satuan').focus();
    }

    function editSatuan(id) {
      $.ajax({
        url: '<?= base_url("satuan/getSatuanById/") ?>' + id,
        type: 'GET',
        dataType: 'json',
        success: function(response) {
          if (response.status === true) {
            $('#formEditSatuan')[0].reset();
            $('#nama_satuan_edit').val(response.data.nama_satuan);
            $('#modalEditSatuan').modal('show');
            $('#btnEditSatuan').off('click').on('click', function(e) {
              e.preventDefault();
              var namaSatuan = $('#nama_satuan_edit').val();
              updateSatuan(id, namaSatuan);
            });
          } else {
            showErrorToast(response.message || 'Gagal mendapatkan data satuan!');
          }
        },
        error: function() {
          showErrorToast('Terjadi kesalahan saat mendapatkan data satuan!');
        }
      });
    }

    function updateSatuan(id, namaSatuan) {
      if (namaSatuan.trim() === '') {
        showErrorToast('Harap isi nama satuan!');
        return;
      }

      $.ajax({
        url: '<?= base_url("satuan/updateSatuan/") ?>' + id,
        type: 'POST',
        dataType: 'json',
        data: {
          nama_satuan: namaSatuan
        },
        success: function(response) {
          if (response.status === true) {
            showSuccessToast('Data satuan berhasil diperbarui!');
            $('#modalEditSatuan').modal('hide');
            $('#formEditSatuan')[0].reset();
            $('#tableSatuan').DataTable().ajax.reload();
          } else {
            showErrorToast(response.message || 'Gagal memperbarui satuan!');
          }
        },
        error: function() {
          showErrorToast('Terjadi kesalahan saat memperbarui satuan!');
        }
      });
    }

    function deteleSatuanKonfirm(id) {
      $('#id').val(id);
      $('#modalKonfirmDelete').modal('show');
      $('#btnDeleteSatuan').off('click').on('click', function(e) {
        e.preventDefault();
        deleteSatuan(id);
      });
    }

    function deleteSatuan(id) {
      $.ajax({
        url: '<?= base_url("satuan/deleteSatuan/") ?>' + id,
        type: 'POST',
        dataType: 'json',
        success: function(response) {
          if (response.status === true) {
            showSuccessToast('Data satuan berhasil dihapus!');
            $('#modalKonfirmDelete').modal('hide');
            $('#tableSatuan').DataTable().ajax.reload();
          } else {
            showErrorToast(response.message || 'Gagal menghapus satuan!');
          }
        },
        error: function() {
          showErrorToast('Terjadi kesalahan saat menghapus satuan!');
        }
      });
    }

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

    function showErrorToast(messages) {
      if (!messages || messages.length === 0) return;

      var warningToast = $('#errorAlertToast');

      var htmlMessage = Array.isArray(messages) ? messages.join('<br>') : messages;

      warningToast.find('.toast-body').html(htmlMessage); // pakai .html agar <br> diproses
      var toast = new bootstrap.Toast(warningToast[0]);
      toast.show();
    }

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
  </script>
  <?php $this->load->view("template/footer.php") ?>