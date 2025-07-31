    <?php $this->load->view("template/head.php") ?>
    <style>
        #modalStokOpname .modal-dialog {
            max-width: 100%;
            margin: 0;
        }

        #modalStokOpname .modal-content {
            height: auto;
        }

        #tabelStokOpname_wrapper {
            overflow-x: auto;
        }

        #tabelStokOpname {
            white-space: nowrap;
            width: 100% !important;
        }

        #progressBar {
            transition: width 0.3s ease-in-out;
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
                    <div class="content-wrapper">
                        <div class="container-xxl flex-grow-1 container-p-y">

                            <!-- Basic Layout & Basic with Icons -->
                            <div class="row">
                                <!-- Basic Layout -->
                                <div class="col-xxl">
                                    <div class="card mb-4">
                                        <div class="card-header d-flex align-items-center justify-content-between">
                                            <h5 class="mb-0">Proses Opname Barang</h5>
                                            <small class="text-muted float-end">
                                                <div class="col-sm-10 offset-sm-2 text-danger" id="error_message"></div>
                                            </small>
                                        </div>
                                        <div class="card-body">
                                            <div class="col-sm-100">
                                                <button class="btn btn-warning" onclick="aktifStokOpname()">
                                                    <i class='bx bx-cog'></i>Mulai Stock Opname
                                                </button>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-sm-100">
                                                    <div class="table-responsive">
                                                        <table class="table table-hover">
                                                            <thead>
                                                                <tr>
                                                                    <th>No</th>
                                                                    <th>Nama Pegawai</th>
                                                                    <th>Tgl Mulai Opname</th>
                                                                    <th>Tgl Selesai Opname</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="prosesOpname">
                                                                <tr>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="modalDetailSesiOpname" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-xl modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Detail Sesi Opname</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Kode Barang</th>
                                                <th>Nama Barang</th>
                                                <th>Satuan</th>
                                                <th>No Batch</th>
                                                <th>Stok Sistem</th>
                                                <th>Stok Fisik</th>
                                                <th>Selisih</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tbodyDetailSesiOpname"></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="modalStokOpname" tabindex="-1" aria-labelledby="modalStokOpnameLabel" aria-hidden="true">
                        <div class="modal-dialog modal-fullscreen">
                            <div class="modal-content">
                                <form id="form_edit_retur" enctype="multipart/form-data" method="post">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalStokOpnameLabel">Stok Opname Gudang <td for="smallInput" class="form-label">
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" onclick="loadSesiOpname();" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="text" class="form-control" id="id_ses_opname_dari_modal_stok_opname" name="id_ses_opname_dari_modal_stok_opname" hidden>
                                        <div class="row mb-3">
                                            <div class="col-sm-100">
                                                <button type="button" class="btn btn-primary" onclick="viewAddBarang()">Tambah Barang</button>
                                            </div>
                                            <div class="table text-nowarp">
                                                <table id="tabelStokOpname" class="table table-striped">
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>Kode Barang</th>
                                                            <th>Nama Barang</th>
                                                            <th>Satuan</th>
                                                            <th>Stok Sistem</th>
                                                            <th>Stok Fisik</th>
                                                            <th>Selisih</th>
                                                            <th>No Batch</th>
                                                            <th>Tgl Pengadaan</th>
                                                            <th>No Kontrak</th>
                                                            <th>Harga</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="progress mt-3" id="progressBarContainer" style="display: none;">
                                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-success text-center" role="progressbar" style="width: 0%;" id="progressBar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                                0%
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" onclick="selesaiOpname()" class="btn btn-warning">Selesai Opname</button>
                                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" onclick="loadSesiOpname();">Close</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="modalViewBarang" tabindex="-1" aria-labelledby="modalViewBarangLabel" aria-hidden="true">
                        <div class="modal-dialog modal-xl">
                            <div class="modal-content">
                                <form id="form_opname_barang" enctype="multipart/form-data" method="post">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalViewBarangLabel">Detail Stok <td for="smallInput" class="form-label">
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label for="kode_barang" class="form-label">Kode Barang</label>
                                                <input type="text" class="form-control" id="kode_barang" name="kode_barang" readonly>
                                                <input type="text" class="form-control" id="id_ses_opname" name="id_ses_opname" hidden>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="nama_barang" class="form-label">Nama Barang</label>
                                                <input type="text" class="form-control" id="nama_barang" name="nama_barang" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="satuan" class="form-label">Satuan</label>
                                                <input type="text" class="form-control" id="satuan" name="satuan" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="no_batch" class="form-label">No. Batch</label>
                                                <input type="text" class="form-control" id="no_batch" name="no_batch" readonly>
                                                <input type="text" hidden class="form-control" id="id_batch" name="id_batch" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="tgl_pengadaan" class="form-label">Tgl Pengadaan</label>
                                                <input type="text" class="form-control" id="tgl_pengadaan" name="tgl_pengadaan" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="no_kontrak" class="form-label">No. Kontrak</label>
                                                <input type="text" class="form-control" id="no_kontrak" name="no_kontrak" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="harga" class="form-label">Harga</label>
                                                <input type="text" class="form-control" id="harga" name="harga" readonly>
                                            </div>
                                            <div class="col-md-8">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="stok_batch" class="form-label">Stok Sistem</label>
                                                <input type="text" class="form-control" id="stok_batch" name="stok_batch" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="selisih" class="form-label">Selisih</label>
                                                <input type="text" class="form-control" id="selisih" name="selisih" readonly>
                                            </div>
                                            <div class="col-md-4">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="stok_fisik" class="form-label">Stok Fisik</label>
                                                <input type="text" class="form-control" id="stok_fisik" name="stok_fisik">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-success" data-bs-dismiss="modal">Simpan</button>
                                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="modalAddBarang" tabindex="-1" aria-labelledby="modalAddBarangLabel" aria-hidden="true">
                        <div class="modal-dialog modal-xl">
                            <div class="modal-content">
                                <form id="formAddBarang" enctype="multipart/form-data" method="post">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalAddBarangLabel">Tambah Barang<td for="smallInput" class="form-label">
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="text" class="form-control" id="id_ses_opnameAdd" name="id_ses_opnameAdd" hidden>
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label" for="kode_barang_sel">Pilih Barang</label>
                                                <select class="form-control" id="kode_barang_sel" name="kode_barang_sel"></select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="tgl_pengadaanAdd" class="form-label">Tgl Barang Masuk</label>
                                                <input type="date" class="form-control" id="tgl_pengadaanAdd" name="tgl_pengadaanAdd">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="satuanAdd" class="form-label">Satuan</label>
                                                <input type="text" class="form-control" id="satuanAdd" name="satuanAdd" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="no_batchAdd" class="form-label">No. Batch</label>
                                                <input type="text" class="form-control" id="no_batchAdd" name="no_batchAdd" readonly>
                                            </div>
                                            <div class="col-md-8">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="no_kontrak" class="form-label">No. Kontrak</label>
                                                <select class="form-control" id="no_kontrak_sel" name="no_kontrak_sel"></select>
                                                <input type="text" class="form-control" id="no_fakturAdd" name="no_fakturAdd" hidden>
                                                <input type="text" class="form-control" id="id_supplierAdd" name="id_supplierAdd" hidden>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="stok_batchAdd" class="form-label">Stok Sistem</label>
                                                <input type="text" class="form-control" id="stok_batchAdd" name="stok_batchAdd" value="0" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="selisihAdd" class="form-label">Selisih</label>
                                                <input type="text" class="form-control" id="selisihAdd" name="selisihAdd" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="stok_fisikAdd" class="form-label">Stok Fisik</label>
                                                <input type="text" class="form-control" id="stok_fisikAdd" name="stok_fisikAdd">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="hargaAdd" class="form-label">Harga Satuan</label>
                                                <input type="text" class="form-control" id="hargaAdd" name="hargaAdd">
                                            </div>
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
                    <?php if ($this->session->flashdata('error')) : ?>
                        <div id="errorToast" class="bs-toast toast toast-placement-ex m-2 fade bg-danger top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
                            <div class="toast-header">
                                <i class="bx bxs-error-alt"> </i>
                                <div class="me-auto fw-semibold"> Alert</div>
                                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                            </div>
                            <div class="toast-body"><?= $this->session->flashdata('error'); ?></div>
                        </div>
                    <?php endif; ?>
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

                    <div id="validasiToast" class="bs-toast toast toast-placement-ex m-2 fade bg-danger top-0 end-0 hide" role="alert" aria-live="assertive" aria-atomic="true" data-delay="2000">
                        <div class="toast-header">
                            <i class="bx bxs-check-square"></i>
                            <div class="me-auto fw-semibold">Alert</div>
                            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                        <div class="toast-body"></div>
                    </div>


                    <div id="loadingSpinner" style="display: none; position: fixed; z-index: 9999; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(255,255,255,0.7); text-align: center; padding-top: 20%;">
                        <div class="spinner-border text-success" role="status" style="width: 4rem; height: 4rem;">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p id="spinnerText" class="mt-3">Mohon Tunggu...</p>
                    </div>
                    <script src="<?php echo base_url('assets/js/select2.min.js'); ?>"></script>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const hargaInput = document.getElementById('hargaAdd');
                            const stokFisikInput = document.getElementById('stok_fisikAdd');

                            hargaInput.addEventListener('input', function(e) {
                                let value = e.target.value.replace(/\./g, '').replace(/\D/g, '');
                                if (value) {
                                    e.target.value = new Intl.NumberFormat('id-ID').format(value);
                                } else {
                                    e.target.value = '';
                                }
                            });
                        });

                        $(document).ready(function() {
                            $('.js-example-responsive').select2({
                                focusOnOpen: true
                            });
                            $('#modalAddBarang').on('shown.bs.modal', function() {
                                $('#kode_barang_sel').select2({
                                    dropdownParent: $('#modalAddBarang'),
                                    placeholder: 'Ketik nama atau kode barang',
                                    ajax: {
                                        url: '<?php echo base_url('opname/search_barang'); ?>',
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

                                $('#kode_barang_sel').on('select2:select', function(e) {
                                    var kode_barang = e.params.data.id;
                                    console.log('Barang dipilih:', kode_barang);

                                    $.ajax({
                                        url: '<?php echo site_url('opname/cari_barangDetail'); ?>',
                                        type: 'POST',
                                        data: {
                                            kode_barang: kode_barang
                                        },
                                        dataType: 'json',
                                        success: function(data) {
                                            $('#satuanAdd').val(data.satuan);
                                            $('#no_batchAdd').val(data.no_batch);
                                        }
                                    });
                                });

                                $('#no_kontrak_sel').select2({
                                    placeholder: 'Ketik nomor kontrak',
                                    ajax: {
                                        url: '<?php echo base_url('opname/search_kontrak'); ?>',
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
                                    dropdownParent: $('#modalAddBarang')
                                });

                                $('#no_kontrak_sel').on('select2:select', function(e) {
                                    var no_faktur = e.params.data.no_faktur;
                                    var id_supplier = e.params.data.id_supplier;
                                    $('#no_fakturAdd').val(no_faktur);
                                    $('#id_supplierAdd').val(id_supplier);
                                });
                            });

                            loadSesiOpname();
                            $('#form_opname_barang').on('submit', function(e) {
                                e.preventDefault();

                                $('#spinnerText').text('Memproses data...');
                                $('#loadingSpinner').show();

                                var formData = $(this).serialize();

                                $.ajax({
                                    url: '<?php echo base_url('opname/proses_opname'); ?>',
                                    type: 'POST',
                                    data: formData,
                                    dataType: 'json',
                                    success: function(response) {
                                        if (response.status === true) {
                                            showToast('Stok opname tersimpan!', 'success');
                                            $('#modalViewBarang').modal('hide');
                                            tampilkanDataStokOpname();
                                            setTimeout(function() {
                                                $('#loadingSpinner').hide();
                                            }, 500);

                                        } else {
                                            showToast('Gagal menyimpan data! ' + (response.message || ''), 'danger');
                                            tampilkanDataStokOpname();
                                            setTimeout(function() {
                                                $('#loadingSpinner').hide();
                                            }, 500);
                                        }
                                    },
                                    error: function(xhr, status, error) {
                                        showToast('Terjadi kesalahan saat menyimpan data!', 'danger');
                                        console.error('AJAX Error (Simpan Item Opname):', status, error, xhr.responseText);
                                        tampilkanDataStokOpname();
                                        setTimeout(function() {
                                            $('#loadingSpinner').hide();
                                        }, 500);
                                    }
                                });
                            });

                            $('#formAddBarang').on('submit', function(e) {
                                e.preventDefault();

                                let harga = $('#hargaAdd').val();
                                let stokFisik = $('#stok_fisikAdd').val();
                                let kodeBarang = $('#kode_barang_sel').val();
                                let tglMasukBarang = $('#tgl_pengadaanAdd').val();
                                let noKontrak = $('#no_kontrak_sel').val();

                                if (!kodeBarang) {
                                    showToast('Kode barang harus dipilih!', 'danger');
                                    return;
                                }
                                if (tglMasukBarang.trim() === '') {
                                    showToast('Tanggal masuk barang tidak boleh kosong!', 'danger');
                                    return;
                                }
                                if (stokFisik.trim() === '') {
                                    showToast('Stok fisik tidak boleh kosong!', 'danger');
                                    return;
                                }
                                if (!noKontrak) {
                                    showToast('Silahkan pilih Kontrak Tanpa Nomor', 'danger');
                                    return;
                                }
                                if (harga.trim() === '') {
                                    showToast('Harga tidak boleh kosong!', 'danger');
                                    return;
                                }

                                $('#spinnerText').text('Mohon Tunggu...');
                                $('#loadingSpinner').show();

                                var formData = $(this).serialize();

                                $.ajax({
                                    url: '<?php echo base_url('opname/prosesBarangMasuk'); ?>',
                                    type: 'POST',
                                    data: formData,
                                    dataType: 'json',
                                    success: function(response) {
                                        if (response.status === true) {
                                            showToast('Data Barang berhasil di tambah!', 'success');
                                            $('#modalAddBarang').modal('hide');
                                            tampilkanDataStokOpname();
                                            setTimeout(function() {
                                                $('#loadingSpinner').hide();
                                            }, 500);

                                        } else {
                                            showToast('Gagal menyimpan data! ' + (response.message || ''), 'danger');
                                            tampilkanDataStokOpname();
                                            setTimeout(function() {
                                                $('#loadingSpinner').hide();
                                            }, 500);
                                        }
                                    },
                                    error: function(xhr, status, error) {
                                        showToast('Terjadi kesalahan saat menyimpan data!', 'danger');
                                        console.error('AJAX Error (Simpan Item Opname):', status, error, xhr.responseText);
                                        tampilkanDataStokOpname();
                                        setTimeout(function() {
                                            $('#loadingSpinner').hide();
                                        }, 500);
                                    }
                                });
                            });

                            window.selesaiOpname = function() {
                                $('#spinnerText').text('Mohon Tunggu Sedang Memproses data...');
                                $('#loadingSpinner').show();

                                var idSesiOpnameAktif = $('#id_ses_opname_dari_modal_stok_opname').val();
                                if (!idSesiOpnameAktif) {
                                    idSesiOpnameAktif = $('#id_ses_opname').val();
                                }

                                if (!idSesiOpnameAktif) {
                                    showToast('ID Sesi Opname aktif tidak ditemukan. Tidak dapat menyelesaikan proses.', 'danger');
                                    $('#loadingSpinner').hide();
                                    loadSesiOpname();
                                    return;
                                }

                                var postData = {
                                    id_ses_opname_aktif: idSesiOpnameAktif
                                };

                                $.ajax({
                                    url: '<?php echo base_url('opname/updateStokOpname'); ?>',
                                    type: 'POST',
                                    data: postData,
                                    dataType: 'json',
                                    success: function(response) {
                                        if (response.status === 'success') {
                                            console.log('Update stok massal berhasil:', response.message);
                                            $('#modalStokOpname').modal('hide');
                                            showToast('Sesi opname berhasil diselesaikan dan stok barang diperbarui!', 'success');
                                        } else if (response.status === 'warning') {
                                            showToast(response.message, 'warning');
                                        } else {
                                            showToast('Gagal menyelesaikan opname! ' + (response.message || ''), 'danger');
                                            if (response.errors) {
                                                console.error('Detail error:', response.errors);
                                            }
                                        }
                                        setTimeout(function() {
                                            $('#loadingSpinner').hide();
                                        }, 1000);
                                        loadSesiOpname();
                                    },
                                    error: function(xhr, status, error) {
                                        showToast('Terjadi kesalahan server saat menyelesaikan opname!', 'danger');
                                        console.error('AJAX Error (Selesai Opname):', status, error, xhr.responseText);
                                        $('#loadingSpinner').hide();
                                    }
                                });
                            };

                            $('#stok_fisik').on('keyup change', function() {
                                var stokSistem = parseFloat($('#stok_batch').val()) || 0;
                                var stokFisik = parseFloat($(this).val()) || 0;
                                var selisih = stokFisik - stokSistem;
                                $('#selisih').val(selisih);
                            });

                            $('#stok_fisikAdd').on('keyup change', function() {
                                var stokSistem = parseFloat($('#stok_batchAdd').val()) || 0;
                                var stokFisik = parseFloat($(this).val()) || 0;
                                var selisih = stokFisik - stokSistem;
                                $('#selisihAdd').val(selisih);
                            });



                            // function startProgressPolling() {
                            //     $('#progressBarContainer').show();
                            //     $('#progressBar').css('width', '0%').attr('aria-valuenow', 0);
                            //     $('#modalStokOpname .modal-footer button, #modalStokOpname .btn-close, #modalStokOpname .btn-opname-action').prop('disabled', true);
                            //     let currentProgress = 0;
                            //     let polling;

                            //     polling = setInterval(function() {
                            //         $.get('<?php echo base_url('opname/getProgressOpname'); ?>', function(res) {
                            //                 let targetProgress = res.progress;

                            //                 if (currentProgress < targetProgress) {
                            //                     currentProgress = Math.min(currentProgress + 10, targetProgress);
                            //                 }

                            //                 $('#progressBar')
                            //                     .css('width', currentProgress + '%')
                            //                     .attr('aria-valuenow', currentProgress)
                            //                     .text(currentProgress + '%');

                            //                 if (res.status === 'done' && currentProgress >= 100) {
                            //                     clearInterval(polling);

                            //                     setTimeout(() => {
                            //                         $('#progressBarContainer').hide();
                            //                         $('#progressBar').css('width', '0%');
                            //                         $('#modalStokOpname .modal-footer button, #modalStokOpname .btn-close, #modalStokOpname .btn-opname-action').prop('disabled', false);
                            //                         $('#modalStokOpname').modal('hide');
                            //                         showToast('Sesi opname berhasil diselesaikan dan stok barang diperbarui!', 'success');
                            //                     }, 500);
                            //                 }
                            //             })
                            //             .fail(function() {
                            //                 clearInterval(polling);
                            //                 showToast('Gagal mengambil progres dari server. Silakan coba lagi atau periksa koneksi.', 'danger');
                            //             });
                            //     }, 200);
                            // }
                        });


                        function loadSesiOpname() {
                            $.ajax({
                                url: "<?php echo base_url('opname/getSesiOpnameAjax'); ?>",
                                type: "GET",
                                dataType: "json",
                                success: function(response) {
                                    if (response.status) {
                                        $('#id_ses_opname_dari_modal_stok_opname').val(response.data[0].id);
                                        let rows = '';
                                        response.data.forEach(function(item, index) {
                                            const tombol = (item.tgl_selesai && item.tgl_selesai !== "0000-00-00 00:00:00") ?
                                                `<button class="btn btn-info btn-sm" onclick="lihatDetailOpname(${item.id})"><i class='bx bx-spreadsheet'></i></button>
                                            <button class="btn btn-info btn-sm" onclick="printLapOpnameBySesi(${item.id})"><i class='bx bx-printer'></i></button>` :
                                                '';



                                            rows += `
                                                            <tr>
                                                                <td>${index + 1}</td>
                                                                <td>${item.nama_pegawai}</td>
                                                                <td>${item.tgl_aktif}</td>
                                                                <td>${item.tgl_selesai}</td>
                                                                <td>${tombol}</td>
                                                            </tr>
                                                        `;
                                        });
                                        $('#prosesOpname').html(rows);
                                    } else {
                                        $('#prosesOpname').html('<tr><td colspan="5" class="text-center">Data tidak ditemukan</td></tr>');
                                    }
                                },
                                error: function() {
                                    $('#prosesOpname').html('<tr><td colspan="5" class="text-center text-danger">Gagal memuat data</td></tr>');
                                }
                            });
                        }

                        function printLapOpnameBySesi(idSesi) {
                            window.open('<?= base_url('opname/printLapOpnameBySesi/') ?>' + idSesi, '_blank');
                        }

                        function showToast(message, type = 'success') {
                            const toastEl = document.getElementById('validasiToast');
                            const toastBody = toastEl.querySelector('.toast-body');

                            toastEl.classList.remove('bg-success', 'bg-danger', 'bg-warning', 'bg-info');

                            toastEl.classList.add(`bg-${type}`);

                            toastBody.textContent = message;

                            const toast = new bootstrap.Toast(toastEl);
                            toast.show();
                        }

                        function lihatDetailOpname(id) {
                            const url = '<?php echo base_url('opname/getDetailSesiOpname/'); ?>' + id;

                            $.ajax({
                                url: url,
                                type: 'GET',
                                dataType: 'json',
                                success: function(response) {
                                    console.log(response);

                                    let data = response.data ? response.data : response;
                                    let html = '';
                                    let no = 1;

                                    $.each(data, function(index, item) {
                                        html += `
                                                    <tr>
                                                        <td>${no++}</td>
                                                        <td>${item.kode_barang ?? '-'}</td>
                                                        <td>${item.nama_barang ?? '-'}</td>
                                                        <td>${item.satuan ?? '-'}</td>
                                                        <td>${item.no_batch ?? '-'}</td>
                                                        <td>${item.stok_sistem ?? 0}</td>
                                                        <td>${item.stok_fisik ?? 0}</td>
                                                        <td>${item.selisih ?? 0}</td>
                                                    </tr>
                                                `;
                                    });

                                    $('#tbodyDetailSesiOpname').html(html);

                                    if ($.fn.DataTable.isDataTable('#tabelDetailSesiOpname')) {
                                        $('#tabelDetailSesiOpname').DataTable().destroy();
                                    }
                                    $('#tabelDetailSesiOpname').DataTable();

                                    const modal = new bootstrap.Modal(document.getElementById('modalDetailSesiOpname'));
                                    modal.show();
                                },
                                error: function() {
                                    showToast('Gagal mengambil detail opname!', 'danger');
                                }
                            });
                        }


                        function tampilkanDataStokOpname() {
                            $.ajax({
                                url: '<?php echo base_url('opname/viewStokOpname'); ?>',
                                type: 'GET',
                                dataType: 'json',
                                success: function(data) {
                                    var table = $('#tabelStokOpname').DataTable();
                                    table.clear();

                                    $.each(data.data_barang, function(index, item) {
                                        var subtotal = item.stok_batch * item.harga;
                                        var formattedSubtotal = subtotal ?
                                            subtotal.toLocaleString('id-ID', {
                                                style: 'currency',
                                                currency: 'IDR'
                                            }) :
                                            '-';

                                        var kodeBarang = item.kode_barang ? item.kode_barang.trim() : '';
                                        var idBatch = item.id_batch ? item.id_batch.trim() : '';
                                        var noBatch = item.no_batch ? item.no_batch.trim() : '';
                                        var noKontrak = item.no_kontrak;
                                        var delAction = '';
                                        if (noKontrak === 'Tanpa Nomor Kontrak') {
                                            delAction = `<button type="button" title="Hapus Barang" class="btn btn-icon btn-danger btn-outline-danger btn-opname-delete" onclick="hapusBarangOpname('${kodeBarang}','${idBatch}')">
                                                                <i class="fa-solid fa-trash"></i>
                                                            </button>`;
                                        }

                                        var action = `<button type="button" title="Lihat barang" class="btn btn-primary btn-opname-action" onclick="viewBarangOpname('${kodeBarang}','${idBatch}')"><i class='bx bx-right-arrow-alt'></i></button>`;
                                        var action1 = `
                                                        <div class="btn-group" role="group" aria-label="First group" bis_skin_checked="1">
                                                            <button type="button" title="Detail Barang" class="btn btn-icon btn-primary btn-outline-primary btn-opname-detail" onclick="viewBarangOpname('${kodeBarang}','${idBatch}')">
                                                                <i class='bx bx-right-arrow-alt'></i>
                                                            </button>
                                                            ${delAction}
                                                        </div>`;
                                        $('#id_ses_opname_dari_modal_stok_opname').val(data.data_opname[0].id || '');

                                        table.row.add([
                                            index + 1,
                                            `<strong>${item.kode_barang}</strong><input type="hidden" name="id_ses_opname[]" value="${data.data_opname[0].id}">`,
                                            item.nama_barang,
                                            item.satuan,
                                            item.stok_batch,
                                            (item.stok_fisik === null || item.stok_fisik == 0 ? item.stok_batch : item.stok_fisik),
                                            item.selisih ?? 0,
                                            item.no_batch,
                                            item.tgl_pengadaan,
                                            item.no_kontrak,
                                            item.harga,
                                            action1
                                        ]);
                                    });

                                    table.draw();

                                    $('#modalStokOpname').on('shown.bs.modal', function() {
                                        $('#tabelStokOpname').DataTable().columns.adjust().responsive.recalc();
                                    });
                                },
                                complete: function() {
                                    showToast('Menampilkan data stok opname!', 'success');
                                },
                                error: function() {
                                    showToast('Gagal mengambil data opname!', 'danger');
                                }
                            });
                        }


                        function aktifStokOpname() {
                            $('#spinnerText').text('Memulai proses opname...');
                            $('#loadingSpinner').show();
                            $.ajax({
                                url: '<?php echo base_url('opname/insertSesiOpname'); ?>',
                                type: 'POST',
                                dataType: 'json',
                                success: function(response) {
                                    if (response.status === 'success' || response.status === 'exists') {
                                        setTimeout(function() {
                                            $('#loadingSpinner').hide();
                                        }, 1000);
                                    } else {
                                        setTimeout(function() {
                                            $('#loadingSpinner').hide();
                                        }, 1000);
                                        showToast('Gagal mengaktifkan sesi opname!', 'danger');
                                        return;
                                    }

                                    $.ajax({
                                        url: '<?php echo base_url('opname/viewStokOpname'); ?>',
                                        type: 'GET',
                                        dataType: "JSON",
                                        success: function(data) {
                                            var table = $('#tabelStokOpname').DataTable();
                                            table.clear().draw();

                                            $.each(data.data_barang, function(index, item) {
                                                var subtotal = item.stok_batch * item.harga;
                                                var formattedSubtotal = subtotal ? subtotal.toLocaleString('id-ID', {
                                                    style: 'currency',
                                                    currency: 'IDR'
                                                }) : '-';
                                                var kodeBarang = item.kode_barang ? item.kode_barang.trim() : '';
                                                var idBatch = item.id_batch ? item.id_batch.trim() : '';
                                                var noBatch = item.no_batch ? item.no_batch.trim() : '';
                                                var noKontrak = item.no_kontrak;
                                                var delAction = '';
                                                if (noKontrak === 'Tanpa Nomor Kontrak') {
                                                    delAction = `<button type="button" title="Hapus Barang" class="btn btn-icon btn-danger btn-outline-danger btn-opname-delete" onclick="hapusBarangOpname('${item.kode_barang}','${idBatch}')">
                                                                <i class="fa-solid fa-trash"></i>
                                                            </button>`;
                                                }

                                                var action = `<button type="button" title="Lihat barang" class="btn btn-primary btn-opname-action" onclick="viewBarangOpname('${kodeBarang}','${idBatch}')"><i class='bx bx-right-arrow-alt'></i></button>`;
                                                var action1 = `
                                                        <div class="btn-group" role="group" aria-label="First group" bis_skin_checked="1">
                                                            <button type="button" title="Detail barang" class="btn btn-icon btn-primary btn-outline-primary btn-opname-detail" onclick="viewBarangOpname('${kodeBarang}','${idBatch}')">
                                                                <i class='bx bx-right-arrow-alt'></i>
                                                            </button>
                                                            ${delAction}
                                                        </div>`;

                                                $('#id_ses_opname_dari_modal_stok_opname').val(data.data_opname[0].id || '');
                                                table.row.add([
                                                    index + 1,
                                                    `<strong>${item.kode_barang}</strong><input type="hidden" name="id_ses_opname[]" value="${data.data_opname[0].id}">`,
                                                    item.nama_barang,
                                                    item.satuan,
                                                    item.stok_batch,
                                                    (item.stok_fisik === null || item.stok_fisik == 0 ? item.stok_batch : item.stok_fisik),
                                                    item.selisih ?? 0,
                                                    item.no_batch,
                                                    item.tgl_pengadaan,
                                                    item.no_kontrak,
                                                    item.harga,
                                                    action1
                                                ]).draw(false);
                                            });
                                            $('#modalStokOpname').modal('show');

                                            $('#tabelStokOpname').DataTable().columns.adjust().draw();
                                            setTimeout(function() {
                                                $('#loadingSpinner').hide();
                                            }, 1000);
                                        },
                                        complete: function() {
                                            setTimeout(function() {
                                                $('#loadingSpinner').hide();
                                            }, 1000);
                                        }
                                    });
                                },
                                error: function() {
                                    showToast('Terjadi Kesalahan Server!', 'danger');
                                    setTimeout(function() {
                                        $('#loadingSpinner').hide();
                                    }, 1000);
                                }
                            });
                        }

                        function viewAddBarang() {
                            document.getElementById('formAddBarang').reset();
                            $('#kode_barang_sel').val(null).trigger('change');
                            $('#no_kontrak_sel').val(null).trigger('change');

                            $.ajax({
                                url: '<?php echo base_url('opname/getSesiOpname'); ?>',
                                type: 'GET',
                                dataType: 'json',
                                success: function(response) {
                                    if (response.status && response.data) {
                                        $('#id_ses_opnameAdd').val(response.data[0].id);
                                        $('#modalAddBarang').modal('show');
                                    } else {
                                        alert('Sesi opname tidak ditemukan atau belum dibuat!');
                                    }
                                },
                                error: function() {
                                    alert('Terjadi kesalahan saat mengambil data sesi opname.');
                                }
                            });
                        }

                        function hapusBarangOpname(kode_barang, id_batch) {
                            if (!confirm('Apakah Anda yakin ingin menghapus barang ini?')) {
                                return;
                            }

                            var url = '<?php echo base_url('opname/deleteBarangOpnamePending/'); ?>' + kode_barang + '/' + id_batch;

                            $.ajax({
                                url: url,
                                type: 'GET',
                                dataType: "json",
                                success: function(response) {
                                    if (response.status) {
                                        showToast(response.message, 'success');
                                        tampilkanDataStokOpname();
                                    } else {
                                        showToast(response.message, 'danger');
                                    }
                                },
                                error: function(xhr) {
                                    showToast('Terjadi kesalahan saat menghapus barang.', 'danger');
                                }
                            });
                        }

                        function viewBarangOpname(kode_barang, id_batch) {
                            var url = '<?php echo base_url('opname/viewBarangOpname/'); ?>' + kode_barang + '/' + id_batch;

                            $.ajax({
                                url: url,
                                type: 'GET',
                                dataType: "JSON",
                                success: function(data) {
                                    const barang = data.data_barang;
                                    const sesi = data.data_opname.length > 0 ? data.data_opname[0] : {};

                                    $('#kode_barang').val(barang.kode_barang || '');
                                    $('#nama_barang').val(barang.nama_barang || '');
                                    $('#satuan').val(barang.satuan || '');
                                    $('#stok_batch').val(barang.stok_batch || 0);
                                    if (barang.stok_fisik === null || typeof barang.stok_fisik === 'undefined') {
                                        $('#stok_fisik').val(barang.stok_batch || 0);
                                    } else {
                                        $('#stok_fisik').val(0);
                                    }
                                    $('#selisih').val(barang.selisih || 0);
                                    $('#id_batch').val(barang.id_batch || '');
                                    $('#no_batch').val(barang.no_batch || '');
                                    $('#tgl_pengadaan').val(barang.tgl_pengadaan || '');
                                    $('#no_kontrak').val(barang.no_kontrak || '');
                                    $('#harga').val(barang.harga || '');

                                    $('#id_ses_opname').val(sesi.id || '');

                                    $('#modalViewBarang').modal('show');
                                },
                                error: function(xhr) {
                                    showToast('Gagal mengambil data barang!', 'danger');
                                }
                            });
                        }


                        var prosesOpname = [];

                        function updateStokReal(id_batch) {
                            var stok_batch = parseFloat($('#stok_batch_' + id_batch).val());
                            var selisih = parseFloat($('#selisih_' + id_batch).val());
                            var harga = parseFloat($('#harga_' + id_batch).val());

                            if (isNaN(selisih)) {
                                selisih = 0;
                            }

                            var stok_real = stok_batch + selisih;
                            var harga_total = harga * stok_real;

                            $('#stok_real_' + id_batch).val(stok_real);
                            $('#stok_real_span_' + id_batch).text(stok_real);
                            $('#harga_span_' + id_batch).text(harga_total);
                        }

                        function prosesStokOpname(id_batch) {
                            var tgl_opname = $('#tgl_opname').val();
                            var kode_barang = $('#kode_barang_' + id_batch).val();
                            var stok_batch = $('#stok_batch_' + id_batch).val();
                            var selisih = $('#selisih_' + id_batch).val();
                            var stok_real = $('#stok_real_' + id_batch).val();
                            var harga = $('#harga_' + id_batch).val();

                            prosesOpname.push({
                                id_batch: id_batch,
                                tgl_opname: tgl_opname,
                                kode_barang: kode_barang,
                                stok_batch: stok_batch,
                                selisih: selisih,
                                stok_real: stok_real
                            });

                            console.log(prosesOpname);
                            alert('Data berhasil disimpan.');
                        }

                        function kirimFormulir() {
                            var inputKeranjang = document.createElement('input');
                            inputKeranjang.setAttribute('type', 'hidden');
                            inputKeranjang.setAttribute('name', 'prosesOpname');
                            inputKeranjang.setAttribute('value', JSON.stringify(prosesOpname));
                            document.getElementById('form_opname_proses').appendChild(inputKeranjang);

                            document.getElementById('form_opname_proses').submit();
                        }
                        var today = new Date();

                        var date = today.getFullYear() + '-' + (today.getMonth() + 1).toString().padStart(2, '0') + '-' + today.getDate().toString().padStart(2, '0');

                        document.getElementById("tgl_opname").value = date;
                        document.getElementById("tgl_opname_cetak").value = date;
                    </script>

                    <?php $this->load->view("template/footer.php") ?>
    </body>