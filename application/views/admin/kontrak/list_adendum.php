<?php $this->load->view("template/head.php") ?>
<style>
    .custom-bordered tbody tr {
        border-bottom: 1px solid #dee2e6;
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
                                    <?php if ($this->session->userdata('level') == 'PPK' || $this->session->userdata('level') == 'Super Admin' || $this->session->userdata('level') == 'TPHP') : ?>
                                        <a href="<?php echo base_url('kontrak/index') ?>" class="btn btn-success">Lihat Daftar Kontrak</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <h5 class="card-header">Data Kontrak Adendum</h5>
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
                                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-top-profile" aria-controls="navs-pills-top-profile" aria-selected="false">
                                                <span>Riwayat</span>
                                            </button>
                                        </li>
                                    </ul>

                                    <div class="tab-content">
                                        <div class="tab-pane fade show active" id="navs-pills-top-home" role="tabpanel">
                                            <div class="table-responsive text" id="kontrakTableTphp">
                                                <table id="tblAdendum" class="table table-hover custom-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>No Kontrak</th>
                                                            <th>No Faktur</th>
                                                            <th>Masa Kontrak</th>
                                                            <th>Jumlah Termin</th>
                                                            <th>Created at</th>
                                                            <th>Status</th>
                                                            <th>Aksi</th>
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
                                    <button type="submit" class="btn btn-success" id="btnSaveAddTermin">Simpan</button>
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
                                                            <th style="width:140px">Harga Satuan</th>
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
                                                            <th>No</th>
                                                            <th>Nomor Adendum</th>
                                                            <th>Nomor Kontrak Lama</th>
                                                            <th>Masa Kontrak</th>
                                                            <th>Jumlah Termin</th>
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
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="modalViewAdendum" tabindex="-1" aria-labelledby="modalViewAdendumLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <form id="formViewAdendum" enctype="multipart/form-data" method="post">
                                <div class="modal-header">
                                    <h5 class="modal-title">Detail Kontrak Adendum</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label" for="no_kontrak">Nomor Kontrak</label>
                                            <input type="text" class="form-control" id="id_adendum_view" name="id_adendum_view" hidden>
                                            <input type="text" class="form-control" id="no_kontrak_views" name="no_kontrak_views" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="kode_anggaran">Kode Anggaran</label>
                                            <input type="text" class="form-control" id="kode_anggaran_view" name="kode_anggaran_view" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="tgl_awal_kontrak">Tanggal Awal Kontrak</label>
                                            <input type="date" class="form-control" id="tgl_awal_kontrak_view" name="tgl_awal_kontrak_view" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="tgl_akhir_kontrak">Tanggal Akhir Kontrak</label>
                                            <input type="date" class="form-control" id="tgl_akhir_kontrak_view" name="tgl_akhir_kontrak_view" readonly>
                                        </div>
                                    </div>

                                    <!-- Baris input pemasok & barang -->
                                    <div class="row g-3 align-items-end mt-1">
                                        <div class="col-12 col-md-6">
                                            <label class="form-label" for="tgl_akhir_kontrak">Supplier</label>
                                            <input type="text" class="form-control" id="nama_supplier_views" name="nama_supplier_views" readonly>
                                        </div>
                                    </div>

                                    <hr class="my-3">

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label" for="no_kontrak" id="no_adendum_view">Nomor Adendum Kontrak</label>
                                            <input type="text" class="form-control" id="no_adendum_views" name="no_adendum_views" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="tgl_awal_kontrak">Tanggal Awal Adendum Kontrak</label>
                                            <input type="date" class="form-control" id="tgl_awal_kontrak_view_adendum" name="tgl_awal_kontrak_view_adendum" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="tgl_akhir_kontrak">Tanggal Akhir Adendum Kontrak</label>
                                            <input type="date" class="form-control" id="tgl_akhir_kontrak_view_adendum" name="tgl_akhir_kontrak_view_adendum" readonly>
                                        </div>
                                    </div>

                                    <hr class="my-3">

                                    <!-- Tabel detail -->
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div class="table-responsive text-wrap">
                                                <table id="tableDetailAdendum" class="table table-hover table-bordered align-middle">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th style="width:60px">No</th>
                                                            <th style="width:140px">Kode Barang</th>
                                                            <th>Nama Barang</th>
                                                            <th style="width:140px">Harga Satuan</th>
                                                            <th style="width:140px">Qty</th>
                                                            <th style="width:140px">Subtotal</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <th colspan="5" class="text-end">Total</th>
                                                            <th id="grandTotalViewAdendum">0</th>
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
                        const BASE = '<?= base_url(); ?>';

                        const CSRF_NAME = '<?= $this->security->get_csrf_token_name() ?? "" ?>';
                        const CSRF_HASH = '<?= $this->security->get_csrf_hash() ?? "" ?>';
                        const useCSRF = CSRF_NAME !== "" && CSRF_HASH !== "";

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

                        const dtBelum = $('#tblAdendum').DataTable({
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
                                url: BASE + 'kontrak/getDatatableAdendum',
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
                                    data: 'no_faktur'
                                },
                                {
                                    data: 'masa_kontrak'
                                },
                                {
                                    data: 'jml_termin'
                                },
                                {
                                    data: 'created_at'
                                },
                                {
                                    data: 'status',
                                    orderable: false,
                                    searchable: false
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
                                    // Header "Aksi" tetapi field dari controller adalah 'status' (ikon cek)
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



                        $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
                            const target = $(e.target).data('bsTarget');
                            if (target === '#navs-pills-top-profile') initRiwayat();
                            $.fn.dataTable.tables({
                                    visible: true,
                                    api: true
                                })
                                .columns.adjust().responsive.recalc();
                        });

                        $('#kode_barang').on('click', function() {
                            $(this).select2('open');
                        });


                        $('#formAddAdendum').on('submit', function(e) {
                            e.preventDefault();

                            const $form = $(this);
                            const $btn = $form.find('button[type="submit"]');
                            const originalHtml = $btn.html();

                            $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i>Memproses...');

                            $.ajax({
                                url: '<?= base_url("kontrak/addAdendum") ?>',
                                type: 'POST',
                                data: $form.serialize(),
                                dataType: 'json',
                                success: function(response) {
                                    if (response.status === true) {
                                        $('#modalAddAdendum').modal('hide');
                                        $('#tblAdendum').DataTable().ajax.reload(null, false);
                                        showSuccessToast(response.message || 'Data Adendum berhasil disimpan');
                                    } else {
                                        showErrorToast('Gagal menyimpan Adendum: ' + (response.message || 'Unknown error'));
                                    }
                                },
                                error: function(xhr) {
                                    showErrorToast('Terjadi kesalahan saat memproses data. ' + (xhr.statusText || ''));
                                },
                                complete: function() {
                                    $btn.prop('disabled', false).html(originalHtml);
                                }
                            });
                        });

                        $('#formEditKontrak').on('submit', function(e) {
                            e.preventDefault();

                            const $form = $(this);
                            const $btn = $form.find('button[type="submit"]');
                            const originalHtml = $btn.html();

                            $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i>Memproses...');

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
                                        $('#tblAdendum').DataTable().ajax.reload(null, false);
                                    } else {
                                        toastErr(res && res.message ? res.message : 'Gagal menyimpan.');
                                    }
                                },
                                error: function() {
                                    toastErr('Koneksi gagal');
                                },
                                complete: function() {
                                    $btn.prop('disabled', false).html(originalHtml);
                                }
                            });
                        });

                        $('#btnBarangMasuk').off('click').on('click', function(e) {
                            e.preventDefault();

                            const $form = $(this);
                            const $btn = $form.find('button[type="submit"]');
                            const originalHtml = $btn.html();

                            $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i>Memproses...');

                            const jumlahMasuk = [];
                            const kodeBarang = [];
                            const harga = [];
                            const jmlBrgKontrak = [];
                            const pesanErrors = [];

                            let adaMasukan = false;

                            $('#tableDetailBarang tbody tr').each(function() {
                                const $tr = $(this);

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
                                } else if (jumlah > maxSisa) {
                                    pesanErrors.push(`Jumlah untuk ${kode} melebihi sisa yang boleh diterima (${maxSisa}).`);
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
                            }

                            if (pesanErrors.length) {
                                showErrorToast(pesanErrors.join('<br>'));
                                return;
                            }

                            const payload = {
                                id_kontrak: $('#id_kontrakProses').val(),
                                termin_ke: $('#termin_ke').val(),
                                id_termin: $('#id_termin').val(),
                                no_faktur: $('#no_fakturProses').val(),
                                tgl_terima: $('#tgl_barang_terimaProses').val(),
                                jml_brg_kontrak: jmlBrgKontrak,
                                jumlah_masuk: jumlahMasuk,
                                kode_barang: kodeBarang,
                                harga: harga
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
                                    }
                                },
                                error: function() {
                                    showErrorToast('Terjadi kesalahan saat menyimpan!');
                                },
                                complete: function() {
                                    $btn.prop('disabled', false).html(originalHtml);
                                }
                            });
                        });

                        $('#formAddTermin').on('submit', function(e) {
                            e.preventDefault();
                            const $form = $(this);
                            const $btn = $form.find('button[type="submit"]');
                            const originalHtml = $btn.html();

                            $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i>Memproses...');

                            var data_barang = [];
                            $('#tblBarangKontrak tbody tr').each(function() {
                                var row = {
                                    kode_barang: $(this).find('.kode_barang').text(),
                                    nama_barang: $(this).find('.nama_barang').text(),
                                    jml_brg_kontrak: $(this).find('.jml_kontrak').text(),
                                    harga: $(this).find('.harga').text()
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
                                        $('#tblAdendum').DataTable().ajax.reload(null, false);
                                        showSuccessToast('Data berhasil disimpan');
                                    } else {
                                        showErrorToast('Gagal menyimpan data: ' + response.message);
                                    }
                                },
                                error: function() {
                                    showErrorToast('Terjadi kesalahan saat mengirim data.');
                                },
                                complete: function() {
                                    $btn.prop('disabled', false).html(originalHtml);
                                }
                            });
                        });

                        $('#formEditTermin').on('submit', function(e) {
                            e.preventDefault();

                            const $form = $(this);
                            const $btn = $form.find('button[type="submit"]');
                            const originalHtml = $btn.html();

                            $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i>Memproses...');

                            $.ajax({
                                url: '<?= base_url("kontrak/update_termin") ?>',
                                type: 'POST',
                                data: $form.serialize(),
                                dataType: 'json',
                                success: function(response) {
                                    if (response.status === true) {
                                        $('#modalEditTermin').modal('hide');
                                        $('#tblAdendum').DataTable().ajax.reload(null, false);
                                        showSuccessToast('Data berhasil diperbarui');
                                    } else {
                                        showErrorToast('Gagal memperbarui termin: ' + response.message);
                                    }
                                },
                                error: function() {
                                    showErrorToast('Terjadi kesalahan saat memproses data.');
                                },
                                complete: function() {
                                    $btn.prop('disabled', false).html(originalHtml);
                                }
                            });
                        });


                        $('#formKonfirmKirim').on('submit', function(e) {
                            e.preventDefault();

                            const $form = $(this);
                            const $btn = $form.find('button[type="submit"]');
                            const originalHtml = $btn.html();

                            $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i>Memproses...');

                            $.ajax({
                                url: '<?= base_url("kontrak/kirim_tphp") ?>',
                                type: 'POST',
                                data: $form.serialize(),
                                dataType: 'json',
                                success: function(response) {
                                    if (response.status === true) {
                                        $('#modalKonfirmKirim').modal('hide');
                                        $('#tblAdendum').DataTable().ajax.reload(null, false);
                                        showSuccessToast('Kontrak berhasil dikirim ke TPHP');
                                    } else {
                                        showErrorToast('Gagal mengirim kontrak: ' + response.message);
                                    }
                                },
                                error: function() {
                                    showErrorToast('Terjadi kesalahan saat memproses data.');
                                },
                                complete: function() {
                                    $btn.prop('disabled', false).html(originalHtml);
                                }
                            });
                        });

                        $('#btnBarangRetur').off('click').on('click', function(e) {
                            e.preventDefault();

                            const payload = {
                                id_kontrak: $('#id_kontrakRetur').val(),
                                no_kontrak: $('#no_kontrakRetur').val(),
                                tgl_retur: $('#tgl_barang_terimaRetur').val(),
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
                                        dtBelum.ajax.reload(null, false);
                                        if (dtRiwayat) dtRiwayat.ajax.reload(null, false);
                                    } else {
                                        showErrorToast(res.message || 'Gagal retur kontrak!');
                                    }
                                },
                                error: function() {
                                    showErrorToast('Terjadi kesalahan saat menyimpan!');
                                }
                            });
                        });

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

                                    $('#nama_supplierProses').val(resp.dataSupplier.nama_supplier);

                                    const maxTermin = parseInt(resp.maxTermin.termin_ke) || 0;
                                    const $tb = $('#tableDetailBarang tbody').empty();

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
                                    <td>${jmlTerima}</td>
                                    <td>${sisa}</td>
                                    <td>${parseFloat(item.harga).toLocaleString('id-ID')}</td>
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
                                },
                                error: function() {
                                    showErrorToast('Gagal memuat detail barang.');
                                }
                            });
                        };

                        window.returToPpk = function(id) {
                            $('#tableDetailBarangRetur tbody').empty();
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
                    let removedDetailIds = [];
                    let removedDetailKodes = [];

                    function addTermin(no_faktur, no_kontrak, id) {
                        $.ajax({
                            url: '<?= base_url("kontrak/get_detail_kontrak_termin") ?>',
                            type: 'POST',
                            data: {
                                no_faktur: no_faktur,
                                no_kontrak: no_kontrak,
                                id: id
                            },
                            dataType: 'json',
                            success: function(response) {
                                $('#modalAddTermin').modal('show');
                                $('#formAddTermin')[0].reset();

                                $('#no_kontrak').val(response.no_kontrak);
                                $('#no_faktur').val(response.no_faktur);
                                $('#id_kontrak').val(response.id_kontrak);
                                $('#tblBarangKontrak tbody').empty();

                                $.each(response.detail, function(index, value) {
                                    var row = `
                                                <tr>
                                                    <td class="kode_barang">${value.kode_barang}</td>
                                                    <td class="jml_kontrak">${value.jml_brg_kontrak}</td>
                                                    <td class="harga">${value.harga}</td>
                                                </tr>
                                                `;
                                    $('#tblBarangKontrak tbody').append(row);
                                });
                            }
                        });
                    }

                    function editTermin(id_termin) {
                        $.ajax({
                            url: '<?= base_url("kontrak/get_detail_kontrak_termin_edit") ?>',
                            type: 'GET',
                            data: {
                                id_termin: id_termin,
                            },
                            dataType: 'json',
                            success: function(response) {
                                $('#modalEditTermin').modal('show');
                                $('#formEditTermin')[0].reset();

                                $('#no_kontrakEdit').val(response.no_kontrak);
                                $('#no_fakturEdit').val(response.no_faktur);
                                $('#jml_terminEdit').val(response.jml_termin);
                                $('#id_kontrakEdit').val(response.id_kontrak);
                                $('#keteranganEdit').val(response.keterangan);
                                $('#id_terminEdit').val(response.id_termin);
                            }
                        });
                    }

                    function sendToTPHP(no_faktur, no_kontrak, id) {
                        $.ajax({
                            url: '<?= base_url("kontrak/get_detail_kontrak_termin") ?>',
                            type: 'POST',
                            data: {
                                no_faktur: no_faktur,
                                no_kontrak: no_kontrak,
                                id: id
                            },
                            dataType: 'json',
                            success: function(response) {
                                $('#modalKonfirmKirim').modal('show');

                                $('#formKonfirmKirim')[0].reset();

                                $('#no_kontrak_kirim').val(response.no_kontrak);
                                $('#no_faktur_kirim').val(response.no_faktur);
                                $('#id_kontrak_kirim').val(response.id_kontrak);
                                $('#no_kontrak_span').text(response.no_kontrak);
                            }
                        });
                    }

                    function toastErr(msg) {
                        if (typeof showErrorToast === 'function') return showErrorToast(msg);
                        console.error(msg);
                        alert(msg);
                    }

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
                        const harga = parseFloat(($tr.find('.inp-harga').val() || '0').replace(',', '.'));
                        const qty = parseInt($tr.find('.inp-qty').val() || '0', 10);
                        const sub = (isNaN(harga) ? 0 : harga) * (isNaN(qty) ? 0 : qty);
                        $tr.find('.cell-subtotal').text(formatMoney(sub));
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
                            // prioritas data-kode
                            let k = $(this).data('kode');
                            if (!k) {
                                // fallback ke hidden inputs / teks cell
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

                        // 🔒 Cek duplikat (existing/new, case-insensitive, trim-safe)
                        const $exists = findRowByKodeKontrak(kodeNorm);
                        if ($exists) {
                            toastWarn('Barang sudah ada di daftar kontrak. Ubah jumlah/harga pada baris tersebut.');
                            highlightRow($exists);
                            return;
                        }

                        // Tambah baris baru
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
                                                    <input type="text" name="exist_kode_barang[]" value="${it.kode_barang || ''}">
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
                                                        <input type="number" class="form-control form-control-sm inp-harga" name="harga[]" min="0" step="0.01" value="${(+it.harga || 0).toFixed(2)}">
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

                                    // hitung subtotal awal
                                    $('#tableDetailKontrak tbody tr').each(function() {
                                        recalcRow($(this));
                                    });

                                    // event input untuk hitung ulang
                                    $('#tableDetailKontrak').off('input.recalc').on('input.recalc', '.inp-harga, .inp-qty', function() {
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
                                                        <input type="number" class="form-control form-control-sm inp-harga" name="harga[]" min="0" step="0.01" value="${(+it.harga || 0).toFixed(2)}">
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

                                    // hitung subtotal awal
                                    $('#tableDetailKontrak tbody tr').each(function() {
                                        recalcRow($(this));
                                    });

                                    // event input untuk hitung ulang
                                    $('#tableDetailKontrak').off('input.recalc').on('input.recalc', '.inp-harga, .inp-qty', function() {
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
                                },
                                {
                                    data: 'aksi',
                                    className: 'text-center',
                                    width: '80px'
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

                    function recalcRowViewAdendum($tr) {
                        const harga = parseFloat(($tr.find('.inp-harga').val() || '0').replace(',', '.'));
                        const qty = parseInt($tr.find('.inp-qty').val() || '0', 10);
                        const sub = (isNaN(harga) ? 0 : harga) * (isNaN(qty) ? 0 : qty);
                        $tr.find('.cell-subtotal').text(formatMoney(sub));
                        recalcGrandTotalViewAdendum();
                    }

                    function recalcGrandTotalViewAdendum() {
                        let total = 0;
                        $('#tableDetailAdendum tbody tr').each(function() {
                            const t = ($(this).find('.cell-subtotal').text() || '0')
                                .replace(/\./g, '')
                            total += parseFloat(t) || 0;
                        });
                        $('#grandTotalViewAdendum').text(formatMoney(total));
                    }

                    function viewDetailAdendum(id) {
                        removedDetailIds = [];
                        $('#tableDetailAdendum tbody').empty();

                        $.ajax({
                            url: '<?= base_url("kontrak/getDetailAdendum"); ?>',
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
                                $('#id_adendum_view').val(resp.header.id);
                                $('#no_kontrak_views').val(resp.header.no_kontrak);
                                $('#no_adendum_views').val(resp.header.no_adendum);
                                $('#kode_anggaran_view').val(resp.header.kode_anggaran || '');
                                $('#tgl_awal_kontrak_view').val(resp.header.tgl_awal_adendum || '');
                                $('#tgl_akhir_kontrak_view').val(resp.header.tgl_akhir_adendum || '');
                                $('#nama_supplier_views').val(resp.header.nama_supplier || '');
                                $('#tgl_awal_kontrak_view_adendum').val(resp.header.tgl_awal_adendum || '');
                                $('#tgl_akhir_kontrak_view_adendum').val(resp.header.tgl_akhir_adendum || '');

                                // render detail
                                const $tb = $('#tableDetailAdendum tbody');
                                (resp.details || []).forEach(function(it, idx) {
                                    const row = `
                                                <tr data-type="existing" data-id="${it.id}" data-kode="${it.kode_barang}">
                                                    <td>${idx+1}</td>
                                                    <td><strong>${it.kode_barang}</strong>
                                                        <input type="hidden" name="id_detail[]" value="${it.id}">
                                                        <input type="hidden" name="jml_terima[]" value="${it.jml_brg_terima || 0}">
                                                        <input type="text" name="exist_kode_barang[]" value="${it.kode_barang}">
                                                    </td>
                                                    <td>${it.nama_barang || ''}
                                                    <input type="hidden" class="form-control form-control-sm inp-harga" name="harga[]" min="0" step="0.01" value="${(+it.harga || 0).toFixed(2)}">
                                                    <input type="hidden" class="form-control form-control-sm inp-qty" name="qty[]" min="0" step="1" value="${it.jml_brg_adendum || 0}">
                                                    </td>
                                                    <td>${it.harga || ''}</td>
                                                    <td>${it.jml_brg_adendum || 0}</td>                                
                                                    <td class="cell-subtotal">0,00</td>
                                                </tr>`;
                                    $tb.append(row);
                                });

                                // hitung subtotal awal
                                $('#tableDetailAdendum tbody tr').each(function() {
                                    recalcRowViewAdendum($(this));
                                });

                                // event input untuk hitung ulang
                                $('#tableDetailAdendum').off('input.recalc').on('input.recalc', '.inp-harga, .inp-qty', function() {
                                    recalcRowViewAdendum($(this).closest('tr'));
                                });

                                $('#modalViewAdendum').modal('show');
                            },
                            error: function() {
                                toastErr('Koneksi gagal');
                            }
                        });
                    }

                    function hapusKontrak(id, no_kontrak, el) {
                        if (!confirm(`Yakin hapus kontrak ${no_kontrak}?`)) return;

                        $.ajax({
                                url: '<?= base_url("kontrak/hapus_kontrak") ?>',
                                type: 'POST',
                                dataType: 'json',
                                data: {
                                    id: id,
                                    no_kontrak: no_kontrak
                                }
                            })
                            .done(function(res) {
                                if (res && res.status) {
                                    if (typeof showSuccessToast === 'function') showSuccessToast('Data kontrak berhasil dihapus!');
                                    if (el) {
                                        $(el).closest('tr').remove();
                                    }
                                } else {
                                    if (typeof showErrorToast === 'function') showErrorToast(res && res.message ? res.message : 'Gagal menghapus kontrak.');
                                }
                            })
                            .fail(function() {
                                if (typeof showErrorToast === 'function') showErrorToast('Koneksi gagal. Coba lagi.');
                            });
                    }
                </script>
                <?php $this->load->view("template/footer.php") ?>