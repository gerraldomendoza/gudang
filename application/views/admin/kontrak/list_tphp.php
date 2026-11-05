<?php $this->load->view("template/head.php") ?>
<style>
  .custom-bordered tbody tr {
    border-bottom: 1px solid #dee2e6;
  }

  /* //GM: Tampilkan tombol aksi yang sedang memproses dengan indikator animasi. */
  .gm-click-loading {
    cursor: wait !important;
    opacity: .72;
    pointer-events: none;
  }
</style>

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
                <div class="nav-align-top mb-4">
                  <ul class="nav nav-pills mb-3" role="tablist">
                    <li class="nav-item">
                      <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-home" aria-controls="navs-pills-top-home" aria-selected="true">
                        <span>Belum Proses</span>
                        </span>
                      </button>
                    </li>
                    <li class="nav-item">
                      <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-retur" aria-controls="navs-pills-top-retur" aria-selected="false">
                        <span>Retur Dari Gudang</span>
                      </button>
                    </li>
                    <li class="nav-item">
                      <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-profile" aria-controls="navs-pills-top-profile" aria-selected="false">
                        <span>Riwayat</span>
                      </button>
                    </li>
                  </ul>

                  <div class="tab-content">
                    <div class="tab-pane fade show active" id="navs-pills-top-home" role="tabpanel">
                      <div class="table-responsive text" id="kontrakTableTphp">
                        <table id="tblKontrakTermin" class="table table-hover custom-bordered">
                          <thead>
                            <tr>
                              <th>No</th>
                              <th>No Kontrak</th>
                              <th>Tgl Kontrak</th>
                              <th>Supplier</th>
                              <th>Aksi</th>
                            </tr>
                          </thead>
                          <tbody></tbody>
                        </table>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="navs-pills-top-retur" role="tabpanel">
                      <div class="table-responsive text" id="kontrakTableReturTphp">
                        <table id="tblKontrakReturTphp" class="table table-hover custom-bordered">
                          <thead>
                            <tr>
                              <th>No</th>
                              <th>No Kontrak</th>
                              <th>Jml Termin</th>
                              <th>Supplier</th>
                              <?php if ($this->session->userdata('id_akses') != 9) : ?>
                                <th>Aksi</th>
                              <?php endif; ?>
                            </tr>
                          </thead>
                          <tbody></tbody>
                        </table>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="navs-pills-top-profile" role="tabpanel">
                      <div class="table-responsive text" id="kontrakTableTphp">
                        <table id="tblKontrakTerminRiwayat" class="table table-hover custom-bordered">
                          <thead>
                            <tr>
                              <th>No</th>
                              <th>No Kontrak</th>
                              <th>Tgl Kontrak</th>
                              <th>Supplier</th>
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
          </div>
        </div>

        <div class="modal fade" id="modalLihatBarang" tabindex="-1" aria-labelledby="modalLihatBarangLabel" aria-hidden="true">
          <div class="modal-dialog modal-xl">
            <div class="modal-content">
              <form id="formLihatBarang" enctype="multipart/form-data" method="post">
                <div class="modal-header">
                  <h5 class="modal-title" id="modalLihatBarangLabel">Lihat Barang Masuk<td for="smallInput" class="form-label">
                  </h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="row g-2">
                    <div class="col-md-6">
                      <label class="form-label" for="no_kontrak">No Kontrak</label>
                      <input type="text" class="form-control" id="no_kontrakView" name="no_kontrakView" readonly>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="kode_anggaran">Kode Anggaran</label>
                      <input type="text" class="form-control" id="kode_anggaranView" name="kode_anggaranView" readonly>
                    </div>
                    <div class="col-md-3">
                      <label class="form-label" for="tgl_awalKontrak">Tanggal Awal Kontrak</label>
                      <input readonly type="date" class="form-control" id="tgl_kontrak_awalView" name="tgl_kontrak_awalView" />
                    </div>
                    <div class="col-md-3">
                      <label class="form-label" for="tgl_awalKontrak"> Tanggal Akhir Kontrak</label>
                      <input readonly type="date" class="form-control" id="tgl_kontrak_akhirView" name="tgl_kontrak_akhirView" />
                    </div>
                    <div class="col-md-3">
                      <label class="form-label" for="jml_termin">Jumlah Termin</label>
                      <input type="text" class="form-control" id="jml_terminView" name="jml_terminView" readonly>
                    </div>
                    <!-- <div class="col-md-3">
                      <label class="form-label" for="termin_ke">Termin Ke</label>
                      <input type="text" class="form-control" id="termin_ke" name="termin_ke" readonly>
                      <input type="text" class="form-control" id="id_termin" name="id_termin" hidden>
                    </div> -->
                    <div class="col-md-3">
                      <label class="form-label" for="termin_ke"><span id="termin_ke_text"></span></label>
                      <input type="text" class="form-control" id="termin_keView" name="termin_keView" readonly>
                      <input type="text" class="form-control" id="id_terminView" name="id_terminView" hidden>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="nama_supplier">Supplier</label>
                      <input type="text" class="form-control" id="nama_supplierView" name="nama_supplierView" readonly>
                    </div>
                    <div class="col-md-12">
                      <div class="table-responsive text-warp">
                        <table id="tableDetailBarangView" class="table table-hover table-bordered">
                          <thead>
                            <tr>
                              <th>No</th>
                              <th>Kode Barang</th>
                              <th>Nama Barang</th>
                              <th>Jumlah Barang Dikontrak</th>
                              <th>Jumlah Sudah Diterima</th>
                              <th>Sisa</th>
                              <th>Harga Satuan</th>
                              <th>SubTotal</th>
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

        <div class="modal fade" id="modalProsesBarang" tabindex="-1" aria-labelledby="modalProsesBarangLabel" aria-hidden="true">
          <div class="modal-dialog modal-xl">
            <div class="modal-content">
              <form id="formProsesBarang" enctype="multipart/form-data" method="post">
                <div class="modal-header">
                  <h5 class="modal-title" id="modalProsesBarangLabel">Proses Barang Masuk<td for="smallInput" class="form-label">
                  </h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="row g-2">
                    <div class="col-md-6">
                      <label class="form-label" for="no_kontrak">No Kontrak</label>
                      <input type="text" class="form-control" id="no_kontrakProses" name="no_kontrak" readonly>
                      <input type="text" class="form-control" id="no_fakturProses" name="no_faktur" hidden>
                      <input type="text" class="form-control" id="id_kontrakProses" name="id_kontrak" hidden>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="kode_anggaran">Kode Anggaran</label>
                      <input type="text" class="form-control" id="kode_anggaranProses" name="kode_anggaranProses" readonly>
                    </div>
                    <div class="col-md-3">
                      <label class="form-label" for="tgl_awalKontrak">Tanggal Awal Kontrak</label>
                      <input readonly type="date" class="form-control" id="tgl_kontrak_awalProses" name="tgl_kontrak_awalProses" />
                    </div>
                    <div class="col-md-3">
                      <label class="form-label" for="tgl_awalKontrak"> Tanggal Akhir Kontrak</label>
                      <input readonly type="date" class="form-control" id="tgl_kontrak_akhirProses" name="tgl_kontrak_akhirProses" />
                    </div>
                    <div class="col-md-3">
                      <label class="form-label" for="jml_termin">Jumlah Termin</label>
                      <input type="text" class="form-control" id="jml_terminProses" name="jml_terminProses" readonly>
                    </div>
                    <!-- <div class="col-md-3">
                      <label class="form-label" for="termin_ke">Termin Ke</label>
                      <input type="text" class="form-control" id="termin_ke" name="termin_ke" readonly>
                      <input type="text" class="form-control" id="id_termin" name="id_termin" hidden>
                    </div> -->
                    <div class="col-md-3">
                      <label class="form-label" for="termin_ke"><span id="termin_ke_text"></span></label>
                      <input type="text" class="form-control" id="termin_ke" name="termin_ke" readonly>
                      <input type="text" class="form-control" id="id_termin" name="id_termin" hidden>

                      <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" role="switch" id="bertahapSwitch">
                        <label class="form-check-label" for="bertahapSwitch">Penerimaan Bertahap?</label>
                        <input type="hidden" name="bertahap" id="bertahapHidden" value="0">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="nama_supplier">Supplier</label>
                      <input type="text" class="form-control" id="nama_supplierProses" name="nama_supplierProses" readonly>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="tgl_barang_terima"> Tanggal Barang Terima</label>
                      <input type="date" class="form-control" id="tgl_barang_terimaProses" name="tgl_barang_terimaProses">
                    </div>
                    <div class="col-md-12">
                      <div class="table-responsive text-warp">
                        <table id="tableDetailBarang" class="table table-hover table-bordered">
                          <thead>
                            <tr>
                              <th>No</th>
                              <th>Kode Barang</th>
                              <th>Nama Barang</th>
                              <th>Jumlah Barang Dikontrak</th>
                              <th>Jumlah Sudah Diterima</th>
                              <th>Sisa</th>
                              <th>Harga Satuan</th>
                              <th>SubTotal</th>
                              <th>Jumlah Barang Masuk</th>
                            </tr>
                          </thead>
                          <tbody></tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success" id="btnBarangMasuk">Kirim ke gudang</button>
                  <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <div class="modal fade" id="modalReturBarang" tabindex="-1" aria-labelledby="modalReturBarangLabel" aria-hidden="true">
          <div class="modal-dialog modal-xl">
            <div class="modal-content">
              <form id="formReturBarang" enctype="multipart/form-data" method="post">
                <div class="modal-header">
                  <h5 class="modal-title" id="modalReturBarangLabel">Proses Retur Barang</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="row g-2">
                    <div class="col-md-6">
                      <label class="form-label" for="no_kontrak">No Kontrak</label>
                      <input type="text" class="form-control" id="no_kontrakRetur" name="no_kontrakRetur" readonly>
                      <input type="text" class="form-control" id="no_fakturRetur" name="no_fakturRetur" hidden>
                      <input type="text" class="form-control" id="id_kontrakRetur" name="id_kontrakRetur" hidden>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="kode_anggaran">Kode Anggaran</label>
                      <input type="text" class="form-control" id="kode_anggaranRetur" name="kode_anggaranRetur" readonly>
                    </div>
                    <div class="col-md-3">
                      <label class="form-label" for="tgl_awalKontrak">Tanggal Awal Kontrak</label>
                      <input readonly type="date" class="form-control" id="tgl_kontrak_awalRetur" name="tgl_kontrak_awalRetur" />
                    </div>
                    <div class="col-md-3">
                      <label class="form-label" for="tgl_awalKontrak"> Tanggal Akhir Kontrak</label>
                      <input readonly type="date" class="form-control" id="tgl_kontrak_akhirRetur" name="tgl_kontrak_akhirRetur" />
                    </div>
                    <div class="col-md-3">
                      <label class="form-label" for="jml_termin">Jumlah Termin</label>
                      <input type="text" class="form-control" id="jml_terminRetur" name="jml_terminRetur" readonly>
                    </div>
                    <div class="col-md-3">
                      <label class="form-label" for="termin_ke">Termin Ke</label>
                      <input type="text" class="form-control" id="termin_keRetur" name="termin_keRetur" readonly>
                      <input type="text" class="form-control" id="id_terminRetur" name="id_terminRetur" hidden>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="nama_supplier">Supplier</label>
                      <input type="text" class="form-control" id="nama_supplierRetur" name="nama_supplierRetur" readonly>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="tgl_barang_terima"> Tanggal Retur Barang</label>
                      <input type="date" class="form-control" id="tgl_barang_terimaRetur" name="tgl_barang_terimaRetur">
                    </div>
                    <div class="col-md-12">
                      <div class="table-responsive text-warp">
                        <table id="tableDetailBarangRetur" class="table table-hover table-bordered">
                          <thead>
                            <tr>
                              <th>No</th>
                              <th>Kode Barang</th>
                              <th>Nama Barang</th>
                              <th>Jumlah Barang Dikontrak</th>
                              <th>Jumlah Barang yang akan diretur</th>
                              <th>Harga Satuan</th>
                              <th>SubTotal</th>
                            </tr>
                          </thead>
                          <tbody></tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success" id="btnBarangRetur">Proses Retur</button>
                  <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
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
                              <th style="width:130px">Harga Satuan</th>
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
          $(function() {
            $('#bertahapSwitch').off('change').on('change', function() {
              $('#bertahapHidden').val(this.checked ? '1' : '0');
            });

            $('#modalProsesBarang').on('shown.bs.modal', function() {
              const checked = $('#bertahapSwitch').is(':checked');
              $('#bertahapHidden').val(checked ? '1' : '0');
            });


            const BASE = '<?= base_url(); ?>';

            const CSRF_NAME = '<?= $this->security->get_csrf_token_name() ?? "" ?>';
            const CSRF_HASH = '<?= $this->security->get_csrf_hash() ?? "" ?>';
            const useCSRF = CSRF_NAME !== "" && CSRF_HASH !== "";

            //GM: Kunci tombol aksi tabel selama AJAX berjalan untuk mencegah request ganda.
            const gmXhrLocks = new WeakMap();
            let gmActiveActionButton = null;

            function gmReleaseActionButton(button, state) {
              if (!button || !state || button.dataset.gmBusy !== '1') return;
              window.clearTimeout(state.fallbackTimer);
              window.clearTimeout(state.releaseTimer);
              button.innerHTML = state.originalHtml;
              button.classList.remove('gm-click-loading');
              button.removeAttribute('aria-busy');
              button.removeAttribute('aria-disabled');
              delete button.dataset.gmBusy;
              if ('disabled' in button) button.disabled = state.wasDisabled;
            }

            document.addEventListener('click', function(e) {
              //GM: Batasi guard ke tombol aksi yang dibuat untuk tiga tabel TPHP ini.
              const button = e.target.closest('#tblKontrakTermin [onclick], #tblKontrakReturTphp [onclick], #tblKontrakTerminRiwayat [onclick]');
              if (!button || !button.matches('button, a, span')) return;

              if (button.dataset.gmBusy === '1') {
                e.preventDefault();
                e.stopImmediatePropagation();
                return;
              }

              const state = {
                originalHtml: button.innerHTML,
                wasDisabled: ('disabled' in button) ? button.disabled : false,
                requests: 0,
                fallbackTimer: null,
                releaseTimer: null
              };
              if (state.wasDisabled) return;

              button.dataset.gmBusy = '1';
              button.classList.add('gm-click-loading');
              button.setAttribute('aria-busy', 'true');
              button.setAttribute('aria-disabled', 'true');
              //GM: Ikuti indikator Font Awesome yang sudah dipakai tombol submit di halaman ini.
              button.innerHTML = '<i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i><span class="visually-hidden">Memproses</span>';

              //GM: Menunda atribut disabled sampai handler klik yang sedang berjalan selesai.
              if ('disabled' in button) window.setTimeout(function() {
                if (button.dataset.gmBusy === '1') button.disabled = true;
              }, 0);

              gmActiveActionButton = button;
              state.fallbackTimer = window.setTimeout(function() {
                if (state.requests === 0) gmReleaseActionButton(button, state);
              }, 1200);
              window.setTimeout(function() {
                if (gmActiveActionButton === button) gmActiveActionButton = null;
              }, 0);
              button.__gmLockState = state;
            }, true);

            $(document).on('ajaxSend.gmClickGuard', function(_event, xhr) {
              const button = gmActiveActionButton;
              const state = button && button.__gmLockState;
              if (!state || button.dataset.gmBusy !== '1') return;
              window.clearTimeout(state.fallbackTimer);
              state.requests++;
              gmXhrLocks.set(xhr, { button, state });
            });

            $(document).on('ajaxComplete.gmClickGuard', function(_event, xhr) {
              const lock = gmXhrLocks.get(xhr);
              if (!lock) return;
              gmXhrLocks.delete(xhr);
              lock.state.requests = Math.max(0, lock.state.requests - 1);
              if (lock.state.requests === 0) {
                lock.state.releaseTimer = window.setTimeout(function() {
                  gmReleaseActionButton(lock.button, lock.state);
                }, 80);
              }
            });

            const langID = {
              sProcessing: "Memproses...",
              sLengthMenu: "Tampilkan _MENU_ data",
              sZeroRecords: "Tidak ada data",
              sInfo: "Menampilkan _START_–_END_ dari _TOTAL_ data",
              sInfoEmpty: "Menampilkan 0–0 dari 0 data",
              sInfoFiltered: "(disaring dari _MAX_ data)",
              sSearch: "Cari:",
              oPaginate: {
                sFirst: "Pertama",
                sPrevious: "Sebelum",
                sNext: "Berikut",
                sLast: "Terakhir"
              }
            };

            const colNo = {
              data: null,
              orderable: false,
              searchable: false,
              render: (data, type, row, meta) => meta.row + meta.settings._iDisplayStart + 1
            };

            const dtBelum = $('#tblKontrakTermin').DataTable({
              processing: true,
              serverSide: true,
              deferRender: true,
              responsive: true,
              stateSave: true,
              searchDelay: 400,
              autoWidth: false,
              pageLength: 25,
              lengthMenu: [10, 25, 50, 100],
              language: langID,
              ajax: {
                url: BASE + 'kontrak/getDataKontrakTermin',
                type: 'POST',
                data: function(d) {
                  if (useCSRF) d[CSRF_NAME] = CSRF_HASH;
                },
                dataSrc: function(json) {
                  if (json && typeof json.recordsFiltered !== 'undefined') {
                    $('#badgeBelumProses').text(json.recordsFiltered);
                  }
                  return json.data || [];
                },
                error: function(xhr, status, err) {
                  console.error('DT Belum Error:', status, err);
                }
              },
              columns: [
                colNo,
                {
                  data: 'no_kontrak'
                },
                {
                  data: 'tgl_kontrak_awal'
                }, // server sudah format d-m-Y
                {
                  data: 'nama_supplier'
                },
                {
                  data: 'aksi',
                  orderable: false,
                  searchable: false
                }
              ],
              order: [
                [2, 'desc']
              ],
              columnDefs: [{
                targets: '_all',
                defaultContent: '-'
              }]
            });

            let dtRiwayat = null;

            function initRiwayat() {
              if (dtRiwayat) return;
              dtRiwayat = $('#tblKontrakTerminRiwayat').DataTable({
                processing: true,
                serverSide: true,
                deferRender: true,
                responsive: true,
                stateSave: true,
                searchDelay: 400,
                autoWidth: false,
                pageLength: 25,
                lengthMenu: [10, 25, 50, 100],
                language: langID,
                ajax: {
                  url: BASE + 'kontrak/getDataKontrakTerminRiwayat',
                  type: 'POST',
                  data: function(d) {
                    if (useCSRF) d[CSRF_NAME] = CSRF_HASH;
                  },
                  dataSrc: function(json) {
                    if (json && typeof json.recordsFiltered !== 'undefined') {
                      $('#badgeSudahProses').text(json.recordsFiltered);
                    }
                    return json.data || [];
                  },
                  error: function(xhr, status, err) {
                    console.error('DT Riwayat Error:', status, err);
                  }
                },
                columns: [
                  colNo,
                  {
                    data: 'no_kontrak'
                  },
                  {
                    data: 'tgl_kontrak_awal'
                  },
                  {
                    data: 'nama_supplier'
                  },
                  {
                    data: 'status',
                    orderable: false,
                    searchable: false
                  }
                ],
                order: [
                  [2, 'desc']
                ],
                columnDefs: [{
                  targets: '_all',
                  defaultContent: '-'
                }]
              });
            }

            let dtRetur = null;

            function initRetur() {
              if (dtRetur) return;
              dtRetur = $('#tblKontrakReturTphp').DataTable({
                processing: true,
                serverSide: true,
                deferRender: true,
                responsive: true,
                stateSave: true,
                searchDelay: 400,
                autoWidth: false,
                pageLength: 25,
                lengthMenu: [10, 25, 50, 100],
                language: langID,
                ajax: {
                  url: BASE + 'kontrak/getDatatableRiwayatRetur',
                  type: 'POST',
                  data: function(d) {
                    if (useCSRF) d[CSRF_NAME] = CSRF_HASH;
                  },
                  dataSrc: function(json) {
                    if (json && typeof json.recordsFiltered !== 'undefined') {
                      $('#badgeSudahProses').text(json.recordsFiltered);
                    }
                    return json.data || [];
                  },
                  error: function(xhr, status, err) {
                    console.error('DT Riwayat Error:', status, err);
                  }
                },
                columns: [
                  colNo,
                  {
                    data: 'no_kontrak'
                  },
                  {
                    data: 'jml_termin'
                  },
                  {
                    data: 'nama_supplier'
                  },
                  {
                    data: 'aksi',
                    orderable: false,
                    searchable: false
                  }
                ],
                order: [
                  [2, 'desc']
                ],
                columnDefs: [{
                  targets: '_all',
                  defaultContent: '-'
                }]
              });
            }

            $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
              const target = $(e.target).data('bsTarget');
              if (target === '#navs-pills-top-profile') initRiwayat();
              $.fn.dataTable.tables({
                  visible: true,
                  api: true
                })
                .columns.adjust().responsive.recalc();

              if (target === '#navs-pills-top-retur') initRetur();
              $.fn.dataTable.tables({
                  visible: true,
                  api: true
                })
                .columns.adjust().responsive.recalc();
            });

            $('#kode_barang').on('click', function() {
              $(this).select2('open');
            });


            let isSubmittingKonfirm = false;
            $('#btnBarangMasuk').off('click').on('click', function(e) {
              e.preventDefault();

              if (isSubmittingKonfirm) return;
              isSubmittingKonfirm = true;

              const $btn = $(this);
              const originalHtml = $btn.html();

              $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i>Memproses...');
              $('#formProsesBarang :input').prop('disabled', true);

              const jumlahMasuk = [];
              const kodeBarang = [];
              const harga = [];
              const jmlBrgKontrak = [];
              const pesanErrors = [];
              let adaMasukan = false;

              $('#tableDetailBarang tbody tr').each(function() {
                const $tr = $(this);
                if ($tr.hasClass('table-success')) {
                  return;
                }
                const $inputJumlah = $tr.find('input[name="jumlah_masuk[]"]');
                const $inputKode = $tr.find('input[name="kode_barang[]"]');
                const $inputHarga = $tr.find('input[name="harga[]"]');

                const jmlKontrak = parseInt($tr.find('input[name="jumlah_brg_kontrak[]"]').val(), 10) || 0;

                const kode = ($inputKode.val() || '').trim();
                const jumlahStr = ($inputJumlah.val() || '').trim();
                const jumlah = jumlahStr === '' ? 0 : parseInt(jumlahStr, 10);

                const maxSisa = parseInt($inputJumlah.attr('max'), 10) || 0;

                if (!Number.isFinite(jumlah) || isNaN(jumlah) || jumlah < 0) {
                  pesanErrors.push(`Jumlah untuk ${kode || '(tanpa kode)'} tidak valid atau negatif.`);
                  isSubmittingKonfirm = false;
                  $btn.prop('disabled', false).html(originalHtml);
                  $('#formProsesBarang :input').prop('disabled', false);
                } else if (jumlah > maxSisa) {
                  pesanErrors.push(`Jumlah untuk ${kode} melebihi sisa yang boleh diterima (${maxSisa}).`);
                  isSubmittingKonfirm = false;
                  $btn.prop('disabled', false).html(originalHtml);
                  $('#formProsesBarang :input').prop('disabled', false);
                }

                if (jumlah > 0) adaMasukan = true;

                jmlBrgKontrak.push(jmlKontrak);
                jumlahMasuk.push(jumlah);
                kodeBarang.push(kode);
                const h = parseFloat($inputHarga.val());
                harga.push(Number.isFinite(h) ? h : 0);
              });

              if (!adaMasukan) {
                pesanErrors.push('Minimal satu item harus > 0 untuk diproses.');
                $btn.prop('disabled', false).html(originalHtml);
                $('#formProsesBarang :input').prop('disabled', false);
              }

              if (pesanErrors.length) {
                //GM: Pulihkan tombol dan kunci submit saat validasi berhenti sebelum AJAX.
                isSubmittingKonfirm = false;
                $btn.prop('disabled', false).html(originalHtml);
                $('#formProsesBarang :input').prop('disabled', false);
                showErrorToast(pesanErrors.join('<br>'));
                return;
              }

              const payload = {
                no_kontrak: $('#no_kontrakProses').val(),
                id_kontrak: $('#id_kontrakProses').val(),
                termin_ke: $('#termin_ke').val(),
                id_termin: $('#id_termin').val(),
                no_faktur: $('#no_fakturProses').val(),
                tgl_terima: $('#tgl_barang_terimaProses').val(),
                jml_brg_kontrak: jmlBrgKontrak,
                jumlah_masuk: jumlahMasuk,
                kode_barang: kodeBarang,
                harga: harga,
                bertahap: $('#bertahapHidden').val() === '1' ? 1 : 0
              };
              if (typeof useCSRF !== 'undefined' && useCSRF) {
                payload[CSRF_NAME] = CSRF_HASH;
              }

              $.ajax({
                url: BASE + 'kontrak/simpanBarangMasukTermin',
                type: 'POST',
                dataType: 'json',
                data: payload,
                beforeSend: function() {
                  $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i>Menyimpan...');
                },
                success: function(res) {
                  if (res && res.csrf) {
                    if (res.csrf.name) window.CSRF_NAME = res.csrf.name;
                    if (res.csrf.hash) window.CSRF_HASH = res.csrf.hash;
                  }

                  if (res.status === true) {
                    showSuccessToast(res.message || 'Data barang berhasil disimpan!');
                    $('#modalProsesBarang').modal('hide');
                    $('#formProsesBarang')[0].reset();
                    $('#tableDetailBarang tbody').empty();

                    if (typeof dtBelum !== 'undefined' && dtBelum) dtBelum.ajax.reload(null, false);
                    if (typeof dtRiwayat !== 'undefined' && dtRiwayat) dtRiwayat.ajax.reload(null, false);
                  } else {
                    showErrorToast(res.message || 'Gagal menyimpan barang!');
                    isSubmittingKonfirm = false;
                    $btn.prop('disabled', false).html(originalHtml);
                    $('#formProsesBarang :input').prop('disabled', false);
                  }
                },
                error: function() {
                  showErrorToast('Terjadi kesalahan saat menyimpan!');
                  isSubmittingKonfirm = false;
                  $btn.prop('disabled', false).html(originalHtml);
                  $('#formProsesBarang :input').prop('disabled', false);
                },
                complete: function() {
                  isSubmittingKonfirm = false;
                  $btn.prop('disabled', false).html(originalHtml);
                  $('#formProsesBarang :input').prop('disabled', false);
                }
              });
            });


            $('#btnBarangRetur').off('click').on('click', function(e) {
              e.preventDefault();
              if (isSubmittingKonfirm) return;
              isSubmittingKonfirm = true;

              const $btn = $(this);
              const originalHtml = $btn.html();

              $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i>Memproses...');
              $('#formReturBarang :input').prop('disabled', true);

              const payload = {
                id_kontrak: $('#id_kontrakRetur').val(),
                no_kontrak: $('#no_kontrakRetur').val(),
                tgl_retur: $('#tgl_barang_terimaRetur').val(),
                id_termin: $('#id_terminRetur').val(),
                termin_ke: $('#termin_keRetur').val(),
              };
              if (useCSRF) payload[CSRF_NAME] = CSRF_HASH;

              $.ajax({
                url: BASE + 'kontrak/prosesAdendumToPPK',
                type: 'POST',
                dataType: 'json',
                data: payload,
                success: function(res) {
                  if (res.status === true) {
                    showSuccessToast('Kontrak berhasil diretur ke PPK!');
                    $('#modalReturBarang').modal('hide');
                    $('#formReturBarang')[0].reset();
                    $('#tableDetailBarangRetur tbody').empty();
                    $('#tblKontrakTermin').DataTable().ajax.reload(null, false);
                  } else {
                    showErrorToast(res.message || 'Gagal retur kontrak!');
                  }
                },
                error: function() {
                  showErrorToast('Terjadi kesalahan saat menyimpan!');
                },
                complete: function() {
                  isSubmittingKonfirm = false;
                  $btn.prop('disabled', false).html(originalHtml);
                  $('#formReturBarang :input').prop('disabled', false);
                }
              });
            });

            window.lihatBarangMasuk = function(id) {
              $('#tableDetailBarangView tbody').empty();
              $.ajax({
                url: BASE + 'kontrak/viewProsesBarang',
                type: 'POST',
                dataType: 'json',
                data: useCSRF ? {
                  id,
                  [CSRF_NAME]: CSRF_HASH
                } : {
                  id
                },
                success: function(resp) {
                  $('#formLihatBarang')[0].reset();
                  $('#modalLihatBarang').modal('show');

                  const currentDate = new Date().toISOString().split('T')[0];
                  $('#tgl_barang_terimaView').val(currentDate);

                  $('#no_fakturView').val(resp.kontrak.no_faktur);
                  $('#no_kontrakView').val(resp.kontrak.no_kontrak);
                  $('#id_kontrakView').val(resp.kontrak.id_kontrak);
                  $('#tgl_kontrak_awalView').val(resp.kontrak.tgl_kontrak_awal);
                  $('#tgl_kontrak_akhirView').val(resp.kontrak.tgl_kontrak_akhir);
                  $('#kode_anggaranView').val(resp.kontrak.kode_anggaran);

                  $('#jml_terminView').val(resp.termin[0].jml_termin);
                  $('#termin_keView').val(resp.termin_ke.termin_ke);
                  $('#id_terminView').val(resp.termin_ke.id_termin);
                  if (resp.termin_ke.bertahap == 'yes') {
                    $('#termin_ke_text').text('Penerimaan Bertahap Ke');
                  } else {
                    $('#termin_ke_text').text('Termin Ke');

                  }


                  $('#nama_supplierView').val(resp.dataSupplier.nama_supplier);

                  const maxTermin = parseInt(resp.maxTermin.termin_ke) || 0;
                  const $tb = $('#tableDetailBarangView tbody').empty();
                  let grandTotal = 0;
                  $.each(resp.barang, function(i, item) {
                    const subtotal = parseFloat(item.jml_brg_kontrak) * parseFloat(item.harga);
                    grandTotal += subtotal;
                    const sisa = parseInt(item.sisa) || 0;
                    const jmlKontrak = parseInt(item.jml_brg_kontrak) || 0;
                    const jmlTerima = parseInt(item.jml_terima) || 0;

                    let maxInput = sisa > 0 ? sisa : jmlKontrak;
                    let initVal = (parseInt(item.termin_ke) === maxTermin) ? sisa : 0;

                    const row = `
                                  <tr>
                                    <td>${i + 1}</td>
                                    <td>${item.kode_barang}</td>
                                    <td>${item.nama_barang}</td>
                                    <td>${jmlKontrak}</td>
                                    <td>${jmlTerima}</td>
                                    <td>${sisa}</td>
                                    <td>${item.harga}</td>
                                    <!-- <td>${parseFloat(item.harga).toLocaleString('id-ID')}</td> -->
                                    <td>${subtotal.toLocaleString('id-ID')}</td>
                                  </tr>`;
                    $tb.append(row);
                  });
                  $tb.append(`
                    <tr class="table-success fw-bold">
                      <td colspan="7" class="text-end">
                        Grand Total
                      </td>
                      <td>
                        ${grandTotal.toLocaleString('id-ID')}
                      </td>
                    </tr>
                  `);
                },
                error: function() {
                  showErrorToast('Gagal memuat detail barang.');
                }
              });
            };

            window.prosesBarangMasuk = function(id) {
              $('#tableDetailBarang tbody').empty();
              $.ajax({
                url: BASE + 'kontrak/viewProsesBarang',
                type: 'POST',
                dataType: 'json',
                data: useCSRF ? {
                  id,
                  [CSRF_NAME]: CSRF_HASH
                } : {
                  id
                },
                success: function(resp) {
                  $('#formProsesBarang')[0].reset();
                  $('#modalProsesBarang').modal('show');

                  const currentDate = new Date().toISOString().split('T')[0];
                  $('#tgl_barang_terimaProses').val(currentDate);

                  $('#no_fakturProses').val(resp.kontrak.no_faktur);
                  $('#no_kontrakProses').val(resp.kontrak.no_kontrak);
                  $('#id_kontrakProses').val(resp.kontrak.id_kontrak);
                  $('#tgl_kontrak_awalProses').val(resp.kontrak.tgl_kontrak_awal);
                  $('#tgl_kontrak_akhirProses').val(resp.kontrak.tgl_kontrak_akhir);
                  $('#kode_anggaranProses').val(resp.kontrak.kode_anggaran);

                  $('#jml_terminProses').val(resp.termin[0].jml_termin);
                  $('#termin_ke').val(resp.termin_ke.termin_ke);
                  $('#id_termin').val(resp.termin_ke.id_termin);
                  if (resp.termin_ke.bertahap == 'yes') {
                    $('#termin_ke_text').text('Penerimaan Bertahap Ke');
                  } else {
                    $('#termin_ke_text').text('Termin Ke');

                  }


                  $('#nama_supplierProses').val(resp.dataSupplier.nama_supplier);

                  const maxTermin = parseInt(resp.maxTermin.termin_ke) || 0;
                  const $tb = $('#tableDetailBarang tbody').empty();
                  let grandTotal = 0;
                  $.each(resp.barang, function(i, item) {
                    const subtotal = parseFloat(item.jml_brg_kontrak) * parseFloat(item.harga);
                    grandTotal += subtotal;
                    const sisa = parseInt(item.sisa) || 0;
                    const jmlKontrak = parseInt(item.jml_brg_kontrak) || 0;
                    const jmlTerima = parseInt(item.jml_terima) || 0;

                    let maxInput = sisa > 0 ? sisa : jmlKontrak;
                    let initVal = (parseInt(item.termin_ke) === maxTermin) ? sisa : 0;

                    const row = `
                                  <tr>
                                    <td>${i + 1}</td>
                                    <td>${item.kode_barang}</td>
                                    <td>${item.nama_barang}</td>
                                    <td>${jmlKontrak}</td>
                                    <td>${jmlTerima}</td>
                                    <td>${sisa}</td>
                                    <td>${item.harga}</td>
                                    <!-- <td>${parseFloat(item.harga).toLocaleString('id-ID')}</td> -->
                                    <td>${subtotal.toLocaleString('id-ID')}</td>
                                    <td>
                                      <input type="hidden" name="jumlah_brg_kontrak[]" value="${jmlKontrak}">
                                      <input type="number" name="jumlah_masuk[]" class="form-control jumlah_masuk" min="0" max="${maxInput}" value="${initVal}">
                                      <input type="hidden" name="kode_barang[]" value="${item.kode_barang}">
                                      <input type="hidden" name="termin_ke[]" value="${item.termin_ke}">
                                      <input type="hidden" name="max_termin[]" value="${maxTermin}">
                                      <input type="hidden" name="harga[]" value="${item.harga}">
                                    </td>
                                  </tr>`;
                    $tb.append(row);
                  });
                  $tb.append(`
                        <tr class="table-success fw-bold">
                            <td colspan="7" class="text-end">
                                Grand Total
                            </td>

                            <td>
                                ${grandTotal.toLocaleString('id-ID')}
                            </td>

                            <td></td>
                        </tr>
                    `);
                },
                error: function() {
                  showErrorToast('Gagal memuat detail barang.');
                }
              });
            };

            window.returToPpk = function(id) {
              $('#tableDetailBarangRetur tbody').empty();
              $.ajax({
                url: BASE + 'kontrak/viewReturBarang',
                type: 'POST',
                dataType: 'json',
                data: useCSRF ? {
                  id,
                  [CSRF_NAME]: CSRF_HASH
                } : {
                  id
                },
                success: function(resp) {
                  $('#formReturBarang')[0].reset();
                  $('#modalReturBarang').modal('show');

                  const currentDate = new Date().toISOString().split('T')[0];
                  $('#tgl_barang_terimaRetur').val(currentDate);

                  $('#no_fakturRetur').val(resp.kontrak.no_faktur);
                  $('#no_kontrakRetur').val(resp.kontrak.no_kontrak);
                  $('#id_kontrakRetur').val(resp.kontrak.id_kontrak);
                  $('#tgl_kontrak_awalRetur').val(resp.kontrak.tgl_kontrak_awal);
                  $('#tgl_kontrak_akhirRetur').val(resp.kontrak.tgl_kontrak_akhir);
                  $('#kode_anggaranRetur').val(resp.kontrak.kode_anggaran);

                  $('#jml_terminRetur').val(resp.termin[0].jml_termin);
                  $('#termin_keRetur').val(resp.termin_ke.termin_ke);
                  $('#id_terminRetur').val(resp.termin_ke.id_termin);

                  $('#nama_supplierRetur').val(resp.dataSupplier.nama_supplier);

                  const maxTermin = parseInt(resp.maxTermin.termin_ke) || 0;
                  const $tb = $('#tableDetailBarangRetur tbody').empty();
                  let grandTotal = 0;
                  $.each(resp.barang, function(i, item) {
                    const subtotal = parseFloat(item.jml_brg_kontrak) * parseFloat(item.harga);
                    grandTotal += subtotal;
                    const sisa = parseInt(item.sisa) || 0;
                    const jmlKontrak = parseInt(item.jml_brg_kontrak) || 0;
                    const jmlTerima = parseInt(item.jml_terima) || 0;

                    let maxInput = sisa > 0 ? sisa : jmlKontrak;
                    let initVal = (parseInt(item.termin_ke) === maxTermin) ? sisa : 0;

                    const row = `
                                  <tr>
                                    <td>${i + 1}</td>
                                    <td>${item.kode_barang}</td>
                                    <td>${item.nama_barang}</td>
                                    <td>${jmlKontrak}</td>
                                    <td>${jmlKontrak}</td>
                                    <td>${parseFloat(item.harga).toLocaleString('id-ID')}</td>
                                    <td>${subtotal.toLocaleString('id-ID')}</td>
                                      <input type="hidden" name="jumlah_brg_kontrakRetur[]" value="${jmlKontrak}">
                                      <input type="hidden" name="jumlah_Retur[]" class="form-control jumlah_retur" min="0" max="${maxInput}" value="${jmlKontrak}">
                                      <input type="hidden" name="kode_barangRetur[]" value="${item.kode_barang}">
                                      <input type="hidden" name="termin_keRetur[]" value="${item.termin_ke}">
                                      <input type="hidden" name="max_terminRetur[]" value="${maxTermin}">
                                      <input type="hidden" name="hargaRetur[]" value="${item.harga}">
                                  </tr>`;
                    $tb.append(row);
                  });
                  $tb.append(`
                        <tr class="table-success fw-bold">
                            <td colspan="6" class="text-end">
                                Grand Total
                            </td>

                            <td>
                                ${grandTotal.toLocaleString('id-ID')}
                            </td>
                        </tr>
                    `);
                },
                error: function() {
                  showErrorToast('Gagal memuat detail barang.');
                }
              });
            };


            window.returToPpkfromGudang = function(id) {
              $('#tableDetailBarangRetur tbody').empty();
              $.ajax({
                url: BASE + 'kontrak/viewReturBarangGudang',
                type: 'POST',
                dataType: 'json',
                data: useCSRF ? {
                  id,
                  [CSRF_NAME]: CSRF_HASH
                } : {
                  id
                },
                success: function(resp) {
                  $('#formReturBarang')[0].reset();
                  $('#modalReturBarang').modal('show');

                  const currentDate = new Date().toISOString().split('T')[0];
                  $('#tgl_barang_terimaRetur').val(currentDate);

                  $('#no_fakturRetur').val(resp.kontrak.no_faktur);
                  $('#no_kontrakRetur').val(resp.kontrak.no_kontrak);
                  $('#id_kontrakRetur').val(resp.kontrak.id_kontrak);
                  $('#tgl_kontrak_awalRetur').val(resp.kontrak.tgl_kontrak_awal);
                  $('#tgl_kontrak_akhirRetur').val(resp.kontrak.tgl_kontrak_akhir);
                  $('#kode_anggaranRetur').val(resp.kontrak.kode_anggaran);

                  $('#jml_terminRetur').val(resp.termin[0].jml_termin);
                  $('#termin_keRetur').val(resp.termin_ke.termin_ke);
                  $('#id_terminRetur').val(resp.termin_ke.id_termin);

                  $('#nama_supplierRetur').val(resp.dataSupplier.nama_supplier);

                  const maxTermin = parseInt(resp.maxTermin.termin_ke) || 0;
                  const $tb = $('#tableDetailBarangRetur tbody').empty();

                  $.each(resp.barang, function(i, item) {
                    const subtotal = parseFloat(item.jml_brg_kontrak) * parseFloat(item.harga);
                    const sisa = parseInt(item.sisa) || 0;
                    const jmlKontrak = parseInt(item.jml_brg_kontrak) || 0;
                    const jmlTerima = parseInt(item.jml_terima) || 0;

                    let maxInput = sisa > 0 ? sisa : jmlKontrak;
                    let initVal = (parseInt(item.termin_ke) === maxTermin) ? sisa : 0;

                    const row = `
                                  <tr>
                                    <td>${i + 1}</td>
                                    <td>${item.kode_barang}</td>
                                    <td>${item.nama_barang}</td>
                                    <td>${jmlKontrak}</td>
                                    <td>${jmlKontrak}</td>
                                    <td>${parseFloat(item.harga).toLocaleString('id-ID')}</td>
                                    <td>${subtotal.toLocaleString('id-ID')}</td>
                                      <input type="hidden" name="jumlah_brg_kontrakRetur[]" value="${jmlKontrak}">
                                      <input type="hidden" name="jumlah_Retur[]" class="form-control jumlah_retur" min="0" max="${maxInput}" value="${jmlKontrak}">
                                      <input type="hidden" name="kode_barangRetur[]" value="${item.kode_barang}">
                                      <input type="hidden" name="termin_keRetur[]" value="${item.termin_ke}">
                                      <input type="hidden" name="max_terminRetur[]" value="${maxTermin}">
                                      <input type="hidden" name="hargaRetur[]" value="${item.harga}">
                                  </tr>`;
                    $tb.append(row);
                  });
                },
                error: function() {
                  showErrorToast('Gagal memuat detail barang.');
                }
              });
            };

            window.showWarningToast = function(msg) {
              if (!msg) return;
              const el = $('#warningToast');
              el.find('.toast-body').text(msg);
              new bootstrap.Toast(el[0]).show();
            };
            window.showSuccessToast = function(msg) {
              if (!msg) return;
              const el = $('#successAlertToast');
              el.find('.toast-body').text(msg);
              new bootstrap.Toast(el[0]).show();
            };
            window.showErrorToast = function(msgs) {
              if (!msgs) return;
              const el = $('#errorAlertToast');
              const html = Array.isArray(msgs) ? msgs.join('<br>') : msgs;
              el.find('.toast-body').html(html);
              new bootstrap.Toast(el[0]).show();
            };
          });
        </script>
        <script>
          // ===== Utilitas format uang (id-ID) =====
          function formatMoney(num) {
            // terima number atau string "10.000,50" / "10000.50"
            if (typeof num === 'string') {
              num = num.replace(/\./g, '').replace(',', '.'); // "10.000,50" -> "10000.50"
            }
            const n = parseFloat(num);
            const safe = Number.isFinite(n) ? n : 0;
            return new Intl.NumberFormat('id-ID', {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2
            }).format(safe);
          }

          // alias error toast jika kamu sudah punya showErrorToast
          function toastErr(msg) {
            if (typeof showErrorToast === 'function') return showErrorToast(msg);
            console.error(msg);
            alert(msg);
          }

          // ===== Hitung subtotal per baris (VIEW) =====
          function recalcRowView($tr) {
            // .inp-harga & .inp-qty adalah <input type="hidden"> yg berisi angka mentah
            const hargaRaw = $tr.find('.inp-harga').val() || '0';
            const qtyRaw = $tr.find('.inp-qty').val() || '0';

            // parse robust: terima "10.000,50" atau "10000.50"
            const harga = parseFloat(hargaRaw.toString().replace(/\./g, '').replace(',', '.')) || 0;
            const qty = parseInt(qtyRaw, 10) || 0;

            const sub = harga * qty;
            $tr.find('.cell-subtotal').text(formatMoney(sub));
            recalcGrandTotalView();
          }

          // ===== Hitung grand total (VIEW) =====
          function recalcGrandTotalView() {
            let total = 0;
            // tabel tujuan adalah #tableDetailKontrakView
            $('#tableDetailKontrakView tbody tr').each(function() {
              const t = ($(this).find('.cell-subtotal').text() || '0')
                .replace(/\./g, '') // hapus ribuan
                .replace(',', '.'); // koma -> titik desimal
              total += parseFloat(t) || 0;
            });
            $('#grandTotalView').text(formatMoney(total));
          }

          // ===== Lihat/View Kontrak (modal read-only + subtotal) =====
          function viewKontrak(id) {
            window.removedDetailIds = []; // jika suatu saat butuh track detail yg dihapus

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
                $('#idViewKontrak').val(resp.header.id || '');
                $('#no_kontrakViewKontrak').val(resp.header.no_kontrak || '');
                $('#no_kontrak_old').val(resp.header.no_kontrak || '');
                $('#no_fakturViewKontrak').val(resp.header.no_faktur || '');
                $('#kode_anggaranViewKontrak').val(resp.header.kode_anggaran || '');
                $('#tgl_awal_kontrakViewKontrak').val(resp.header.tgl_kontrak_awal || '');
                $('#tgl_akhir_kontrakViewKontrak').val(resp.header.tgl_kontrak_akhir || '');
                $('#nama_supplierViewKontrak').val(resp.header.nama_supplier || '');

                // render detail
                const $tb = $('#tableDetailKontrakView tbody').empty();
                (resp.details || []).forEach(function(it, idx) {
                  const hargaNum = +it.harga || 0;
                  const qtyNum = +it.jml_brg_kontrak || 0;

                  const row = `
                              <tr data-type="existing" data-id="${it.id}" data-kode="${it.kode_barang}">
                                <td>${idx + 1}</td>
                                <td>
                                  <strong>${it.kode_barang || ''}</strong>
                                  <input type="hidden" name="id_detail[]" value="${it.id}">
                                  <input type="hidden" name="jml_terima[]" value="${it.jml_brg_terima || 0}">
                                  <input type="hidden" name="exist_kode_barang[]" value="${it.kode_barang || ''}">
                                </td>
                                <td>${it.nama_barang || ''}</td>
                                <td>
                                  ${formatMoney(hargaNum)}
                                  <input type="hidden" class="form-control form-control-sm inp-harga" name="harga[]" value="${hargaNum.toFixed(2)}">
                                </td>
                                <td>
                                  ${qtyNum}
                                  <input type="hidden" class="form-control form-control-sm inp-qty" name="qty[]" value="${qtyNum}">
                                </td>
                                <td class="cell-subtotal">0,00</td>
                              </tr>`;
                  $tb.append(row);
                });

                // hitung subtotal awal
                $('#tableDetailKontrakView tbody tr').each(function() {
                  recalcRowView($(this));
                });

                // event recalculation (jika suatu saat input hidden diganti dinamis)
                $('#tableDetailKontrakView').off('input.recalc')
                  .on('input.recalc', '.inp-harga, .inp-qty', function() {
                    recalcRowView($(this).closest('tr'));
                  });

                $('#modalViewKontrak').modal('show');
              },
              error: function() {
                toastErr('Koneksi gagal');
              }
            });
          }
        </script>
        <?php $this->load->view("template/footer.php") ?>
