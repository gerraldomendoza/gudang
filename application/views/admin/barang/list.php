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

      <div class="modal fade" id="modalEditBarang" tabindex="-1" aria-labelledby="modalEditBarangLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
          <div class="modal-content">
            <form id="formEditBarang" enctype="multipart/form-data" method="post">
              <div class="modal-header">
                <h5 class="modal-title" id="modalEditBarangLabel">Tentukan Jumlah Termin</h5>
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

      <script src="<?php echo base_url('/assets/vendor/js/bootstrap.bundle.min.js') ?>"></script>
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

          $('#formEditBarang').on('submit', function(e) {
            e.preventDefault();

            $.ajax({
              url: '<?= base_url("barang/updateBarangBaru") ?>',
              type: 'POST',
              data: $(this).serialize(),
              dataType: 'json',
              success: function(response) {
                if (response.status === true) {
                  $('#modalEditBarang').modal('hide');
                  $('#formEditBarang')[0].reset();
                  loadTable();
                  showSuccessToast('Data berhasil diperbarui');
                } else {
                  showErrorToast('Gagal memperbarui termin: ' + response.message);
                }
              },
              error: function() {
                showErrorToast('Terjadi kesalahan saat memproses data.');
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
      </script>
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

        function viewBarang(id) {
          $.ajax({
            url: '<?= base_url("barang/viewBarang") ?>',
            type: 'POST',
            data: {
              id: id
            },
            dataType: 'json',
            success: function(response) {
              $('#formEditBarang')[0].reset();
              $('#modalEditBarang').modal('show');

              $('#kode_barang').val(response.dataBarang.kode_barang);
              $('#kode_barang_baru').val(response.dataBarang.kode_barang);
              $('#nama_barang').val(response.dataBarang.nama_barang);
              $('#satuan').val(response.dataBarang.satuan);
              $('#active').val(response.dataBarang.active);
              $('#kategori_barang').val(response.dataBarang.kategori_barang);

              const $select = $('#jenis_barang');

              if (!$select.hasClass("select2-hidden-accessible")) {
                $select.select2({
                  placeholder: 'Ketik nama jenis',
                  allowClear: true,
                  width: '100%',
                  tags: true,
                  dropdownParent: $('#modalEditBarang'),
                  ajax: {
                    url: '<?= base_url('barang/search_jenis'); ?>',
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
                  minimumInputLength: 2,
                  createTag: function(params) {
                    const term = $.trim(params.term);
                    if (term === '') return null;
                    return {
                      id: term,
                      text: '+ Tambah "' + term + '"',
                      newOption: true
                    };
                  },
                  templateResult: function(data) {
                    if (data.newOption) {
                      return $('<span class="text-success fw-bold">' + data.text + '</span>');
                    }
                    return data.text;
                  },
                  templateSelection: function(data) {
                    return data.text || data.nama_jenis || data.id;
                  }
                });

                // Event hanya didaftarkan sekali
                $select.on('select2:select', function(e) {
                  const val = e.params.data.id;
                  const isNew = e.params.data.newOption;

                  if (isNew) {
                    $.ajax({
                      url: '<?= base_url('barang/tambah') ?>',
                      type: 'POST',
                      dataType: 'json',
                      data: {
                        nama_jenis: val
                      },
                      success: function(res) {
                        let toastElement, toastBody;
                        if (res.status === 'success') {
                          toastElement = document.getElementById('successToast1');
                          toastBody = toastElement.querySelector('.toast-body');
                          toastBody.textContent = 'Jenis barang "' + val + '" berhasil ditambahkan.';

                          const newOption = new Option(val, val, true, true);
                          $select.append(newOption).trigger('change');
                        } else if (res.status === 'exists') {
                          toastElement = document.getElementById('errorToast1');
                          toastBody = toastElement.querySelector('.toast-body');
                          toastBody.textContent = 'Jenis barang "' + val + '" sudah tersedia.';
                          $select.val(val).trigger('change');
                        } else {
                          toastElement = document.getElementById('errorToast1');
                          toastBody = toastElement.querySelector('.toast-body');
                          toastBody.textContent = 'Terjadi kesalahan saat menambahkan.';
                        }

                        if (toastElement) {
                          const toast = new bootstrap.Toast(toastElement);
                          toast.show();
                        }
                      },
                      error: function() {
                        const toastElement = document.getElementById('errorToast1');
                        const toastBody = toastElement.querySelector('.toast-body');
                        toastBody.textContent = 'Tidak dapat terhubung ke server.';
                        const toast = new bootstrap.Toast(toastElement);
                        toast.show();
                      }
                    });
                  }
                });
              }

              // Set nilai jenis_barang dari response
              const jenis = response.dataBarang.jenis_barang;
              if (jenis) {
                if ($select.find("option[value='" + jenis + "']").length === 0) {
                  const newOption = new Option(jenis, jenis, true, true);
                  $select.append(newOption).trigger('change');
                } else {
                  $select.val(jenis).trigger('change');
                }
              }

              // Auto-focus saat select dibuka
              $('#jenis_barang').on('select2:open', () => {
                document.querySelector('.select2-container--open .select2-search__field').focus();
              });
            }
          });
        }
      </script>

      <?php $this->load->view("template/footer.php") ?>