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
        <div class="container-xxl flex-grow-1 container-p-y">
          <div class="content-wrapper">
            <div class="row">
              <div class="col-xl">
                <div class="card mb-4">
                  <h5 class="card-header">Retur Barang</h5>
                  <div class="card-body">
                    <div class="demo-inline-spacing">
                      <a id="tambah-retur" href="javascript:void(0)" onclick="modalAddRetur()" class="btn btn-primary">Buat Permohonan Retur Barang</a>
                    </div>
                  </div>
                </div>
              </div>
              <div class="card">
                <h5 class="card-header"><strong>Riwayat Permohonan Retur Barang</strong></h5>
                <div class="card-body">
                  <form id="searchForm" class="form-inline">
                  </form>
                  <div class="table-responsive text-wrap">
                    <table id="tableRiwayatRetur" class="table table-hover align-middle">
                      <thead class="table-light">
                        <tr>
                          <th>No</th>
                          <th>ID Retur</th>
                          <th>Tanggal Retur</th>
                          <th>Created By</th>
                          <th>Cetak</th>
                          <th>Status</th>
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

        <div class="modal fade" id="modalAddRetur" tabindex="-1" aria-labelledby="modalAddReturLabel" aria-hidden="true">
          <div class="modal-dialog modal-xl">
            <div class="modal-content">
              <form id="formAddRetur" enctype="multipart/form-data" method="post">
                <div class="modal-header">
                  <h5 class="modal-title" id="modalAddReturLabel">Permohonan Retur Barang<td for="smallInput" class="form-label">
                  </h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label class="form-label" for="tgl_permintaan">Tanggal Retur</label>
                      <input type="text" class="form-control" id="tgl_retur" name="tgl_retur" value="<?php echo date('d-m-Y H:i:s') ?>" readonly>
                    </div>
                  </div>
                  <div class="row g-3 align-items-end mt-1">
                    <div class="col-12 col-md-7">
                      <label class="form-label" for="kode_barangAdd">Pilih Barang</label>
                      <select class="form-select w-100" id="kode_barangAdd" name="kode_barangAdd" aria-describedby="kodeBarangSKHelp"></select>
                      <input type="hidden" id="stok_unitAdd" name="stok_unitAdd">
                      <input type="hidden" id="no_batchAdd" name="no_batchAdd">
                    </div>

                    <div class="col-6 col-md-3">
                      <label class="form-label" for="jumlah_returAdd">Jumlah</label>
                      <input type="number" class="form-control" id="jumlah_returAdd" name="jumlah_returAdd" placeholder="0" min="0" step="1" autocomplete="off">
                    </div>

                    <div class="col-6 col-md-2">
                      <div class="d-grid d-md-flex gap-2">
                        <button type="button" class="btn btn-primary" id="btnTambahAdd" onclick="tambahBarangAdd()">Tambah</button>
                        <button type="button" id="btnBatal" class="btn btn-secondary d-none" onclick="batalEditAdd()">Batal</button>
                      </div>
                    </div>
                  </div>


                  <div class="row mt-3">
                    <div class="col-12">
                      <div class="table-responsive text-wrap">
                        <table id="tableDetailReturAdd" class="table table-hover table-bordered align-middle">
                          <thead class="table-light">
                            <tr>
                              <th style="width:60px">No</th>
                              <th style="width:160px">Kode Barang</th>
                              <th>Nama Barang</th>
                              <th style="width:160px">Jumlah Retur</th>
                              <th style="width:120px">Hapus</th>
                            </tr>
                          </thead>
                          <tbody></tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success" id="btnAddRetur">Ajukan Retur</button>
                  <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <div class="modal fade" id="modalEditRetur" tabindex="-1" aria-labelledby="modalEditReturLabel" aria-hidden="true">
          <div class="modal-dialog modal-xl">
            <div class="modal-content">
              <form id="formEditRetur" enctype="multipart/form-data" method="post">
                <div class="modal-header">
                  <h5 class="modal-title" id="modalEditReturLabel">Edit Retur Barang<td for="smallInput" class="form-label">
                  </h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label class="form-label" for="id_returEdit">ID Retur</label>
                      <input type="text" class="form-control" id="id_returEdit" name="id_returEdit" readonly>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="tgl_returEdit">Tanggal Retur</label>
                      <input type="text" class="form-control" id="tgl_returEdit" name="tgl_returEdit" readonly>
                    </div>
                  </div>
                  <div class="row g-3 align-items-end mt-1">
                    <div class="col-12 col-md-7">
                      <label class="form-label" for="kode_barangEdit">Pilih Barang</label>
                      <select class="form-select w-100" id="kode_barangEdit" name="kode_barangEdit" aria-describedby="kodeBarangSKHelp"></select>
                      <input type="hidden" id="stok_unitEdit" name="stok_unitEdit">
                      <input type="hidden" id="no_batchEdit" name="no_batchEdit">
                    </div>

                    <div class="col-6 col-md-3">
                      <label class="form-label" for="jumlah_returEdit">Jumlah</label>
                      <input type="number" class="form-control" id="jumlah_returEdit" name="jumlah_returEdit" placeholder="0" min="0" step="1" autocomplete="off">
                    </div>

                    <div class="col-6 col-md-2">
                      <div class="d-grid d-md-flex gap-2">
                        <button type="button" class="btn btn-primary" id="btnTambahEdit" onclick="tambahBarangEdit()">Tambah</button>
                        <button type="button" id="btnBatal" class="btn btn-secondary d-none" onclick="batalEdit()">Batal</button>
                      </div>
                    </div>
                  </div>


                  <div class="row mt-3">
                    <div class="col-12">
                      <div class="table-responsive text-wrap">
                        <table id="tableDetailReturEdit" class="table table-hover table-bordered align-middle">
                          <thead class="table-light">
                            <tr>
                              <th style="width:60px">No</th>
                              <th style="width:160px">Kode Barang</th>
                              <th>Nama Barang</th>
                              <th style="width:160px">Jumlah Retur Saat Ini</th>
                              <th style="width:160px">Perubahan Jumlah Retur </th>
                              <th style="width:120px">Hapus</th>
                            </tr>
                          </thead>
                          <tbody></tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success" id="btnEditRetur">Perbaharui Retur</button>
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

        <div class="modal fade" id="confirmDeteleRetur" tabindex="-1" aria-labelledby="confirmDeteleReturLabel" aria-hidden="true">
          <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header ">
                <h4 class="modal-title" id="confirmDeteleReturLabel"><i class="fa-solid fa-triangle-exclamation"></i> Peringatan</h6>
              </div>
              <div class="modal-body">
                <input type="hidden" id="retur_idDelete" name="retur_idDelete">
                <h5>Apakah anda yakin ingin membatalkan retur dengan ID Retur: <strong><span id="retur_idDeleteText"></span></strong> ini?.
                  </br>
                </h5>
              </div>
              <div class="modal-footer ">
                <button type="button" class="btn btn-secondary " data-bs-dismiss="modal">Tidak</button>
                <button type="button" class="btn btn-danger " id="btnConfirmHapus">Ya</button>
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
          $(document).ready(function() {
            let t = $('#tableRiwayatRetur').DataTable({
              processing: true,
              serverSide: true,
              ajax: {
                url: '<?= base_url("unit/retur/getDatatableReturUnit") ?>',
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
                  data: 'nama_pegawai'
                },
                {
                  data: 'aksi',
                  orderable: false,
                  searchable: false
                },
                {
                  data: 'status_retur',
                  orderable: false,
                  searchable: false
                }
              ],
              createdRow: function(row, data, dataIndex) {
                let pageInfo = t.page.info();
                $('td:eq(0)', row).html(pageInfo.start + dataIndex + 1);
              }
            });

            $('#btnConfirmHapus').off('click').on('click', function() {

              const retur_id = $('#retur_idDelete').val();
              if (!retur_id) {
                showErrorToast('retur_id tidak valid');
                return;
              }

              const $btn = $(this);
              $btn.prop('disabled', true).text('Memproses...');

              $.ajax({
                url: '<?= base_url("unit/retur/cancelRetur") ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                  retur_id: retur_id
                  // '<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>' // jika CSRF aktif
                },
                complete: function() {
                  $btn.prop('disabled', false).text('Ya');
                },
                success: function(res) {
                  if (res && res.status) {
                    showSuccessToast(res.message || 'Retur berhasil dibatalkan');
                    $('#confirmDeteleRetur').modal('hide');

                    $('#tableRiwayatRetur').DataTable().ajax.reload(null, false);
                  } else {
                    showErrorToast(res.message || 'Gagal membatalkan retur');
                  }
                },
                error: function() {
                  showErrorToast('Terjadi kesalahan pada server');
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


          let selectedReturId = null;

          function openConfirmCancel(retur_id) {
            $('#retur_idDelete').val(retur_id);
            $('#retur_idDeleteText').text(retur_id);
            $('#confirmDeteleRetur').modal('show');
          }

          let deletedDetailIds = [];
          const stokMapEdit = {};

          function editRetur(retur_id) {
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
                $('#id_returEdit').val(r.retur_id);
                $('#tgl_returEdit').val(r.tgl_retur);

                $('#kode_barangEdit').select2({
                  width: '100%',
                  dropdownParent: $('#modalEditRetur'),
                  placeholder: 'Ketik nama atau kode barang',
                  ajax: {
                    url: '<?= base_url('unit/retur/searchBarangUnitbyIdUnit'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: params => ({
                      q: params.term
                    }),
                    processResults: data => ({
                      results: data.results
                    }),
                    cache: true
                  },
                  minimumInputLength: 2
                });

                $('#kode_barangEdit').off('select2:select').on('select2:select', function(e) {
                  const kode_barang = e.params.data.id;
                  $.ajax({
                    url: '<?= site_url('unit/retur/cariStokBarangUnit'); ?>',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                      kode_barang
                    },
                    success: function(data) {
                      const item = (data && data[0]) ? data[0] : {};
                      const stok = parseInt(item.stok_unit || 0, 10);
                      $('#stok_unitEdit').val(stok);
                      $('#no_batchEdit').val(item.no_batch || '');
                      if (kode_barang) stokMapEdit[String(kode_barang).trim()] = stok;
                    }
                  });
                });

                renderDetailRowsEdit(res.detailBarangRetur || []);
                $('#modalEditRetur').modal('show');
              },
              error: function() {
                showErrorToast('Terjadi kesalahan pada server');
              }
            });
          }

          function renderDetailRowsEdit(detail) {
            deletedDetailIds = [];
            const $tb = $('#tableDetailReturEdit tbody').empty();

            detail.forEach((it, i) => {
              const tr = `
                          <tr>
                            <td class="text-center">${i + 1}</td>
                            <td>
                              <strong>${it.kode_barang}</strong>
                              <input type="hidden" name="id_detail[]" value="${it.id}">
                              <input type="hidden" name="kode_barang_old[]" value="${it.kode_barang}">
                              <input type="hidden" name="old_no_batch[]" value="${it.no_batch ?? ''}">
                              <input type="hidden" name="qty_old[]" value="${parseInt(it.jml_retur || 0, 10)}">
                            </td>
                            <td>${it.nama_barang ?? ''}</td>
                            <td class="text-end">${parseInt(it.jml_retur || 0, 10)}</td>
                            <td><input type="number" min="0" step="1" class="form-control" name="qty_new[]" value="${parseInt(it.jml_retur || 0, 10)}"></td>
                            <td class="text-center">
                              <button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusRowExisting(this, ${it.id})">
                                <i class="fa-solid fa-trash"></i>
                              </button>
                            </td>
                          </tr>`;
              $tb.append(tr);
            });

            renumberDetailRowsEdit();
          }

          function renumberDetailRowsEdit() {
            $('#tableDetailReturEdit tbody tr').each(function(i) {
              $(this).find('td:first').text(i + 1);
            });
          }

          function hapusRowExisting(btn, id_detail) {
            if (id_detail && !deletedDetailIds.includes(id_detail)) deletedDetailIds.push(id_detail);
            $(btn).closest('tr').remove();
            renumberDetailRowsEdit();
          }

          function hapusRowBaru(btn) {
            $(btn).closest('tr').remove();
            renumberDetailRowsEdit();
          }

          function plannedQtyForKode(kode) {
            kode = String(kode || '').trim();
            let total = 0;

            $('#tableDetailReturEdit tbody tr').each(function() {
              const $r = $(this);
              const $id = $r.find('input[name="id_detail[]"]');
              if ($id.length) {
                const kOld = ($r.find('input[name="kode_barang_old[]"]').val() || '').trim();
                if (kOld === kode) {
                  const q = parseInt($r.find('input[name="qty_new[]"]').val() || '0', 10);
                  total += isNaN(q) ? 0 : q;
                }
              } else {
                const kNew = ($r.find('input[name="new_kode_barang[]"]').val() || '').trim();
                if (kNew === kode) {
                  const qn = parseInt($r.find('input[name="new_jumlah_retur[]"]').val() || '0', 10);
                  total += isNaN(qn) ? 0 : qn;
                }
              }
            });

            return total;
          }

          function tambahBarangEdit() {
            const $sel = $('#kode_barangEdit');
            const kode = ($sel.val() || '').trim();
            const label = ($sel.find('option:selected').text() || '').trim();
            const qty = parseInt($('#jumlah_returEdit').val() || '0', 10);
            const nb = ($('#no_batchEdit').val() || '').trim();

            if (!kode) return showErrorToast('Pilih barang terlebih dahulu');
            if (!qty || qty <= 0) return showErrorToast('Jumlah harus > 0');
            if (!nb) return showErrorToast('Batch belum terisi, pilih barang hingga batch terbaca.');

            const stok = stokMapEdit[kode] ?? null;
            if (stok !== null) {
              const plannedAfter = plannedQtyForKode(kode) + qty;
              if (plannedAfter > Number(stok)) {
                showErrorToast(`Jumlah retur untuk ${kode} melebihi stok (${plannedAfter} > ${stok}).`);
                return;
              }
            }

            const key = `${kode}||${nb}`;

            let merged = false;
            $('#tableDetailReturEdit tbody tr').each(function() {
              const $r = $(this);
              const $id = $r.find('input[name="id_detail[]"]');
              if ($id.length) {
                const kOld = ($r.find('input[name="kode_barang_old[]"]').val() || '').trim();
                const bOld = ($r.find('input[name="old_no_batch[]"]').val() || '').trim();
                if (`${kOld}||${bOld}` === key) {
                  const $q = $r.find('input[name="qty_new[]"]');
                  $q.val((parseInt($q.val() || '0', 10) + qty));
                  merged = true;
                  return false;
                }
              }
            });
            if (merged) {
              showSuccessToast('Jumlah ditambahkan ke item yang sama.');
              $('#jumlah_returEdit').val('');
              return;
            }

            $('#tableDetailReturEdit tbody tr').each(function() {
              const $r = $(this);
              const $k = $r.find('input[name="new_kode_barang[]"]');
              const $b = $r.find('input[name="new_no_batch[]"]');
              if ($k.length && `${($k.val()||'').trim()}||${($b.val()||'').trim()}` === key) {
                const $q = $r.find('input[name="new_jumlah_retur[]"]');
                $q.val((parseInt($q.val() || '0', 10) + qty));
                merged = true;
                return false;
              }
            });
            if (merged) {
              showSuccessToast('Jumlah digabung pada daftar baru.');
              $('#jumlah_returEdit').val('');
              return;
            }

            $('#tableDetailReturEdit tbody').append(`
              <tr class="table-primary">
                <td class="text-center">#</td>
                <td>
                  <strong>${kode}</strong>
                  <input type="hidden" name="new_kode_barang[]" value="${kode}">
                  <input type="hidden" name="new_no_batch[]" value="${nb}">
                </td>
                <td>${label}</td>
                <td class="text-end">0</td>
                <td><input type="number" min="1" step="1" class="form-control" name="new_jumlah_retur[]" value="${qty}"></td>
                <td class="text-center">
                  <button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusRowBaru(this)">
                    <i class="fa-solid fa-trash"></i>
                  </button>
                </td>
              </tr>`);
            renumberDetailRowsEdit();
            $('#jumlah_returEdit').val('');
          }

          $('#formEditRetur').off('submit').on('submit', function(e) {
            e.preventDefault();

            const id_retur = $('#id_returEdit').val();
            const tgl_ret = $('#tgl_returEdit').val();

            let invalid = false;
            $('#tableDetailReturEdit tbody input[name="qty_new[]"]').each(function() {
              const v = parseInt($(this).val() || '0', 10);
              if (isNaN(v) || v < 0) invalid = true;
            });
            $('#tableDetailReturEdit tbody input[name="new_jumlah_retur[]"]').each(function() {
              const v = parseInt($(this).val() || '0', 10);
              if (isNaN(v) || v <= 0) invalid = true;
            });
            if (invalid) return showErrorToast('Jumlah retur tidak valid');

            let overList = [];
            const seenKode = new Set();
            $('#tableDetailReturEdit tbody tr').each(function() {
              const $r = $(this);
              const kode = ($r.find('input[name="kode_barang_old[]"]').val() ||
                $r.find('input[name="new_kode_barang[]"]').val() || '').trim();
              if (!kode || seenKode.has(kode)) return;
              seenKode.add(kode);

              const stok = stokMapEdit[kode];
              if (typeof stok === 'number') {
                const planned = plannedQtyForKode(kode);
                if (planned > stok) overList.push({
                  kode,
                  planned,
                  stok
                });
              }
            });
            if (overList.length) {
              const msg = overList.map(o => `${o.kode}: ${o.planned} > stok ${o.stok}`).join('<br>');
              showErrorToast('Jumlah retur melebihi stok:<br>' + msg);
              return;
            }

            const formData = $(this).serializeArray();
            formData.push({
              name: 'id_returEdit',
              value: id_retur
            });
            formData.push({
              name: 'tgl_returEdit',
              value: tgl_ret
            });
            deletedDetailIds.forEach(id => formData.push({
              name: 'deleted_ids[]',
              value: id
            }));

            $('#btnEditRetur').prop('disabled', true).text('Memproses...');

            $.ajax({
              url: '<?= base_url("unit/retur/updateReturBarang") ?>',
              type: 'POST',
              dataType: 'json',
              data: formData,
              success: function(res) {
                if (res && res.status) {
                  showSuccessToast(res.message || 'Retur berhasil diperbarui');
                  $('#modalEditRetur').modal('hide');
                  $('#tableRiwayatRetur').DataTable().ajax.reload(null, false);
                } else {
                  showErrorToast(res?.message || 'Gagal memperbarui retur');
                }
              },
              error: function() {
                showErrorToast('Terjadi kesalahan pada server');
              },
              complete: function() {
                $('#btnEditRetur').prop('disabled', false).text('Perbaharui Retur');
              }
            });
          });


          function modalAddRetur() {
            $.ajax({
              url: '<?= base_url("unit/retur/cekReturUnit"); ?>',
              type: 'POST',
              dataType: 'json',
              success: function(res) {
                if (res && res.status) {
                  const info = res.latest ?
                    ` (Retur ID: ${res.latest.retur_id} • Tanggal Retur: ${res.latest.tgl_retur})` :
                    '';
                  showErrorToast((res.message || 'Ada retur yang belum selesai') + info);
                  return;
                }

                const today = new Date().toISOString().slice(0, 10);
                $('#tgl_retur').val(today);

                $('#tableDetailReturAdd tbody').empty();
                $('#modalAddRetur').modal('show');

                if (!$('#kode_barangAdd').data('select2')) {
                  $('#kode_barangAdd').select2({
                    width: '100%',
                    dropdownParent: $('#modalAddRetur'),
                    placeholder: 'Ketik nama atau kode barang',
                    ajax: {
                      url: '<?= base_url('unit/retur/searchBarangUnitbyIdUnit'); ?>',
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

                  $('#kode_barangAdd').on('select2:select', function(e) {
                    const kode_barang = e.params.data.id;
                    $.ajax({
                      url: '<?= site_url('unit/retur/cariStokBarangUnit'); ?>',
                      type: 'POST',
                      dataType: 'json',
                      data: {
                        kode_barang
                      },
                      success: function(data) {
                        const stok_unit = (data && data.length > 0) ? (parseInt(data[0].stok_unit || 0, 10)) : 0;
                        $('#stok_unitAdd').val(stok_unit);
                        $('#no_batchAdd').val(data[0]?.no_batch || '');
                      }
                    });
                  });
                }
              },
              error: function() {
                showErrorToast('Gagal memeriksa status retur. Coba lagi.');
              }
            });
          }

          function showWarningToast(msg) {
            if (window.toastr) toastr.warning(msg);
            else alert(msg);
          }

          function showSuccessToast(msg) {
            if (window.toastr) toastr.success(msg);
            else alert(msg);
          }

          function findRowByKode(kode) {
            let found = null;
            $('#tableDetailReturAdd tbody tr').each(function() {
              const kdNew = $(this).find('input[name="new_kode_barang[]"]').val();
              const kdExisting = $(this).find('input[name="kode_barang[]"]').val();
              if (kdNew === kode || kdExisting === kode) {
                found = $(this);
                return false;
              }
            });
            return found;
          }

          function renumberRows() {
            $('#tableDetailReturAdd tbody tr').each(function(i) {
              $(this).find('td:first').text(i + 1);
            });
          }

          function tambahBarangAdd() {
            const kode = $('#kode_barangAdd').val();
            const label = ($('#kode_barangAdd').select2('data')[0] || {}).text || '';
            const qty = parseInt($('#jumlah_returAdd').val() || '0', 10);
            const stokUnit = parseInt($('#stok_unitAdd').val() || '0', 10);
            const noBatch = $('#no_batchAdd').val();

            if (!kode) {
              showErrorToast('Pilih barang terlebih dahulu');
              return;
            }
            if (!qty || qty <= 0) {
              showErrorToast('Jumlah retur harus lebih dari 0');
              return;
            }

            if (stokUnit > 0 && qty > stokUnit) {
              showErrorToast('Jumlah retur melebihi stok unit');
              return;
            }

            const existingRow = findRowByKode(kode);
            if (existingRow) {
              const inputQty = existingRow.find('input[name="new_jumlah_retur[]"], input[name="jumlah_retur[]"]');
              inputQty.val(qty).focus();
              showErrorToast('Barang sudah ada di tabel. Jumlah diperbarui.');
              return;
            }

            const tbody = $('#tableDetailReturAdd tbody');
            const no = tbody.find('tr').length + 1;

            const row = `
                          <tr class="row-baru">
                            <td>${no}</td>
                            <td>
                              <strong>${kode}</strong>
                              <input type="hidden" name="new_kode_barang[]" value="${kode}">
                              <input type="hidden" name="new_no_batch[]" value="${noBatch}">
                            </td>
                            <td>${label}</td>
                            <td style="max-width:160px">
                              <input type="number" name="new_jumlah_retur[]" class="form-control" value="${qty}" min="1" step="1">
                            </td>
                            <td>
                              <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-secondary" title="Hapus" onclick="batalkanBaru(this)">
                                  <i class="fa-solid fa-trash"></i>
                                </button>
                              </div>
                            </td>
                          </tr>`;

            tbody.append(row);
            if (typeof showSuccessToast === 'function') showSuccessToast('Barang ditambahkan');

            $('#kode_barangAdd').val(null).trigger('change');
            $('#jumlah_returAdd').val('');
            $('#stok_unitAdd').val('');
          }

          function batalkanBaru(btn) {
            $(btn).closest('tr').fadeOut(120, function() {
              $(this).remove();
              renumberRows();
            });
          }

          $(document).on('input', 'input[name="new_jumlah_retur[]"], input[name="jumlah_retur[]"]', function() {
            let v = parseInt($(this).val() || '0', 10);
            if (!v || v < 1) v = 1;
            $(this).val(v);
          });

          $('#formAddRetur').on('submit', function(e) {
            e.preventDefault();

            const tgl_retur = $('#tgl_retur').val();
            const rows = [];
            $('#tableDetailReturAdd tbody tr').each(function() {
              const kode = $(this).find('input[name="new_kode_barang[]"], input[name="kode_barang[]"]').val();
              const noBatch = $(this).find('input[name="new_no_batch[]"], input[name="no_batch[]"]').val();
              const qty = parseInt($(this).find('input[name="new_jumlah_retur[]"], input[name="jumlah_retur[]"]').val() || '0', 10);
              if (kode && noBatch && qty > 0) rows.push({
                kode_barang: kode,
                no_batch: noBatch,
                jumlah_retur: qty
              });
            });

            if (!rows.length) {
              showErrorToast('Tambahkan barang dahulu');
              return;
            }

            $.ajax({
              url: '<?= base_url('unit/retur/addRetur'); ?>',
              method: 'POST',
              dataType: 'json',
              data: {
                tgl_retur: tgl_retur,
                items: JSON.stringify(rows)
                // '<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>'
              },
              beforeSend: function() {
                $('#btnAddRetur').prop('disabled', true).text('Memproses...');
              },
              complete: function() {
                $('#btnAddRetur').prop('disabled', false).text('Ajukan Retur');
              },
              success: function(res) {
                if (res && res.status === 'ok') {
                  showSuccessToast(res.message || 'Retur diajukan');
                  $('#modalAddRetur').modal('hide');
                  $('#tableRiwayatRetur').DataTable().ajax.reload();
                } else {
                  showErrorToast(res.message || 'Gagal mengajukan retur');
                }
              },
              error: function(xhr) {
                showErrorToast('Terjadi kesalahan jaringan/server');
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