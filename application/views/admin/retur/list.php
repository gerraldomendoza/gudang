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
            <div class="row">
              <div class="card">
                <h5 class="card-header"><strong> List Retur Barang</strong></h5>
                <div class="card-body">
                  <ul class="nav nav-pills mb-3" role="tablist">
                    <li class="nav-item">
                      <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-home" aria-controls="navs-pills-top-home" aria-selected="true">
                        Belum Proses
                      </button>
                    </li>
                    <li class="nav-item">
                      <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-riwayat" aria-controls="navs-pills-top-riwayat" aria-selected="false">
                        Riwayat
                      </button>
                    </li>
                  </ul>

                  <div class="tab-content">
                    <!-- TAB 1 -->
                    <div class="tab-pane fade show active" id="navs-pills-top-home" role="tabpanel">
                      <div class="table-responsive text-wrap">
                        <table id="tableRiwayatRetur" class="table table-hover align-middle" width="100%">
                          <thead class="table-light">
                            <tr>
                              <th>No</th>
                              <th>ID Retur</th>
                              <th>Tanggal Retur</th>
                              <th>Unit Asal</th>
                              <th>Status</th> <!-- pastikan kolom ini ada di JS juga -->
                            </tr>
                          </thead>
                          <tbody></tbody>
                        </table>
                      </div>
                    </div>

                    <!-- TAB 2 -->
                    <div class="tab-pane fade" id="navs-pills-top-riwayat" role="tabpanel">
                      <div class="table-responsive text-wrap">
                        <table id="tableRiwayatRetur2" class="table table-hover align-middle" width="100%">
                          <thead class="table-light">
                            <tr>
                              <th>No</th>
                              <th>ID Retur</th>
                              <th>Tanggal Retur</th>
                              <th>Unit Asal</th>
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
            </div>

            <div class="modal fade" id="modalProsesRetur" tabindex="-1" aria-labelledby="modalProsesReturLabel" aria-hidden="true">
              <div class="modal-dialog modal-xl">
                <div class="modal-content">
                  <form id="formProsesRetur" enctype="multipart/form-data" method="post">
                    <div class="modal-header">
                      <h5 class="modal-title" id="modalProsesReturLabel">Proses Retur Barang<td for="smallInput" class="form-label">
                      </h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      <div class="row g-3">
                        <div class="col-md-6">
                          <label class="form-label" for="id_retur">ID Retur</label>
                          <input type="text" class="form-control" id="id_retur" name="id_retur" readonly>
                        </div>
                        <div class="col-md-6">
                          <label class="form-label" for="tgl_retur">Tanggal Retur</label>
                          <input type="text" class="form-control" id="tgl_retur" name="tgl_retur" readonly>
                        </div>
                      </div>

                      <div class="row g-3">
                        <div class="col-md-6">
                          <label class="form-label" for="unit_asal">Unit Asal</label>
                          <input type="text" class="form-control" id="unit_asal" name="unit_asal" readonly>
                        </div>
                      </div>

                      <div class="row g-3 align-items-end mt-1">
                        <div class="col-12 col-md-7">
                          <input type="hidden" id="stok_unit" name="stok_unit">
                          <input type="hidden" id="no_batch" name="no_batch">
                        </div>
                      </div>


                      <div class="row mt-3">
                        <div class="col-12">
                          <div class="table-responsive text-wrap">
                            <table id="tableDetailRetur" class="table table-hover table-bordered align-middle">
                              <thead class="table-light">
                                <tr>
                                  <th style="width:60px">No</th>
                                  <th style="width:160px">Kode Barang</th>
                                  <th>Nama Barang</th>
                                  <th style="width:160px">Jumlah Retur</th>
                                </tr>
                              </thead>
                              <tbody></tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="submit" class="btn btn-success" id="btnProsesRetur">Proses Retur</button>
                      <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>


            <div class="modal fade" id="modalViewRetur" tabindex="-1" aria-labelledby="modalViewReturLabel" aria-hidden="true">
              <div class="modal-dialog modal-xl">
                <div class="modal-content">
                  <form id="formViewRetur" enctype="multipart/form-data" method="post">
                    <div class="modal-header">
                      <h5 class="modal-title" id="modalViewReturLabel">Detail Retur Barang<td for="smallInput" class="form-label">
                      </h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      <div class="row g-3">
                        <div class="col-md-6">
                          <label class="form-label" for="id_returV">ID Retur</label>
                          <input type="text" class="form-control" id="id_returV" name="id_returV" readonly>
                        </div>
                        <div class="col-md-6">
                          <label class="form-label" for="tgl_returV">Tanggal Retur</label>
                          <input type="text" class="form-control" id="tgl_returV" name="tgl_returV" readonly>
                        </div>
                      </div>

                      <div class="row mt-3">
                        <div class="col-md-6">
                          <label class="form-label" for="status">Status</label>
                          <input type="text" class="form-control" id="status" name="status" readonly>
                        </div>
                      </div>

                      <div class="row mt-3">
                        <div class="col-12">
                          <div class="table-responsive text-wrap">
                            <table id="tableDetailReturView" class="table table-hover table-bordered align-middle">
                              <thead class="table-light">
                                <tr>
                                  <th style="width:60px">No</th>
                                  <th style="width:160px">Kode Barang</th>
                                  <th>Nama Barang</th>
                                  <th style="width:160px">Jumlah Retur</th>
                                </tr>
                              </thead>
                              <tbody></tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>

            <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteLabel" aria-hidden="true">
              <div class="modal-dialog modal-sm modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header py-2">
                    <h6 class="modal-title" id="confirmDeleteLabel">Konfirmasi</h6>
                  </div>
                  <div class="modal-body">
                    Yakin ingin menghapus barang ini dari daftar permintaan?
                  </div>
                  <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger btn-sm" id="btnConfirmYes">Hapus</button>
                  </div>
                </div>
              </div>
            </div>

            <div class="modal fade" id="confirmInputPermintaanSukuCadang" tabindex="-1" aria-labelledby="confirmInputPermintaanSukuCadangLabel" aria-hidden="true">
              <div class="modal-dialog modal-md modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header ">
                    <h4 class="modal-title" id="confirmInputPermintaanSukuCadangLabel"><i class="fa-solid fa-triangle-exclamation"></i> Peringatan</h6>
                  </div>
                  <div class="modal-body">
                    <h5>Anda tidak dapat melakukan permintaan barang mulai tanggal 21 sampai akhir bulan. Kecuali barang dengan jenis/kategori <strong>Suku Cadang</strong>.
                      </br>
                      </br>
                      <strong style="color: red;">Silahkan klik lanjutkan untuk melakukan permintaan barang jenis/kategori Suku Cadang!</strong>
                    </h5>
                  </div>
                  <div class="modal-footer ">
                    <button type="button" class="btn btn-secondary " data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary " id="btnConfirmLanjutkan">Lanjutkan</button>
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
              var role_spi = '<?= $this->session->userdata('id_akses'); ?>';
              document.addEventListener('DOMContentLoaded', function() {
                const now = new Date();
                const day = now.getDate();
                const btn = document.getElementById('tambah-permintaan1');

                if (btn) {
                  btn.setAttribute('href', '#');
                  btn.removeAttribute('onclick');
                  btn.addEventListener('click', alertTambahPermintaanSukuCadang);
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
              $(function() {
                const tables = {};

                function nomorUrut(dt) {
                  dt.on('draw.dt', function() {
                    const info = dt.page.info();
                    dt.column(0, {
                      page: 'current'
                    }).nodes().each((cell, i) => {
                      cell.innerHTML = info.start + i + 1;
                    });
                  });
                }

                function initHome() {
                  if (tables.home) return;
                  tables.home = $('#tableRiwayatRetur').DataTable({
                    processing: true,
                    serverSide: true,
                    responsive: true,
                    ajax: {
                      url: '<?= base_url("retur/getDatatableReturGudang") ?>',
                      type: 'POST'
                    },
                    columns: [{
                        data: null,
                        orderable: false,
                        searchable: false
                      },
                      {
                        data: 'id_retur'
                      },
                      {
                        data: 'tgl_retur'
                      },
                      {
                        data: 'nama_unit'
                      },
                      {
                        data: 'status_retur',
                        orderable: false,
                        searchable: false,
                        render: (d, t, r) => d ?? ''
                      }
                    ]
                  });
                  nomorUrut(tables.home);
                }

                function initRiwayat() {
                  if (tables.riwayat) return;
                  tables.riwayat = $('#tableRiwayatRetur2').DataTable({
                    processing: true,
                    serverSide: true,
                    responsive: true,
                    ajax: {
                      url: '<?= base_url("retur/getDatatableReturGudangRiwayat") ?>',
                      type: 'POST'
                    },
                    columns: [{
                        data: null,
                        orderable: false,
                        searchable: false
                      },
                      {
                        data: 'id_retur'
                      },
                      {
                        data: 'tgl_retur'
                      },
                      {
                        data: 'nama_unit'
                      },
                      {
                        data: 'aksi',
                        orderable: false,
                        searchable: false,
                        render: (d, t, r) => d ?? ''
                      },
                    ]
                  });
                  nomorUrut(tables.riwayat);
                }

                initHome();

                document.querySelectorAll('button[data-bs-toggle="tab"]').forEach(btn => {
                  btn.addEventListener('shown.bs.tab', e => {
                    const target = e.target.getAttribute('data-bs-target');
                    if (target === '#navs-pills-top-home') {
                      initHome();
                      tables.home.columns.adjust().responsive.recalc();
                    } else if (target === '#navs-pills-top-riwayat') {
                      initRiwayat();
                      tables.riwayat.columns.adjust().responsive.recalc();
                    }
                  });
                });
              });

              function viewRetur(retur_id) {
                $.ajax({
                  url: '<?= base_url("unit/retur/viewReturBarang") ?>',
                  type: 'POST',
                  dataType: 'json',
                  data: {
                    retur_id
                  },
                  success: function(res) {
                    if (!res || !res.retur) {
                      showErrorToast(res?.message || 'Gagal mengambil data retur');
                      return;
                    }
                    const r = res.retur;
                    $('#id_returV').val(r.retur_id);
                    $('#tgl_returV').val(r.tgl_retur);

                    if (r.status_retur == 2) {
                      $('#status').val('Retur Sudah diproses gudang rumah tangga');
                    }

                    renderDetailRowsView(res.detailBarangRetur || []);
                    $('#modalViewRetur').modal('show');
                  },
                  error: function() {
                    showErrorToast('Terjadi kesalahan pada server');
                  }
                });
              }

              function renderDetailRowsView(detail) {
                const $tb = $('#tableDetailReturView tbody').empty();

                detail.forEach((it, i) => {
                  const tr = `
                          <tr>
                            <td class="text-center">${i + 1}</td>
                            <td>
                              <strong>${it.kode_barang}</strong>
                            </td>
                            <td>${it.nama_barang ?? ''}</td>
                            <td class="text-end">${parseInt(it.jml_retur || 0, 10)}</td>

                          </tr>`;
                  $tb.append(tr);
                });
              }

              function openProsesRetur(retur_id) {
                $.ajax({
                  url: '<?= base_url("retur/viewReturProses") ?>',
                  type: 'POST',
                  dataType: 'json',
                  data: {
                    retur_id
                  },
                  success: function(res) {
                    if (!res || !res.status) {
                      showErrorToast(res?.message || 'Gagal memuat retur');
                      return;
                    }

                    if (role_spi == '9') {
                      $('#btnProsesRetur').hide();
                      $('#btnProsesRetur').prop('disabled', true);
                    }

                    $('#id_retur').val(res.retur.retur_id);
                    $('#tgl_retur').val(res.retur.tgl_retur);
                    $('#unit_asal').val(res.retur.nama_unit);

                    const $tb = $('#tableDetailRetur tbody').empty();
                    (res.detail_retur || []).forEach((it, i) => {
                      $tb.append(`
                                <tr>
                                  <td class="text-center">${i+1}</td>
                                  <td>
                                    <strong>${it.kode_barang}</strong>
                                    <input type="hidden" name="id_detail[]" value="${it.id}">
                                    <input type="hidden" name="kode_barang[]" value="${it.kode_barang}">
                                    <input type="hidden" name="no_batch[]" value="${it.no_batch || ''}">
                                    <input type="hidden" name="jml_retur[]" value="${parseInt(it.jml_retur||0,10)}">
                                  </td>
                                  <td>${it.nama_barang || ''}</td>
                                  <td class="text-end">${parseInt(it.jml_retur||0,10)}</td>
                                </tr>
                              `);
                    });

                    $('#modalProsesRetur').modal('show');
                  },
                  error: function() {
                    showErrorToast('Terjadi kesalahan server');
                  }
                });
              }

              $('#formProsesRetur').off('submit').on('submit', function(e) {
                e.preventDefault();

                const id_retur = $('#id_retur').val();
                if (!id_retur) {
                  showErrorToast('ID retur tidak ada');
                  return;
                }

                $('#btnProsesRetur').prop('disabled', true).text('Memproses...');

                $.ajax({
                  url: '<?= base_url("retur/prosesReturGudang") ?>',
                  type: 'POST',
                  dataType: 'json',
                  data: {
                    id_retur
                  },
                  success: function(res) {
                    if (res && res.status) {
                      showSuccessToast(res.message || 'Retur berhasil diproses');
                      $('#modalProsesRetur').modal('hide');
                      $('#tableRiwayatRetur').DataTable().ajax.reload(null, false);
                    } else {
                      showErrorToast(res?.message || 'Gagal memproses retur');
                    }
                  },
                  error: function() {
                    showErrorToast('Terjadi kesalahan pada server');
                  },
                  complete: function() {
                    $('#btnProsesRetur').prop('disabled', false).text('Proses Retur');
                  }
                });
              });

              function toastWarn(msg) {
                if (typeof showWarningToast === 'function') showWarningToast(msg);
              }

              function toastErr(msg) {
                if (typeof showErrorToast === 'function') showErrorToast(msg);
              }

              function toastOK(msg) {
                if (typeof showSuccessToast === 'function') showSuccessToast(msg);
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
            </script>

            <?php $this->load->view("template/footer.php") ?>