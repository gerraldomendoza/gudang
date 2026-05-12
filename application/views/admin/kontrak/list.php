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
              <h5 class="card-header">Panel Kontrak</h5>
              <div class="card-body">
                <div class="demo-inline-spacing">

                  <?php if ($this->session->userdata('level') == 'PPK' || $this->session->userdata('level') == 'Super Admin') : ?>
                    <a href="<?php echo base_url('kontrak/create') ?>" class="btn btn-success">Tambah Kontrak</a>
                    <a href="<?php echo base_url('kontrak/adendum') ?>" class="btn btn-warning">Lihat Kontrak Adendum</a>
                  <?php endif; ?>
                  <!-- <a href="<?php echo base_url('kontrak/listRetur') ?>" class="btn btn-warning">Lihat Retur</a> -->
                  <?php if ($this->session->userdata('level') == 'TPHP' || $this->session->userdata('level') == 'Super Admin' || $this->session->userdata('level') == 'PPK') : ?>
                    <a href="<?php echo base_url('kontrak/tableKontrakMasuk') ?>" class="btn btn-secondary">Lihat Faktur Barang Masuk</a>
                  <?php endif; ?>
                </div>
                <div class="demo-inline-spacing">
                  <a href="<?php echo base_url('laporan/penerimaan') ?>" class="btn btn-primary">Cetak Laporan Penerimaan</a>
                </div>
                <div class="demo-inline-spacing">
                  <a href="<?php echo base_url('laporan/penerimaanPertanggal') ?>" class="btn btn-primary">Cetak Laporan Penerimaan per Tanggal</a>
                </div>
              </div>
            </div>

            <div class="card">
              <h5 class="card-header">Data Kontrak</h5>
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
              <div class="table-responsive text" id="kontrakTable">
                <table class="table table-hover">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Status</th>
                      <th>No Kontrak</th>
                      <th>No Faktur</th>
                      <th>Tgl Faktur</th>
                      <th>Masa Kontrak</th>
                      <th>Brg Dikontrak</th>
                      <th>Brg Diterima</th>
                    </tr>
                  </thead>
                  <tbody>

                  </tbody>
                </table>
                <div class="pagination-links">
                  <?php echo $links; ?>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="modal fade" id="modalAddTermin" tabindex="-1" aria-labelledby="modalAddTerminLabel" aria-hidden="true">
          <div class="modal-dialog modal-xl">
            <div class="modal-content">
              <form id="formAddTermin" enctype="multipart/form-data" method="post">
                <div class="modal-header">
                  <h5 class="modal-title" id="modalAddTerminLabel">Tentukan Jumlah Termin<td for="smallInput" class="form-label">
                  </h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="row g-2">
                    <div class="col-md-12">
                      <label class="form-label" for="no_kontrak">No Kontrak</label>
                      <input type="text" class="form-control" id="no_kontrak" name="no_kontrak" readonly>
                      <input type="text" class="form-control" id="no_faktur" name="no_faktur" hidden>
                      <input type="text" class="form-control" id="id_kontrak" name="id_kontrak" hidden>
                    </div>
                    <div class="col-md-12">
                      <label class="form-label" for="jml_termin">Jumlah Termin</label>
                      <input type="number" class="form-control" id="jml_termin" name="jml_termin">
                    </div>
                    <div class="col-md-12">
                      <label class="form-label" for="jml_termin">Keterangan</label>
                      <textarea type="text" class="form-control" id="keterangan" name="keterangan" rows="3"></textarea>
                    </div>
                    <table id="tblBarangKontrak" style="display: none;">
                      <tbody></tbody>
                    </table>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success">Simpan</button>
                  <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                </div>
              </form>
            </div>
          </div>
        </div>


        <div class="modal fade" id="modalEditKontrak" tabindex="-1" aria-labelledby="modalEditKontrakLabel" aria-hidden="true">
          <div class="modal-dialog modal-xl">
            <div class="modal-content">
              <form id="formEditKontrak" enctype="multipart/form-data" method="post">
                <div class="modal-header">
                  <h5 class="modal-title" id="modalEditKontrakLabel"></h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label class="form-label" for="no_kontrak" id="no_kontrakEditLabel"></label>
                      <input type="hidden" class="form-control" id="modeEdit" name="modeEdit">
                      <input type="hidden" class="form-control" id="idEditKontrak" name="idEditKontrak">
                      <input type="hidden" class="form-control" id="no_kontrak_old" name="no_kontrak_old">
                      <input type="hidden" class="form-control" id="no_fakturEditKontrak" name="no_fakturEditKontrak">
                      <input type="text" class="form-control" id="no_kontrakEditKontrak" name="no_kontrakEditKontrak">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="kode_anggaran">Kode Anggaran</label>
                      <input type="text" class="form-control" id="kode_anggaranEditKontrak" name="kode_anggaranEditKontrak">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="tgl_awal_kontrak">Tanggal Awal Kontrak</label>
                      <input type="date" class="form-control" id="tgl_awal_kontrakEditKontrak" name="tgl_awal_kontrakEditKontrak">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="tgl_akhir_kontrak">Tanggal Akhir Kontrak</label>
                      <input type="date" class="form-control" id="tgl_akhir_kontrakEditKontrak" name="tgl_akhir_kontrakEditKontrak">
                    </div>
                  </div>

                  <!-- Baris input pemasok & barang -->
                  <div class="row g-3 align-items-end mt-1">
                    <div class="col-12 col-md-6">
                      <label class="form-label" for="id_supplier">Supplier</label>
                      <select class="form-select w-100" id="id_supplierEditKontrak" name="id_supplierEditKontrak"></select>
                    </div>
                    <div class="col-12 col-md-4">
                      <label class="form-label" for="kode_barang">Pilih Barang</label>
                      <select class="form-select w-100" id="kode_barangEditKontrak" name="kode_barangEditKontrak"></select>
                    </div>
                    <div class="col-12 col-md-2">
                      <div class="d-grid d-md-flex gap-2">
                        <button type="button" class="btn btn-primary w-100" id="btnTambah" onclick="tambahBarang()">Tambah</button>
                      </div>
                    </div>
                  </div>

                  <!-- Tabel detail -->
                  <div class="row mt-3">
                    <div class="col-12">
                      <div class="table-responsive text-wrap">
                        <table id="tableDetailKontrak" class="table table-hover table-bordered align-middle">
                          <thead class="table-light">
                            <tr>
                              <th style="width:60px">No</th>
                              <th style="width:140px">Kode Barang</th>
                              <th>Nama Barang</th>
                              <th style="width:140px">Harga Sebelum PPN</th>
                              <th style="width:140px">Harga Setelah PPN</th>
                              <th style="width:140px">Qty Saat Ini</th>
                              <th style="width:160px">Ubah Qty</th>
                              <th style="width:140px">Subtotal</th>
                              <th style="width:100px">Aksi</th>
                            </tr>
                          </thead>
                          <tbody></tbody>
                          <tfoot>
                            <tr>
                              <th colspan="6" class="text-end">Total</th>
                              <th id="grandTotal">0</th>
                              <th></th>
                            </tr>
                          </tfoot>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="modal-footer">
                  <button type="submit" class="btn btn-success" id="btnEditKontrak"></button>
                  <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <div class="modal fade" id="modalViewKontrak" tabindex="-1" aria-labelledby="modalViewKontrakLabel" aria-hidden="true">
          <div class="modal-dialog modal-xl">
            <div class="modal-content">
              <form id="formViewKontrak" enctype="multipart/form-data" method="post">
                <div class="modal-header">
                  <h5 class="modal-title" id="modalViewKontrakLabel">Detail Kontrak</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label class="form-label" for="no_kontrak">No Kontrak</label>
                      <input type="hidden" class="form-control" id="idViewKontrak" name="idViewKontrak">
                      <input type="hidden" class="form-control" id="no_fakturViewKontrak" name="no_fakturViewKontrak">
                      <input type="text" class="form-control" id="no_kontrakViewKontrak" name="no_kontrakViewKontrak" readonly>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="kode_anggaran">Kode Anggaran</label>
                      <input type="text" class="form-control" id="kode_anggaranViewKontrak" name="kode_anggaranViewKontrak" readonly>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="tgl_awal_kontrak">Tanggal Awal Kontrak</label>
                      <input type="date" class="form-control" id="tgl_awal_kontrakViewKontrak" name="tgl_awal_kontrakViewKontrak" readonly>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="tgl_akhir_kontrak">Tanggal Akhir Kontrak</label>
                      <input type="date" class="form-control" id="tgl_akhir_kontrakViewKontrak" name="tgl_akhir_kontrakViewKontrak" readonly>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="tgl_akhir_kontrak">Supplier</label>
                      <input type="text" class="form-control" id="nama_supplierViewKontrak" name="nama_supplierViewKontrak" readonly>
                    </div>
                  </div>

                  <!-- Tabel detail -->
                  <div class="row mt-3">
                    <div class="col-12">
                      <div class="table-responsive text-wrap">
                        <table id="tableDetailKontrakView" class="table table-hover table-bordered align-middle">
                          <thead class="table-light">
                            <tr>
                              <th style="width:60px">No</th>
                              <th style="width:130px">Kode Barang</th>
                              <th>Nama Barang</th>
                              <th style="width:130px">Harga Sebelum PPN</th>
                              <th style="width:130px">Harga Setelah PPN</th>
                              <th style="width:130px">Jumlah Barang dikontrak</th>
                              <th style="width:130px">Subtotal</th>
                            </tr>
                          </thead>
                          <tbody></tbody>
                          <tfoot>
                            <tr>
                              <th colspan="5" class="text-end">Total</th>
                              <th id="grandTotalView">0</th>
                            </tr>
                          </tfoot>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <div class="modal fade" id="modalEditTermin" tabindex="-1" aria-labelledby="modalEditTerminLabel" aria-hidden="true">
          <div class="modal-dialog modal-xl">
            <div class="modal-content">
              <form id="formEditTermin" enctype="multipart/form-data" method="post">
                <div class="modal-header">
                  <h5 class="modal-title" id="modalEditTerminLabel">Perbaharui Jumlah Termin<td for="smallInput" class="form-label">
                  </h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="row g-2">
                    <div class="col-md-12">
                      <label class="form-label" for="no_kontrak">No Kontrak</label>
                      <input type="text" class="form-control" id="no_kontrakEdit" name="no_kontrakEdit" readonly>
                      <input type="text" class="form-control" id="no_fakturEdit" name="no_fakturEdit" hidden>
                      <input type="text" class="form-control" id="id_kontrakEdit" name="id_kontrakEdit" hidden>
                      <input type="text" class="form-control" id="id_terminEdit" name="id_terminEdit" hidden>
                    </div>
                    <div class="col-md-12">
                      <label class="form-label" for="jml_termin">Jumlah Termin</label>
                      <input type="number" class="form-control" id="jml_terminEdit" name="jml_terminEdit">
                    </div>
                    <div class="col-md-12">
                      <label class="form-label" for="jml_termin">Keterangan</label>
                      <textarea type="text" class="form-control" id="keteranganEdit" name="keteranganEdit" rows="3"></textarea>
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success">Update</button>
                  <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <div class="modal fade" id="modalKonfirmKirim" tabindex="-1" aria-labelledby="modalKonfirmKirimLabel" aria-hidden="true">
          <div class="modal-dialog modal-md">
            <div class="modal-content">
              <form id="formKonfirmKirim" enctype="multipart/form-data" method="post">
                <div class="modal-header">
                  <h3 class="modal-title" id="modalKonfirmKirimLabel"><i class="fa-solid fa-triangle-exclamation"></i> Perhatian!!
                    <td for="smallInput" class="form-label">
                  </h3>
                </div>
                <div class="modal-body">
                  <h4><strong style="color: red;">Pastikan termin kontrak sudah sesuai.</strong></h4></br></br>
                  <h5><strong>Apakah Anda ingin melanjutkan mengirim kontrak dengan nomor <strong style="color: red;"><span id="no_kontrak_span" nama="no_kontrak_span"> </span></strong> ke TPHP?</strong></h5>
                  <input type="text" class="form-control" id="no_faktur_kirim" name="no_faktur_kirim" hidden>
                  <input type="text" class="form-control" id="no_kontrak_kirim" name="no_kontrak_kirim" hidden>
                  <input type="text" class="form-control" id="id_kontrak_kirim" name="id_kontrak_kirim" hidden>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success">Kirim</button>
                  <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <div class="modal fade" id="modalAddAdendum" tabindex="-1" aria-labelledby="modalAddAdendumLabel" aria-hidden="true">
          <div class="modal-dialog modal-md">
            <div class="modal-content">
              <form id="formAddAdendum" enctype="multipart/form-data" method="post">
                <div class="modal-header">
                  <h5 class="modal-title" id="modalAddAdendumLabel">Buat Adendum</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                  <div class="row g-3">
                    <div class="col-md-12">
                      <label for="no_kontrakAdendum" class="form-label">Nomor Kontrak</label>
                      <input type="hidden" id="id_kontrakAdendum" name="id_kontrakAdendum" />
                      <input type="text" class="form-control" id="no_kontrakAdendum" name="no_kontrakAdendum" />
                    </div>

                    <div class="col-md-12">
                      <label for="instalasiAdd" class="form-label">Nomor Adendum Kontrak</label>
                      <input type="text" class="form-control" id="no_adendum" name="no_adendum" placeholder="Nomor Adendum" />
                    </div>

                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success" id="btnAddAdendum">Simpan</button>
                  <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <div class="modal fade" id="modalRiwayatAdendum" tabindex="-1" aria-labelledby="modalRiwayatAdendumLabel" aria-hidden="true">
          <div class="modal-dialog modal-xl">
            <div class="modal-content">
              <form id="formRiwayatAdendum" enctype="multipart/form-data" method="post">
                <div class="modal-header">
                  <h5 class="modal-title" id="modalRiwayatAdendumLabel">List Riwayat Adendum</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                  <div class="row mt-3">
                    <div class="col-12">
                      <div class="table-responsive text-wrap">
                        <table id="tableRiwayatAdendum" class="table table-hover table-bordered align-middle">
                          <thead class="table-light">
                            <tr>
                              <th style="width:60px">No</th>
                              <th style="width:130px">Nomor Adendum</th>
                              <th style="width:130px">Nomor Kontrak Lama</th>
                              <th style="width:130px">Masa Kontrak</th>
                              <th style="width:130px">Jumlah Termin</th>
                              <th style="width:130px">Created at</th>
                            </tr>
                          </thead>
                          <tbody></tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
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
          document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
            tooltipTriggerList.forEach(function(tooltipTriggerEl) {
              new bootstrap.Tooltip(tooltipTriggerEl);
            });
          });
          $(document).ready(function() {
            function loadTable(pageUrl = null) {
              var search = $('#search').val();
              var url = pageUrl ? pageUrl : '<?php echo base_url('kontrak/index'); ?>';
              $.ajax({
                url: url,
                data: {
                  search: search
                },
                success: function(response) {
                  $('#kontrakTable').html(response);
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


            // $('#formEditKontrak').on('submit', function(e) {
            //   e.preventDefault();
            //   var mode = $('#modeEdit').val();
            //   if (mode === '1') {
            //     // EDIT KONTRAK BIASA
            //     const seen = new Set();
            //     let dupKode = null;
            //     $('#tableDetailKontrak tbody tr').each(function() {
            //       const k = $(this).data('kode');
            //       if (!k) return;
            //       if (seen.has(k)) {
            //         dupKode = k;
            //         return false;
            //       }
            //       seen.add(k);
            //     });
            //     if (dupKode) {
            //       toastWarn('Terdapat barang ganda: ' + dupKode + '.');
            //       return;
            //     }

            //     $('#removedContainer').remove();
            //     const $rc = $('<div id="removedContainer"></div>');
            //     removedDetailIds.forEach(id => $rc.append(`<input type="hidden" name="delete_detail[]" value="${id}">`));
            //     $(this).append($rc);

            //     $.ajax({
            //       url: '<?= base_url("kontrak/updateKontrak"); ?>',
            //       type: 'POST',
            //       dataType: 'json',
            //       data: $(this).serialize(),
            //       success: function(res) {
            //         if (res && res.status) {
            //           toastOK('Kontrak berhasil diperbarui');
            //           $('#modalEditKontrak').modal('hide');
            //           loadTable();
            //         } else {
            //           toastErr(res && res.message ? res.message : 'Gagal memperbarui kontrak');
            //         }
            //       },
            //       error: function() {
            //         toastErr('Koneksi gagal');
            //       }
            //     });
            //   } else {
            //     // EDIT ADENDUM
            //     const seen = new Set();
            //     let dupKode = null;
            //     $('#tableDetailKontrak tbody tr').each(function() {
            //       const k = $(this).data('kode');
            //       if (!k) return;
            //       if (seen.has(k)) {
            //         dupKode = k;
            //         return false;
            //       }
            //       seen.add(k);
            //     });
            //     if (dupKode) {
            //       toastWarn('Terdapat barang ganda: ' + dupKode + '.');
            //       return;
            //     }
            //     // inject removed ids as hidden inputs
            //     $('#removedContainer').remove();
            //     const $rc = $('<div id="removedContainer"></div>');
            //     removedDetailIds.forEach(id => $rc.append(`<input type="hidden" name="delete_detail[]" value="${id}">`));
            //     $(this).append($rc);

            //     $.ajax({
            //       url: '<?= base_url("kontrak/updateKontrakAdendum"); ?>',
            //       type: 'POST',
            //       dataType: 'json',
            //       data: $(this).serialize(),
            //       success: function(res) {
            //         if (res && res.status) {
            //           toastOK('Kontrak berhasil diperbarui');
            //           $('#modalEditKontrak').modal('hide');
            //           loadTable();
            //         } else {
            //           toastErr(res && res.message ? res.message : 'Gagal memperbarui kontrak');
            //         }
            //       },
            //       error: function() {
            //         toastErr('Koneksi gagal');
            //       }
            //     });
            //   }
            // });

            $('#formEditKontrak').on('submit', function(e) {
              e.preventDefault();

              const $btn = $('#btnEditKontrak');
              $btn.prop('disabled', true).text('Memproses...');

              const seen = new Set();
              let dupKode = null;
              $('#tableDetailKontrak tbody tr').each(function() {
                const k = $(this).data('kode');
                if (!k) return;
                if (seen.has(k)) {
                  dupKode = k;
                  return false;
                }
                seen.add(k);
              });
              if (dupKode) {
                toastWarn('Terdapat barang ganda: ' + dupKode + '.');
                return;
              }

              $('#removedContainer').remove();
              const $rc = $('<div id="removedContainer"></div>');

              removedDetailIds.forEach(id => {
                $rc.append(`<input type="hidden" name="delete_detail[]" value="${id}">`);
              });

              if ($('#modeEdit').val() === '2') {
                const uniqKodes = Array.from(new Set(removedDetailKodes));
                uniqKodes.forEach(kd => {
                  $rc.append(`<input type="hidden" name="delete_kode_barang[]" value="${kd}">`);
                });
              }

              $('#formEditKontrak').append($rc);

              $.ajax({
                url: '<?= base_url("kontrak/saveEdit"); ?>',
                type: 'POST',
                dataType: 'json',
                data: $(this).serialize(),
                success: function(res) {
                  if (res && res.status) {
                    toastOK(res.message || 'Tersimpan.');
                    $('#modalEditKontrak').modal('hide');
                    loadTable();
                  } else {
                    toastErr(res && res.message ? res.message : 'Gagal menyimpan.');
                  }
                },
                error: function() {
                  toastErr('Koneksi gagal');
                },
                complete: function() {
                  $btn.prop('disabled', false).text('Simpan');
                }
              });
            });

            $('#formAddTermin').on('submit', function(e) {
              e.preventDefault();
              var data_barang = [];

              $('#tblBarangKontrak tbody tr').each(function() {
                var row = {
                  kode_barang: $(this).find('.kode_barang').text(),
                  nama_barang: $(this).find('.nama_barang').text(),
                  jml_brg_kontrak: $(this).find('.jml_kontrak').text(),
                  harga: $(this).find('.harga').data('harga')
                };
                data_barang.push(row);
              });
              let formData = $(this).serializeArray();
              formData.push({
                name: 'data_barang',
                value: JSON.stringify(data_barang)
              });
              $.ajax({
                url: '<?= base_url("kontrak/simpan_termin") ?>',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                  if (response.status === true) {
                    $('#modalAddTermin').modal('hide');
                    loadTable();
                    showSuccessToast('Data berhasil disimpan');
                  } else {
                    showErrorToast('Gagal menyimpan data: ' + response.message);
                  }
                },
                error: function() {
                  showErrorToast('Terjadi kesalahan saat mengirim data.');
                }
              });
            });

            $('#formEditTermin').on('submit', function(e) {
              e.preventDefault();

              $.ajax({
                url: '<?= base_url("kontrak/update_termin") ?>',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                  if (response.status === true) {
                    $('#modalEditTermin').modal('hide');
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

            $('#formKonfirmKirim').on('submit', function(e) {
              e.preventDefault();

              $.ajax({
                url: '<?= base_url("kontrak/kirim_tphp") ?>',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                  if (response.status === true) {
                    $('#modalKonfirmKirim').modal('hide');
                    loadTable();
                    showSuccessToast('Kontrak berhasil dikirim ke TPHP');
                  } else {
                    showErrorToast('Gagal mengirim kontrak: ' + response.message);
                  }
                },
                error: function() {
                  showErrorToast('Terjadi kesalahan saat memproses data.');
                }
              });
            });

            $('#formAddAdendum').on('submit', function(e) {
              e.preventDefault();

              const $btn = $('#btnAddAdendum');
              $btn.prop('disabled', true).text('Menyimpan...');

              $.ajax({
                url: '<?= base_url("kontrak/addAdendum") ?>',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                  if (response.status === true) {
                    $('#modalAddAdendum').modal('hide');
                    if (typeof loadTable === 'function') loadTable();
                    showSuccessToast(response.message || 'Data Adendum berhasil disimpan');
                  } else {
                    showErrorToast('Gagal menyimpan Adendum: ' + (response.message || 'Unknown error'));
                  }
                },
                error: function(xhr) {
                  showErrorToast('Terjadi kesalahan saat memproses data. ' + (xhr.statusText || ''));
                },
                complete: function() {
                  $btn.prop('disabled', false).text('Simpan');
                }
              });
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

          let removedDetailIds = [];
          let removedDetailKodes = [];

          function toastOK(t) {
            if (typeof showSuccessToast === 'function') showSuccessToast(t);
          }

          function toastWarn(t) {
            if (typeof showWarningToast === 'function') showWarningToast(t);
          }

          function toastErr(t) {
            if (typeof showErrorToast === 'function') showErrorToast(t);
          }

          function renumberRows() {
            $('#tableDetailKontrak tbody tr').each(function(i) {
              $(this).find('td:first').text(i + 1);
            });
          }

          function formatMoney(n) {
            const x = parseFloat(n || 0);
            return x.toLocaleString('id-ID', {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2
            });
          }

          function recalcRow($tr) {

            let dpp = parseFloat($tr.find('.inp-harga-dpp').val()) || 0;
            let qty = parseInt($tr.find('.inp-qty').val() || '0', 10) || 0;

            let tarif = 0.11;

            let ppn = dpp * tarif;
            let harga_final = dpp + ppn;

            harga_final = Math.round(harga_final);

            $tr.find('.inp-harga-final').val(harga_final);

            let subtotal = harga_final * qty;

            $tr.find('.cell-subtotal').text(formatMoney(subtotal));

            recalcGrandTotal();
          }

          function recalcGrandTotal() {
            let total = 0;
            $('#tableDetailKontrak tbody tr').each(function() {
              const t = ($(this).find('.cell-subtotal').text() || '0').replace(/\./g, '').replace(',', '.');
              total += parseFloat(t) || 0;
            });
            $('#grandTotal').text(formatMoney(total));
          }

          function recalcRowView($tr) {
            const harga = parseFloat(($tr.find('.inp-harga').val() || '0').replace(',', '.'));
            const qty = parseInt($tr.find('.inp-qty').val() || '0', 10);
            const sub = (isNaN(harga) ? 0 : harga) * (isNaN(qty) ? 0 : qty);
            $tr.find('.cell-subtotal').text(formatMoney(sub));
            recalcGrandTotalView();
          }

          function recalcGrandTotalView() {
            let total = 0;
            // ganti '#tableDetailKontrak' -> '#tableDetailKontrakView'
            $('#tableDetailKontrakView tbody tr').each(function() {
              const t = ($(this).find('.cell-subtotal').text() || '0')
                .replace(/\./g, '') // hilangkan pemisah ribuan
                .replace(',', '.'); // ubah koma jadi titik desimal
              total += parseFloat(t) || 0;
            });
            $('#grandTotalView').text(formatMoney(total));
          }

          function initSelect2Kontrak() {
            // supplier
            const $sup = $('#id_supplierEditKontrak');
            if ($sup.data('select2')) $sup.select2('destroy');
            $sup.val(null).select2({
              width: '100%',
              dropdownParent: $('#modalEditKontrak'),
              placeholder: 'Pilih supplier',
              minimumInputLength: 2,
              ajax: {
                url: '<?= base_url("kontrak/search_supplier"); ?>',
                dataType: 'json',
                delay: 250,
                data: params => ({
                  q: params.term
                }),
                processResults: d => ({
                  results: d.results
                }),
                cache: true
              }
            });

            // barang
            const $brg = $('#kode_barangEditKontrak');
            if ($brg.data('select2')) $brg.select2('destroy');
            $brg.val(null).select2({
              width: '100%',
              dropdownParent: $('#modalEditKontrak'),
              placeholder: 'Ketik nama/kode barang',
              minimumInputLength: 2,
              ajax: {
                url: '<?= base_url("kontrak/search_barang"); ?>',
                dataType: 'json',
                delay: 250,
                data: params => ({
                  q: params.term
                }),
                processResults: d => ({
                  results: d.results
                }),
                cache: true
              }
            });
          }

          function normalizeKode(k) {
            return String(k || '').trim().toUpperCase();
          }

          function findRowByKodeKontrak(kodeNorm) {
            let $found = null;
            $('#tableDetailKontrak tbody tr').each(function() {
              let k = $(this).data('kode');
              if (!k) {
                k = $(this).find('input[name="new_kode_barang[]"]').val() ||
                  $(this).find('input[name="exist_kode_barang[]"]').val() ||
                  $(this).find('td:eq(1) strong').text();
              }
              if (normalizeKode(k) === kodeNorm) {
                $found = $(this);
                return false;
              }
            });
            return $found;
          }

          function highlightRow($row) {
            if (!$row || !$row.length) return;
            $row.addClass('table-warning');
            setTimeout(() => $row.removeClass('table-warning'), 800);
            ($row.find('.inp-qty')[0] || $row[0])?.focus();
          }

          function tambahBarang() {
            const $el = $('#kode_barangEditKontrak');
            const data = $el.data('select2') ? ($el.select2('data') || []) : [];
            const sel = data.length ? data[0] : null;

            if (!sel || !sel.id) {
              toastWarn('Pilih barang dulu.');
              return;
            }

            const kode = sel.id;
            const nama = sel.text || '';
            const kodeNorm = normalizeKode(kode);

            const $exists = findRowByKodeKontrak(kodeNorm);
            if ($exists) {
              toastWarn('Barang sudah ada di daftar kontrak. Ubah jumlah/harga pada baris tersebut.');
              highlightRow($exists);
              return;
            }

            const $tb = $('#tableDetailKontrak tbody');
            const tr = `
                        <tr data-kode="${kodeNorm}" data-type="new">
                          <td></td>
                          <td>
                            <strong>${kode}</strong>
                            <input type="hidden" name="new_kode_barang[]" value="${kode}">
                          </td>
                          <td>${nama}</td>
                          <td><input type="number" class="form-control form-control-sm inp-harga" name="new_harga[]" min="0" step="0.01" value="0.00"></td>
                          <td>0</td>
                          <td><input type="number" class="form-control form-control-sm inp-qty" name="new_qty[]" min="1" step="1" value="1"></td>
                          <td class="cell-subtotal">0,00</td>
                          <td><button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusBaris(this)"><i class="fa-solid fa-trash"></i></button></td>
                        </tr>`;
            $tb.append(tr);

            renumberRows();
            recalcRow($tb.find('tr').last());

            $el.val(null).trigger('change');
          }


          function hapusBaris(btn) {
            const $tr = $(btn).closest('tr');
            const type = $tr.data('type');
            const idd = parseInt($tr.data('id'), 10);
            const kode = String($tr.data('kode') || '').trim();
            const mode = $('#modeEdit').val(); // '1' = kontrak, '2' = adendum

            if (type === 'existing' && !isNaN(idd)) {
              if (removedDetailIds.indexOf(idd) === -1) removedDetailIds.push(idd);
            }

            if (mode === '2' && kode !== '') {
              if (removedDetailKodes.indexOf(kode) === -1) removedDetailKodes.push(kode);
            }

            $tr.fadeOut(120, function() {
              $(this).remove();
              renumberRows();
              recalcGrandTotal();
            });
          }

          function editKontrak(id, mode) {
            if (mode === '1') {
              removedDetailIds = [];
              $('#tableDetailKontrak tbody').empty();
              $('#formEditKontrak')[0].reset();

              $.ajax({
                url: '<?= base_url("kontrak/getEditKontrak"); ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                  id: id
                },
                success: function(resp) {
                  if (!resp || !resp.header) {
                    toastErr('Data tidak ditemukan');
                    return;
                  }

                  $('#modalEditKontrakLabel').text('Edit Kontrak');
                  $('#no_kontrakEditLabel').text('Nomor Kontrak');
                  $('#btnEditKontrak').text('Perbaharui Kontrak');
                  $('#idEditKontrak').val(resp.header.id);
                  $('#modeEdit').val('1');
                  $('#no_kontrakEditKontrak').val(resp.header.no_kontrak);
                  $('#no_kontrak_old').val(resp.header.no_kontrak);
                  $('#no_fakturEditKontrak').val(resp.header.no_faktur || '');
                  $('#kode_anggaranEditKontrak').val(resp.header.kode_anggaran || '');
                  $('#tgl_awal_kontrakEditKontrak').val(resp.header.tgl_kontrak_awal || '');
                  $('#tgl_akhir_kontrakEditKontrak').val(resp.header.tgl_kontrak_akhir || '');

                  // supplier (Select2) – set initial selection
                  initSelect2Kontrak();
                  if (resp.header.id_supplier && resp.header.nama_supplier) {
                    const option = new Option(resp.header.nama_supplier, resp.header.id_supplier, true, true);
                    $('#id_supplierEditKontrak').append(option).trigger('change');
                  }

                  // render detail
                  const $tb = $('#tableDetailKontrak tbody');
                  (resp.details || []).forEach(function(it, idx) {
                    const row = `
                              <tr data-type="existing" data-id="${it.id}" data-kode="${it.kode_barang}">
                                <td>${idx+1}</td>
                                <td><strong>${it.kode_barang}</strong>
                                  <input type="hidden" name="id_detail[]" value="${it.id}">
                                  <input type="hidden" name="jml_terima[]" value="${it.jml_brg_terima || 0}">
                                  <input type="hidden" name="exist_kode_barang[]" value="${it.kode_barang}">
                                </td>
                                <td>${it.nama_barang || ''}</td>
                                <td>
                                  <input type="number" 
                                        class="form-control form-control-sm inp-harga-dpp" 
                                        name="harga_dpp[]" 
                                        value="${parseInt(it.harga_dpp || 0)}"
                                </td>

                                <td>                                  
                                  <input type="number" 
                                        class="form-control form-control-sm inp-harga-final" 
                                        name="harga[]" 
                                        value="${parseInt(it.harga || 0)}" 
                                        readonly>
                                </td>
                                <td>${it.jml_brg_kontrak || 0}</td>
                                <td>
                                  <input type="number" class="form-control form-control-sm inp-qty" name="qty[]" min="0" step="1" value="${it.jml_brg_kontrak || 0}">
                                </td>
                                <td class="cell-subtotal">0,00</td>
                                <td>
                                  <button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusBaris(this)">
                                    <i class="fa-solid fa-trash"></i>
                                  </button>
                                </td>
                              </tr>`;
                    $tb.append(row);
                  });

                  $('#tableDetailKontrak tbody tr').each(function() {
                    recalcRow($(this));
                  });

                  $('#tableDetailKontrak').off('input.recalc').on('input.recalc', '.inp-harga-dpp, .inp-qty', function() {
                    recalcRow($(this).closest('tr'));
                  });

                  $('#modalEditKontrak').modal('show');
                },
                error: function() {
                  toastErr('Koneksi gagal');
                }
              });
            } else {

              removedDetailIds = [];
              $('#tableDetailKontrak tbody').empty();
              $('#formEditKontrak')[0].reset();

              $.ajax({
                url: '<?= base_url("kontrak/getEditKontrak"); ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                  id: id
                },
                success: function(resp) {
                  if (!resp || !resp.header) {
                    toastErr('Data tidak ditemukan');
                    return;
                  }

                  $('#modalEditKontrakLabel').text('Edit Adendum Kontrak');
                  $('#no_kontrakEditLabel').text('Nomor Adendum Kontrak');
                  $('#btnEditKontrak').text('Simpan Adendum');
                  $('#modeEdit').val('2');
                  $('#idEditKontrak').val(resp.header.id);
                  $('#no_kontrakEditKontrak').val(resp.header.no_kontrak);
                  $('#no_kontrak_old').val(resp.header.no_kontrak);
                  $('#no_fakturEditKontrak').val(resp.header.no_faktur || '');
                  $('#kode_anggaranEditKontrak').val(resp.header.kode_anggaran || '');
                  $('#tgl_awal_kontrakEditKontrak').val(resp.header.tgl_kontrak_awal || '');
                  $('#tgl_akhir_kontrakEditKontrak').val(resp.header.tgl_kontrak_akhir || '');

                  // supplier (Select2) – set initial selection
                  initSelect2Kontrak();
                  if (resp.header.id_supplier && resp.header.nama_supplier) {
                    const option = new Option(resp.header.nama_supplier, resp.header.id_supplier, true, true);
                    $('#id_supplierEditKontrak').append(option).trigger('change');
                  }

                  // render detail
                  const $tb = $('#tableDetailKontrak tbody');
                  (resp.details || []).forEach(function(it, idx) {
                    const row = `
                              <tr data-type="existing" data-id="${it.id}" data-kode="${it.kode_barang}">
                                <td>${idx+1}</td>
                                <td><strong>${it.kode_barang}</strong>
                                  <input type="hidden" name="id_detail[]" value="${it.id}">
                                  <input type="hidden" name="jml_terima[]" value="${it.jml_brg_terima || 0}">
                                  <input type="hidden" name="exist_kode_barang[]" value="${it.kode_barang}">
                                </td>
                                <td>${it.nama_barang || ''}</td>
                                <td>
                                  <input type="number" 
                                        class="form-control form-control-sm inp-harga-dpp" 
                                        name="harga_dpp[]" 
                                        value="${parseInt(it.harga_dpp || 0)}"
                                </td>

                                <td>
                                  <input type="number" 
                                        class="form-control form-control-sm inp-harga-final" 
                                        name="harga[]" 
                                        value="${parseInt(it.harga || 0)}" 
                                        readonly>
                                </td>
                                <td>${it.jml_brg_kontrak || 0}</td>
                                <td>
                                  <input type="number" class="form-control form-control-sm inp-qty" name="qty[]" min="0" step="1" value="${it.jml_brg_kontrak || 0}">
                                </td>
                                <td class="cell-subtotal">0,00</td>
                                <td>
                                  <button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusBaris(this)">
                                    <i class="fa-solid fa-trash"></i>
                                  </button>
                                </td>
                              </tr>`;
                    $tb.append(row);
                  });

                  $('#tableDetailKontrak tbody tr').each(function() {
                    recalcRow($(this));
                  });

                  $('#tableDetailKontrak').off('input.recalc').on('input.recalc', '.inp-harga-dpp, .inp-qty', function() {
                    recalcRow($(this).closest('tr'));
                  });

                  $('#modalEditKontrak').modal('show');
                },
                error: function() {
                  toastErr('Koneksi gagal');
                }
              });

            }
          }

          function viewKontrak(id) {
            removedDetailIds = [];
            $('#tableDetailKontrakView tbody').empty();

            $.ajax({
              url: '<?= base_url("kontrak/getEditKontrak"); ?>',
              type: 'POST',
              dataType: 'json',
              data: {
                id: id
              },
              success: function(resp) {
                if (!resp || !resp.header) {
                  toastErr('Data tidak ditemukan');
                  return;
                }

                // header
                $('#idViewKontrak').val(resp.header.id);
                $('#no_kontrakViewKontrak').val(resp.header.no_kontrak);
                $('#no_kontrak_old').val(resp.header.no_kontrak);
                $('#no_fakturViewKontrak').val(resp.header.no_faktur || '');
                $('#kode_anggaranViewKontrak').val(resp.header.kode_anggaran || '');
                $('#tgl_awal_kontrakViewKontrak').val(resp.header.tgl_kontrak_awal || '');
                $('#tgl_akhir_kontrakViewKontrak').val(resp.header.tgl_kontrak_akhir || '');
                $('#nama_supplierViewKontrak').val(resp.header.nama_supplier || '');

                // render detail
                const $tb = $('#tableDetailKontrakView tbody');
                (resp.details || []).forEach(function(it, idx) {
                  const row = `
                              <tr data-type="existing" data-id="${it.id}" data-kode="${it.kode_barang}">
                                <td>${idx+1}</td>
                                <td><strong>${it.kode_barang}</strong>
                                  <input type="hidden" name="id_detail[]" value="${it.id}">
                                  <input type="hidden" name="jml_terima[]" value="${it.jml_brg_terima || 0}">
                                  <input type="hidden" name="exist_kode_barang[]" value="${it.kode_barang}">
                                </td>
                                <td>${it.nama_barang || ''}</td>
                                <td>${it.harga_dpp || ''}
                                <input type="hidden" class="form-control form-control-sm inp-harga_dpp" name="harga[]" min="0" step="0.01" value="${(+it.harga_dpp || 0).toFixed(2)}">
                                </td>
                                <td>${it.harga || ''}
                                <input type="hidden" class="form-control form-control-sm inp-harga" name="harga[]" min="0" step="0.01" value="${(+it.harga || 0).toFixed(2)}">
                                </td>
                                <td>${it.jml_brg_kontrak || 0}
                                <input type="hidden" class="form-control form-control-sm inp-qty" name="qty[]" min="0" step="1" value="${it.jml_brg_kontrak || 0}">
                                </td>                                
                                <td class="cell-subtotal">0,00</td>
                              </tr>`;
                  $tb.append(row);
                });

                // hitung subtotal awal
                $('#tableDetailKontrakView tbody tr').each(function() {
                  recalcRowView($(this));
                });

                // event input untuk hitung ulang
                $('#tableDetailKontrakView').off('input.recalc').on('input.recalc', '.inp-harga, .inp-qty', function() {
                  recalcRowView($(this).closest('tr'));
                });

                $('#modalViewKontrak').modal('show');
              },
              error: function() {
                toastErr('Koneksi gagal');
              }
            });
          }

          function addAdendum(id) {
            $.ajax({
              url: '<?= base_url("kontrak/getEditKontrak"); ?>',
              type: 'POST',
              dataType: 'json',
              data: {
                id: id
              },
              success: function(resp) {
                if (!resp || !resp.header) {
                  toastErr('Data tidak ditemukan');
                  return;
                }
                $('#id_kontrakAdendum').val(resp.header.id);
                $('#no_kontrakAdendum').val(resp.header.no_kontrak);
                $('#modalAddAdendum').modal('show');
              },
              error: function() {
                toastErr('Koneksi gagal');
              }
            });
          }

          let dtRiwayatAdendum = null;
          let currKontrakId = null;

          function riwayatAdendum(idKontrak) {
            currKontrakId = idKontrak || null;

            const $modal = $('#modalRiwayatAdendum');
            $modal.modal('show');

            if (!$.fn.DataTable.isDataTable('#tableRiwayatAdendum')) {
              initTableRiwayatAdendum(); // tanpa param
            } else {
              dtRiwayatAdendum.ajax.reload(null, true);
            }

            // fix lebar kolom saat modal ditampilkan
            $modal.off('shown.bs.modal.dtRA').on('shown.bs.modal.dtRA', function() {
              if (dtRiwayatAdendum) {
                dtRiwayatAdendum.columns.adjust().responsive?.recalc();
              }
            });
          }

          function initTableRiwayatAdendum() {
            dtRiwayatAdendum = $('#tableRiwayatAdendum').DataTable({
              processing: true,
              serverSide: true,
              responsive: false,
              paging: true,
              pageLength: 25,
              lengthMenu: [10, 25, 50, 100],
              order: [], // ⟵ tidak pakai default ordering dari client
              ajax: {
                url: '<?= base_url("kontrak/getDatatableRiwayatAdendum"); ?>',
                type: 'POST',
                data: function(d) {
                  d.id = currKontrakId; // ⟵ konsisten dengan controller (id kontrak)
                  // d['<?= $this->security->get_csrf_token_name(); ?>'] = '<?= $this->security->get_csrf_hash(); ?>';
                }
              },
              columns: [{
                  data: 'no',
                  className: 'text-center',
                  width: '60px'
                },
                {
                  data: 'no_adendum',
                  className: 'text-nowrap'
                },
                {
                  data: 'no_kontrak_lama',
                  className: 'text-nowrap'
                },
                {
                  data: 'tgl_kontrak_range',
                  className: 'text-nowrap'
                },
                {
                  data: 'jml_termin',
                  className: 'text-center',
                  render: (data, type, row) => (row.jumlah_termin ?? row.jml_termin ?? '-')
                },
                {
                  data: 'created_at',
                  className: 'text-nowrap',
                  render: function(data, type) {
                    if (type === 'display' || type === 'filter') {
                      if (!data) return '-';
                      const dt = new Date(data.replace(' ', 'T'));
                      return isNaN(dt.getTime()) ? data : dt.toLocaleString('id-ID');
                    }
                    return data;
                  }
                }
              ],
              columnDefs: [{
                targets: [0, 5],
                orderable: false
              }],
              language: {
                processing: 'Memuat...',
                lengthMenu: 'Tampilkan _MENU_ data',
                zeroRecords: 'Tidak ada data',
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                infoEmpty: 'Menampilkan 0 data',
                infoFiltered: '(disaring dari _MAX_ total data)',
                search: 'Cari:',
                paginate: {
                  first: 'Pertama',
                  last: 'Terakhir',
                  next: '›',
                  previous: '‹'
                }
              }
            });
          }
        </script>
        <?php $this->load->view("template/footer.php") ?>